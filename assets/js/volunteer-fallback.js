/*
=======================================================================
 volunteer-fallback.js  -  BACKUP loader for volunteer.php
=======================================================================
 Put this file at:  assets/js/volunteer-fallback.js

 WHAT IT IS FOR
   volunteer.php normally reads the Google Sheet on the server. Some web hosts
   block that (no cURL / OpenSSL). When the server could not load something,
   volunteer.php adds this script, and the visitor's browser loads it instead.
   If the server loaded everything, this file is never used.

 HOW IT WORKS
   volunteer.php defines window.VOL_CONFIG (addresses, settings, extra event
   details) right before loading this file. This script then:
     1. downloads the sheet  (see "JSONP" below for why it works on any site),
     2. applies the same rules as the PHP functions,
     3. draws the cards and fills in the "Our Impact" numbers.

 KEEP IN SYNC WITH volunteer.php
   The rules below mirror the PHP functions of the same purpose:
     findHeader / parseEvents / countCompleted / parseGoalHours
   If you change a rule in one place (expiry, CANCELED, counting, ...) change
   it in the other too. The card HTML must also match the PHP markup because
   volunteer.css styles both.

 DIFFERENCE TO KNOW ABOUT
   "Today" here is the visitor's own clock. PHP uses $vol_timezone.

 DEBUGGING
   Open volunteer.php?vol_debug=1. The second grey box lists what this script did.
*/

(function () {
    "use strict";

    var CFG = window.VOL_CONFIG;
    if (!CFG) { return; }

    var grid     = document.getElementById("vol-grid");
    var emptyMsg = document.getElementById("vol-empty");
    var debugBox = document.getElementById("vol-js-status");
    if (!grid) { return; }

    var MSG_NONE  = "No upcoming events right now. Check back soon!";
    var MSG_ERROR = "Events could not be loaded right now. Please check back later.";


    /* ---------------------------------------------------------------
       Small helpers
    --------------------------------------------------------------- */

    function log(message) {
        if (debugBox) { debugBox.textContent += message + "\n"; }
    }

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;").replace(/'/g, "&#39;");
    }

    function pad(n)  { return (n < 10 ? "0" : "") + n; }
    function ymd(d)  { return d.getFullYear() + pad(d.getMonth() + 1) + pad(d.getDate()); }   // 20261118
    function nextDay(d) { var n = new Date(d); n.setDate(n.getDate() + 1); return n; }

    function formatDate(d) {
        return d.toLocaleDateString("en-US", { month: "long", day: "numeric", year: "numeric" });
    }

    function formatTime(hhmm) {                    // "17:30" -> "5:30 PM"
        var parts = hhmm.split(":");
        var hour  = parseInt(parts[0], 10);
        return ((hour % 12) || 12) + ":" + parts[1] + " " + (hour >= 12 ? "PM" : "AM");
    }

    function formatNumber(n) {
        return n.toLocaleString("en-US", { maximumFractionDigits: 2 });
    }

    function percent(done, goal) {
        return goal > 0 ? Math.min(100, Math.max(0, Math.round(done / goal * 100))) : 0;
    }

    function showEmptyMessage(text) {
        if (!emptyMsg) { return; }
        emptyMsg.textContent   = text;
        emptyMsg.style.display = text ? "" : "none";
    }


    /* ---------------------------------------------------------------
       Downloading the sheet
       JSONP = the answer arrives as a <script> that calls one of our
       functions. A <script> tag is not blocked by browser cross-site
       rules, so this works from any website.
    --------------------------------------------------------------- */

    function jsonp(makeUrl, onData, onFail) {
        var callbackName = "volCb" + Date.now() + Math.floor(Math.random() * 1000);
        var script       = document.createElement("script");
        var finished     = false;

        var timer = setTimeout(function () {
            finish(function () { onFail("timed out"); });
        }, 10000);

        function finish(next) {
            if (finished) { return; }
            finished = true;
            clearTimeout(timer);
            try { delete window[callbackName]; } catch (e) { window[callbackName] = undefined; }
            if (script.parentNode) { script.parentNode.removeChild(script); }
            next();
        }

        window[callbackName] = function (data) { finish(function () { onData(data); }); };
        script.onerror       = function ()     { finish(function () { onFail("script failed to load"); }); };
        script.src           = makeUrl(callbackName);
        document.head.appendChild(script);
    }

    function gvizUrl(baseUrl) {
        return function (callbackName) {
            return baseUrl + "&tqx=" + encodeURIComponent("out:json;responseHandler:" + callbackName);
        };
    }

    // One Google cell -> text. Typed dates arrive as "Date(2026,10,18)" (months start at 0).
    function cellText(cell) {
        if (!cell) { return ""; }
        var value = cell.v;
        if (typeof value === "string") {
            var m = /^Date\((\d+),(\d+),(\d+)/.exec(value);
            return m ? (+m[2] + 1) + "/" + (+m[3]) + "/" + m[1] : value;
        }
        if (cell.f !== undefined && cell.f !== null) { return String(cell.f); }
        return (value === undefined || value === null) ? "" : String(value);
    }

    // Google's answer -> list of rows (same shape the PHP side works with)
    function gvizToRows(response) {
        var table = response.table;
        var rows  = [table.cols.map(function (c) { return c.label || ""; })];
        table.rows.forEach(function (r) { rows.push((r.c || []).map(cellText)); });
        return rows;
    }

    function gvizIsOk(response) {
        return response && response.status === "ok" && response.table;
    }


    /* ---------------------------------------------------------------
       Reading rows  (mirrors the PHP functions)
    --------------------------------------------------------------- */

    // Row that starts "Date, Name" and where each column is. Null if missing.
    function findHeader(rows) {
        for (var i = 0; i < rows.length; i++) {
            var first  = (rows[i][0] || "").replace(/^\uFEFF/, "").trim().toLowerCase();
            var second = (rows[i][1] || "").trim().toLowerCase();
            if (first === "date" && second === "name") {
                var cols = {};
                rows[i].forEach(function (label, k) { cols[label.trim().toLowerCase()] = k; });
                return { index: i, cols: cols };
            }
        }
        return null;
    }

    function parseEvents(rows) {
        var header = findHeader(rows);
        if (!header) { return null; }

        var cols    = header.cols;
        var iDate   = cols["date"] !== undefined ? cols["date"] : 0;
        var iName   = cols["name"] !== undefined ? cols["name"] : 1;
        var iOrg    = cols["org"];
        var iStatus = cols["status"];
        var iLink   = cols["tracker link"];

        var today = new Date();
        today.setHours(0, 0, 0, 0);
        var cutoff = new Date(today);
        cutoff.setDate(cutoff.getDate() - CFG.expireDays);

        // Extra details from volunteer.php section 2, keyed by lower-case name
        var overrides = {};
        Object.keys(CFG.overrides).forEach(function (name) {
            overrides[name.trim().toLowerCase()] = CFG.overrides[name];
        });

        var events = [];

        for (var r = header.index + 1; r < rows.length; r++) {
            var row  = rows[r];
            var name = (row[iName] || "").trim();
            if (!name) { continue; }

            var status = iStatus !== undefined ? (row[iStatus] || "").trim().toUpperCase() : "";
            if (status === "CANCELED" || status === "CANCELLED") { continue; }

            var date = null, isPast = false;
            var m = /^(\d{1,2})\/(\d{1,2})\/(\d{4})$/.exec((row[iDate] || "").trim());
            if (m) {
                date = new Date(+m[3], +m[1] - 1, +m[2]);
                if (date < cutoff) { continue; }
                isPast = date < today;
            }
            if (!date && status === "COMPLETED") { continue; }

            var org = iOrg !== undefined ? (row[iOrg] || "").trim() : "";
            if (org.toUpperCase() === "N/A") { org = ""; }

            var event = { name: name, date: date, org: org, is_past: isPast };

            var link = iLink !== undefined ? (row[iLink] || "").trim() : "";
            if (/^https?:\/\//i.test(link)) { event.signup_link = link; }

            var extra = overrides[name.toLowerCase()];
            if (extra) {
                for (var key in extra) { event[key] = extra[key]; }
            }

            events.push(event);
        }

        // Soonest first; undated events last
        events.sort(function (a, b) {
            if (!a.date && !b.date) { return a.name < b.name ? -1 : 1; }
            if (!a.date) { return 1; }
            if (!b.date) { return -1; }
            return (a.date - b.date) || (a.name < b.name ? -1 : 1);
        });

        return events.slice(0, CFG.maxEvents);
    }

    function countCompleted(rows) {
        var header = findHeader(rows);
        if (!header || header.cols["status"] === undefined) { return null; }

        var iName   = header.cols["name"] !== undefined ? header.cols["name"] : 1;
        var iStatus = header.cols["status"];
        var count   = 0;

        for (var r = header.index + 1; r < rows.length; r++) {
            var name   = (rows[r][iName] || "").trim();
            var status = (rows[r][iStatus] || "").trim().toUpperCase();
            if (!name || status !== "COMPLETED") { continue; }

            var excluded = CFG.countExclude.some(function (word) {
                return name.toLowerCase().indexOf(word.toLowerCase()) >= 0;
            });
            if (!excluded) { count++; }
        }
        return count;
    }

    // Goals tab: the "5,627.75/3,500" cell with the "TOTAL SERVICE HOURS" label a few rows below it
    function parseGoalHours(rows) {
        var pattern = /^\s*([\d,]*\.?\d+)\s*\/\s*([\d,]*\.?\d+)\s*$/;

        for (var r = 0; r < rows.length; r++) {
            for (var c = 0; c < rows[r].length; c++) {
                var m = pattern.exec(rows[r][c] || "");
                if (!m) { continue; }

                for (var k = r + 1; k <= r + 6 && k < rows.length; k++) {
                    var label = (rows[k][c] || "").trim();
                    if (!/[a-z]/i.test(label) || /^updated:/i.test(label)) { continue; }

                    if (/service hours/i.test(label)) {
                        return {
                            done: parseFloat(m[1].replace(/,/g, "")),
                            goal: parseFloat(m[2].replace(/,/g, ""))
                        };
                    }
                    break;   // first label under this number belongs to a different total
                }
            }
        }
        return null;
    }


    /* ---------------------------------------------------------------
       Calendar buttons  (mirrors vol_event_times / vol_google_calendar_link / vol_ics_link)
    --------------------------------------------------------------- */

    function timestamp(date, hhmm) {               // -> "20261118T170000"
        var p = hhmm.split(":");
        return ymd(date) + "T" + pad(parseInt(p[0], 10)) + p[1] + "00";
    }

    function plusOneHour(hhmm) {
        var p = hhmm.split(":");
        return pad(Math.min(parseInt(p[0], 10) + 1, 23)) + ":" + p[1];
    }

    // No start time = all-day event
    function eventTimes(e) {
        if (!e.start_time) {
            return { allDay: true, start: ymd(e.date), end: ymd(nextDay(e.date)) };
        }
        return {
            allDay: false,
            start:  timestamp(e.date, e.start_time),
            end:    timestamp(e.date, e.end_time || plusOneHour(e.start_time))
        };
    }

    function googleCalendarLink(e) {
        var t = eventTimes(e);
        return "https://www.google.com/calendar/render?action=TEMPLATE" +
            "&text="     + encodeURIComponent(e.name) +
            "&dates="    + t.start + "/" + t.end +
            "&details="  + encodeURIComponent(e.description || "") +
            "&location=" + encodeURIComponent(e.location || "") +
            "&ctz="      + encodeURIComponent(CFG.timezone);
    }

    function icsText(text) {                       // escape , ; \ and line breaks
        return String(text)
            .replace(/\\/g, "\\\\").replace(/,/g, "\\,").replace(/;/g, "\\;")
            .replace(/\s+/g, " ").trim();
    }

    function icsLink(e) {
        var t   = eventTimes(e);
        var now = new Date();

        var lines = [
            "BEGIN:VCALENDAR",
            "VERSION:2.0",
            "PRODID:-//Detachment 842//Volunteer Events//EN",
            "BEGIN:VEVENT",
            "UID:" + ymd(e.date) + "-" + e.name.replace(/[^a-z0-9]/gi, "") + "@det842",
            "DTSTAMP:" + ymd(now) + "T" + pad(now.getHours()) + pad(now.getMinutes()) + pad(now.getSeconds()),
            t.allDay ? "DTSTART;VALUE=DATE:" + t.start : "DTSTART:" + t.start,
            t.allDay ? "DTEND;VALUE=DATE:"   + t.end   : "DTEND:"   + t.end,
            "SUMMARY:"     + icsText(e.name),
            "DESCRIPTION:" + icsText(e.description || ""),
            "LOCATION:"    + icsText(e.location || ""),
            "END:VEVENT",
            "END:VCALENDAR"
        ];

        var ics = lines.join("\r\n") + "\r\n";
        return "data:text/calendar;charset=utf-8;base64," + btoa(unescape(encodeURIComponent(ics)));
    }


    /* ---------------------------------------------------------------
       Drawing the page  (the card HTML mirrors the markup in volunteer.php)
    --------------------------------------------------------------- */

    function cardHtml(e) {
        var meta = [];
        if (e.start_time) {
            meta.push(escapeHtml(formatTime(e.start_time) + (e.end_time ? " \u2013 " + formatTime(e.end_time) : "")));
        }
        if (e.location) { meta.push(escapeHtml(e.location)); }
        if (!meta.length && e.org) { meta.push(escapeHtml(e.org)); }

        var hasSpots = !!e.spots_total;
        var filled   = e.spots_filled || 0;
        var isFull   = hasSpots && filled >= e.spots_total;

        var html = '<article class="vol-card"><div class="vol-card-header">' +
            '<span class="vol-card-date">' + (e.date ? escapeHtml(formatDate(e.date)) : "Date TBD") + '</span>' +
            '<h3>' + escapeHtml(e.name) + '</h3>' +
            (meta.length ? '<p class="vol-card-meta">' + meta.join("&nbsp;&middot;&nbsp;") + '</p>' : '') +
            '</div>';

        if (e.description) {
            html += '<p class="vol-card-description">' + escapeHtml(e.description) + '</p>';
        }

        if (hasSpots) {
            html += '<div class="vol-spots"><div class="vol-spots-bar">' +
                '<div class="vol-spots-fill" style="width:' + percent(filled, e.spots_total) + '%;"></div></div>' +
                '<span class="vol-spots-label">' + filled + ' / ' + e.spots_total + ' spots filled</span></div>';
        }

        html += '<div class="vol-card-footer">';

        // Past events keep their card but lose both buttons
        if (e.signup_link && !e.is_past) {
            html += '<a class="vol-signup-button ' + (isFull ? "is-full" : "") + '" href="' + escapeHtml(e.signup_link) +
                '" target="_blank" rel="noopener">' + (isFull ? "Waitlist" : "Sign Up") + '</a>';
        }

        if (e.date && !e.is_past) {
            html += '<details class="vol-calendar-dropdown"><summary>+ Add to Calendar</summary><div class="vol-calendar-menu">' +
                '<a href="' + escapeHtml(googleCalendarLink(e)) + '" target="_blank" rel="noopener">Google Calendar</a>' +
                '<a href="' + escapeHtml(icsLink(e)) + '" download="' + escapeHtml(e.name.replace(/[^a-z0-9]+/gi, "-")) + '.ics">Apple / Outlook (.ics)</a>' +
                '</div></details>';
        }

        return html + '</div></article>';
    }

    function showEventsCompleted(count) {
        var done = document.getElementById("vol-events-done");
        var goal = document.getElementById("vol-events-goal");
        var fill = document.getElementById("vol-events-fill");
        var goalNumber = goal ? parseFloat(goal.textContent.replace(/,/g, "")) : 0;

        if (done) { done.textContent = formatNumber(count); }
        if (fill) { fill.style.width = percent(count, goalNumber) + "%"; }
        log("Events completed: " + count + ".");
    }

    function showHours(hours) {
        var done = document.getElementById("vol-hours-done");
        var goal = document.getElementById("vol-hours-goal");
        var fill = document.getElementById("vol-hours-fill");

        if (done) { done.textContent = formatNumber(hours.done); }
        if (goal) { goal.textContent = formatNumber(hours.goal); }
        if (fill) { fill.style.width = percent(hours.done, hours.goal) + "%"; }
        log("Service hours: " + formatNumber(hours.done) + " / " + formatNumber(hours.goal) + " (Goals tab).");
    }


    /* ---------------------------------------------------------------
       Loading
    --------------------------------------------------------------- */

    function handleEventRows(rows, source) {
        var count = countCompleted(rows);
        if (count !== null) { showEventsCompleted(count); }

        var events = parseEvents(rows);
        if (!events) {
            log("Header row (Date, Name) not found - check the tab name.");
            showEmptyMessage(MSG_ERROR);
            return;
        }

        log("Loaded " + events.length + " events from " + source + ".");
        grid.innerHTML = events.map(cardHtml).join("");
        showEmptyMessage(events.length ? "" : MSG_NONE);
    }

    // Events: Apps Script first (it has the Sign Up links), then the plain sheet.
    function loadEvents() {

        function fromSheet() {
            jsonp(gvizUrl(CFG.eventsUrl), function (response) {
                if (!gvizIsOk(response)) {
                    log("Sheet returned an error: " + JSON.stringify(response && response.errors));
                    showEmptyMessage(MSG_ERROR);
                    return;
                }
                handleEventRows(gvizToRows(response), "the Google Sheet (no Sign Up links)");
            }, function (why) {
                log("Sheet request failed: " + why);
                showEmptyMessage(MSG_ERROR);
            });
        }

        if (!CFG.scriptUrl) { fromSheet(); return; }

        jsonp(function (callbackName) {
            return CFG.scriptUrl + (CFG.scriptUrl.indexOf("?") < 0 ? "?" : "&") + "callback=" + callbackName;
        }, function (response) {
            if (response && response.rows) {
                handleEventRows(response.rows, "Apps Script (with Sign Up links)");
            } else {
                log("Apps Script returned an error: " + JSON.stringify(response));
                fromSheet();
            }
        }, function (why) {
            log("Apps Script request failed: " + why);
            fromSheet();
        });
    }

    // Service hours: the Goals tab
    function loadHours() {
        jsonp(gvizUrl(CFG.goalsUrl), function (response) {
            if (!gvizIsOk(response)) { log("Goals tab returned an error."); return; }

            var hours = parseGoalHours(gvizToRows(response));
            if (hours) { showHours(hours); } else { log("Could not find 'TOTAL SERVICE HOURS' on the Goals tab."); }
        }, function (why) {
            log("Goals tab request failed: " + why);
        });
    }

    if (CFG.needEvents) { loadEvents(); }
    if (CFG.needHours)  { loadHours(); }
})();
