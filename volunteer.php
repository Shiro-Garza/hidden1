<?php
$poc_required_level = 1;   // optional, 1 is the default
require_once __DIR__ . '/poc_guard.php';
?>
<?php
require('header.php');

/*
|--------------------------------------------------------------------------
| HOW THIS PAGE WORKS (read me first)
|--------------------------------------------------------------------------
| 1. The opportunity cards load AUTOMATICALLY from the Master Event
|    Tracker Google Sheet (Community Service Events tab). Every event in the
|    sheet shows up here (except CANCELED ones), soonest first. An event
|    disappears $vol_expire_days days after its date. Events with no date
|    show last as "Date TBD" until they get a date or are marked COMPLETED.
|
|    Troubleshooting: add ?vol_debug=1 to the page URL to see whether the
|    page is using the sheet or the fallback list, and why.
|
|    >>> The sheet must be shared as "Anyone with the link: Viewer" or the
|    >>> page cannot read it (it will fall back to $volunteers_fallback).
|
| 2. The sheet only has date, name, org and status. For extra detail on a card
|    (time, location, description, spots, sign-up link) add an entry to
|    $vol_overrides below. The key is the event name exactly as it appears
|    in the sheet (not case sensitive).
|
| 3. The sheet is re-read at most once every $vol_cache_seconds seconds.
|
| 4. SIGN UP BUTTONS: the sheet's "Tracker Link" cells are hyperlinks whose URL
|    is hidden behind the word "Link", so a public sheet export cannot see them.
|    Set $vol_script_url (below) to your Apps Script web-app URL and every row
|    with a real link gets a Sign Up button automatically.
|
| 5. SERVICE HOURS in the "Our Impact" bar load automatically from the
|    "TOTAL SERVICE HOURS" cell on the sheet's Goals tab. The events count is
|    the number of COMPLETED rows on the Community Service tab (minus the
|    $vol_count_exclude names). Only the two GOALS (events_goal, hours_goal
|    fallback) are typed in by hand in $volunteerStats.
|
| 5. Dates in overrides/fallback: "YYYY-MM-DD". Times: 24-hour "HH:MM".
*/


/*
|--------------------------------------------------------------------------
| GOOGLE SHEET SETTINGS
|--------------------------------------------------------------------------
*/

$vol_sheet_id      = "1EHDtaVV8iejSSIjRtvQBimGtarUu3YCiNF5QE5jjTo4";
$vol_sheet_name    = "Community Service Events";   // tab name, exactly as in the sheet
$vol_goals_name    = "Goals";                      // tab that holds "TOTAL SERVICE HOURS" (e.g. 5,627.75/3,500)
$vol_cache_seconds = 300;           // how often to re-read the sheet
$vol_max_events    = 50;            // max cards to show
$vol_expire_days   = 5;             // hide an event this many days after its date

// Paste your Apps Script web-app URL here to turn the "Tracker Link" cells into
// Sign Up buttons (see the setup steps that came with this file). Leave "" to skip.
$vol_script_url    = "https://script.google.com/macros/s/AKfycbx1_KIIJjUQeG8DLz7v7AXxyTSAoegJQUBcN6ofAx30XJ8s4Wf6TkHHbCXWZsyx-i8SBw/exec";

// Events that should NOT count toward "events completed" (matched anywhere in the
// event name, not case sensitive). These are bulk hour entries, not single events.
$vol_count_exclude = ["individual volunteer"];

// Add ?vol_refresh=1 to the page URL to skip the 5-minute cache once.
if (isset($_GET["vol_refresh"])) { $vol_cache_seconds = 0; }

// ---- Timezone used for calendar links / ICS files ----
$vol_timezone = "America/Chicago";


/*
|--------------------------------------------------------------------------
| SEMESTER PROGRESS (manual — update weekly)
|--------------------------------------------------------------------------
*/

$volunteerStats = [
    "events_completed" => 0,
    "events_goal"      => 20,

    "hours_completed"  => 0,
    "hours_goal"       => 3500,

    "semester_label"   => "Fall 2026"
];


/*
|--------------------------------------------------------------------------
| EXTRA DETAILS PER EVENT (optional)
|--------------------------------------------------------------------------
| Key = event name exactly as written in the sheet. Every field is optional.
|
| "SA Activate MARATHON" => [
|     "start_time"   => "05:00",
|     "end_time"     => "10:00",
|     "location"     => "Alamodome, San Antonio, TX",
|     "description"  => "Help support the marathon course.",
|     "spots_filled" => 4,
|     "spots_total"  => 20,
|     "signup_link"  => "https://forms.gle/your-form"
| ],
*/

$vol_overrides = [

];


/*
|--------------------------------------------------------------------------
| FALLBACK LIST (only used if the Google Sheet can't be read at all)
|--------------------------------------------------------------------------
*/

$volunteers_fallback = [

    [
        "name"        => "Kinetic Kids",
        "date"        => "2026-09-01",
        "start_time"  => "16:30",
        "end_time"    => "17:00",
        "location"    => "5084 De Zavala",
        "description" => "Help get children with special needs off the sidelines and into the game! Volunteers make it possible for Kinetic Kids to experience sports and fine arts in a fun and safe environment.",
        "spots_filled" => 0,
        "spots_total"  => 10,
        "signup_link"  => "https://www.kinetickidstx.org/volunteer/"
    ],

    [
        "name"        => "Travis Manion Foundation 9/11 Memorial Run",
        "date"        => "2026-09-12",
        "start_time"  => "05:00",
        "end_time"    => "09:00",
        "location"    => "13102 Jones Maltsberger Rd, San Antonio, TX 78247",
        "description" => "Join us Saturday, 12 September to support the Travis Manion Foundation 9/11 Memorial Run to honor the lives of the heroes lost twenty-five years ago. By taking action behind the scenes, we help our community move forward together in unity, strength, and remembrance!",
        "spots_filled" => 9,
        "spots_total"  => 9,
        "signup_link"  => "https://docs.google.com/spreadsheets/d/1K6lAnl44KJlieTtH6OcGaZDBoFRkgX-z/edit?usp=sharing&ouid=108704818897985084906&rtpof=true&sd=true"
    ],

    [
        "name"        => "AFSA Annual Horse Racing Fundraiser",
        "date"        => "2026-08-07",
        "start_time"  => "16:15",
        "end_time"    => "23:00",
        "location"    => "Retama Park - 1 Retama Pkwy, Selma, TX 78154",
        "description" => "Cadets will support AFSA by running the Retama concessions.",
        "spots_filled" => 10,
        "spots_total"  => 10,
        "signup_link"  => "https://docs.google.com/spreadsheets/d/1GT_VJHzys_Q_ZmS_5krCWCP46v9ltFUp/edit?usp=sharing&ouid=108704818897985084906&rtpof=true&sd=true"
    ]

];


/*
|--------------------------------------------------------------------------
| HELPERS — no need to touch these
|--------------------------------------------------------------------------
*/

// Download the sheet as CSV (cached). Returns CSV text or false.
function vol_fetch_csv($url, $ttl, &$err = null, $htmlMsg = "Google returned a web page instead of data (sheet is not shared publicly)") {

    $cacheFile = sys_get_temp_dir() . "/det842_vol_" . md5($url) . ".csv";

    if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        return file_get_contents($cacheFile);
    }

    $csv = false;

    if (function_exists("curl_init")) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 6,
            CURLOPT_CONNECTTIMEOUT => 4,
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $cerr = curl_error($ch);
        curl_close($ch);
        if ($body !== false && $code === 200) {
            $csv = $body;
        } else {
            $err = "cURL failed: HTTP " . $code . ($cerr !== "" ? " - " . $cerr : "");
        }
    } else {
        $ctx = stream_context_create(["http" => [
            "timeout"         => 6,
            "follow_location" => 1,
            "ignore_errors"   => true,
            "header"          => "User-Agent: Det842-Website\r\n",
        ]]);
        $body   = @file_get_contents($url, false, $ctx);
        $status  = "no response";
        $headers = function_exists("http_get_last_response_headers")
            ? http_get_last_response_headers()      // PHP 8.4+
            : (isset($http_response_header) ? $http_response_header : []);
        if (!empty($headers)) {
            foreach ($headers as $h) {
                if (strpos($h, "HTTP/") === 0) $status = $h;
            }
        }
        if ($body !== false && strpos($status, " 200") !== false) {
            $csv = $body;
        } else {
            $last = error_get_last();
            $err  = "file_get_contents failed: " . $status
                  . ($last ? " - " . $last["message"] : "")
                  . " | cURL=" . (function_exists("curl_init") ? "yes" : "NO")
                  . " | allow_url_fopen=" . (ini_get("allow_url_fopen") ? "on" : "OFF")
                  . " | openssl=" . (extension_loaded("openssl") ? "yes" : "NO");
        }
    }

    // A sign-in / error page comes back as HTML, which means the sheet isn't public.
    if ($csv !== false) {
        $head = strtolower(substr(ltrim($csv), 0, 15));
        if (strpos($head, "<!doctype") === 0 || strpos($head, "<html") === 0) {
            $csv = false;
            $err = $htmlMsg;
        }
    }

    if ($csv !== false) {
        @file_put_contents($cacheFile, $csv);
        return $csv;
    }

    // Sheet unreachable: use the last good copy if there is one.
    if (is_file($cacheFile)) {
        if ($err) $err .= " - showing the last saved copy";
        return file_get_contents($cacheFile);
    }

    return false;
}

// CSV text -> array of rows
function vol_csv_to_rows($csv) {
    $rows = [];
    $fh = fopen("php://temp", "r+");
    fwrite($fh, $csv);
    rewind($fh);
    while (($r = fgetcsv($fh, 0, ",", "\"", "")) !== false) {
        $rows[] = $r;
    }
    fclose($fh);
    return $rows;
}

// Apps Script JSON text -> array of rows (or null if it isn't the expected JSON)
function vol_json_to_rows($json) {
    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data["rows"]) || !is_array($data["rows"])) return null;
    return $data["rows"];
}

// Turn sheet rows into a list of upcoming events. Returns array or null if unreadable.
function vol_parse_sheet($rows, $tz, $overrides, $max, $expireDays = 5) {

    if (!$rows) return null;

    $rows[0][0] = preg_replace('/^\xEF\xBB\xBF/', '', $rows[0][0] ?? "");

    // Find the header row (Date, Name, ...)
    $headerIdx = null;
    $cols = [];
    foreach ($rows as $i => $r) {
        $c0 = strtolower(trim($r[0] ?? ""));
        $c1 = strtolower(trim($r[1] ?? ""));
        if ($c0 === "date" && $c1 === "name") {
            $headerIdx = $i;
            foreach ($r as $k => $label) {
                $cols[strtolower(trim($label))] = $k;
            }
            break;
        }
    }
    if ($headerIdx === null) return null;

    $iDate   = $cols["date"]   ?? 0;
    $iName   = $cols["name"]   ?? 1;
    $iOrg    = $cols["org"]    ?? null;
    $iStatus = $cols["status"] ?? null;
    $iLink   = $cols["tracker link"] ?? null;

    $zone  = new DateTimeZone($tz);
    $today  = new DateTime("today", $zone);
    $cutoff = clone $today;
    $cutoff->modify("-" . (int)$expireDays . " days");

    $events = [];

    for ($i = $headerIdx + 1; $i < count($rows); $i++) {

        $r    = $rows[$i];
        $name = trim($r[$iName] ?? "");
        if ($name === "") continue;

        $status = $iStatus !== null ? strtoupper(trim($r[$iStatus] ?? "")) : "";
        if (in_array($status, ["CANCELED", "CANCELLED"], true)) continue;

        $dateStr = trim($r[$iDate] ?? "");
        $date    = "";
        $isPast  = false;

        if ($dateStr !== "") {
            $d = DateTime::createFromFormat("!n/j/Y", $dateStr, $zone);
            if ($d !== false) {
                if ($d < $cutoff) continue;     // older than the expiry window
                $date   = $d->format("Y-m-d");
                $isPast = $d < $today;
            }
        }

        // Undated rows that are already completed have nothing to show
        if ($date === "" && $status === "COMPLETED") continue;

        $org = $iOrg !== null ? trim($r[$iOrg] ?? "") : "";
        if (strtoupper($org) === "N/A") $org = "";

        $event = [
            "name"   => $name,
            "date"   => $date,
            "org"     => $org,
            "status"  => $status,
            "is_past" => $isPast,
        ];

        // Tracker Link -> Sign Up button (only real URLs; the word "Link" is ignored)
        $link = $iLink !== null ? trim($r[$iLink] ?? "") : "";
        if (preg_match('#^https?://#i', $link)) {
            $event["signup_link"] = $link;
        }

        $key = strtolower($name);
        foreach ($overrides as $oName => $extra) {
            if (strtolower(trim($oName)) === $key) {
                $event = array_merge($event, $extra);
                break;
            }
        }

        $events[] = $event;
    }

    // Soonest first, undated last
    usort($events, function ($a, $b) {
        if ($a["date"] === $b["date"]) return strcmp($a["name"], $b["name"]);
        if ($a["date"] === "") return 1;
        if ($b["date"] === "") return -1;
        return strcmp($a["date"], $b["date"]);
    });

    return array_slice($events, 0, $max);
}

function vol_build_google_link($event, $tz) {

    $zone = new DateTimeZone($tz);
    $desc = $event["description"] ?? "";
    $loc  = $event["location"] ?? "";

    if (!empty($event["start_time"])) {
        $start = new DateTime($event["date"] . " " . $event["start_time"], $zone);
        if (!empty($event["end_time"])) {
            $end = new DateTime($event["date"] . " " . $event["end_time"], $zone);
        } else {
            $end = clone $start;
            $end->modify("+1 hour");
        }
        $dates = $start->format("Ymd\THis") . "/" . $end->format("Ymd\THis");
    } else {
        $start = new DateTime($event["date"], $zone);
        $end   = clone $start;
        $end->modify("+1 day");
        $dates = $start->format("Ymd") . "/" . $end->format("Ymd");
    }

    $params = [
        "action"  => "TEMPLATE",
        "text"    => $event["name"],
        "dates"   => $dates,
        "details" => $desc,
        "location"=> $loc,
        "ctz"     => $tz
    ];

    return "https://www.google.com/calendar/render?" . http_build_query($params);
}

function vol_build_ics_href($event, $tz) {

    $zone  = new DateTimeZone($tz);
    $stamp = new DateTime("now", $zone);

    $escape = function ($text) {
        $text = str_replace(["\\", ",", ";"], ["\\\\", "\\,", "\\;"], $text);
        return preg_replace('/\s+/', ' ', trim($text));
    };

    if (!empty($event["start_time"])) {
        $start = new DateTime($event["date"] . " " . $event["start_time"], $zone);
        if (!empty($event["end_time"])) {
            $end = new DateTime($event["date"] . " " . $event["end_time"], $zone);
        } else {
            $end = clone $start;
            $end->modify("+1 hour");
        }
        $dtStart = "DTSTART:" . $start->format("Ymd\THis");
        $dtEnd   = "DTEND:"   . $end->format("Ymd\THis");
    } else {
        $start = new DateTime($event["date"], $zone);
        $end   = clone $start;
        $end->modify("+1 day");
        $dtStart = "DTSTART;VALUE=DATE:" . $start->format("Ymd");
        $dtEnd   = "DTEND;VALUE=DATE:"   . $end->format("Ymd");
    }

    $ics  = "BEGIN:VCALENDAR\r\n";
    $ics .= "VERSION:2.0\r\n";
    $ics .= "PRODID:-//Detachment 842//Volunteer Events//EN\r\n";
    $ics .= "BEGIN:VEVENT\r\n";
    $ics .= "UID:" . md5($event["name"] . $event["date"]) . "@det842\r\n";
    $ics .= "DTSTAMP:" . $stamp->format("Ymd\THis") . "\r\n";
    $ics .= $dtStart . "\r\n";
    $ics .= $dtEnd . "\r\n";
    $ics .= "SUMMARY:" . $escape($event["name"]) . "\r\n";
    $ics .= "DESCRIPTION:" . $escape($event["description"] ?? "") . "\r\n";
    $ics .= "LOCATION:" . $escape($event["location"] ?? "") . "\r\n";
    $ics .= "END:VEVENT\r\n";
    $ics .= "END:VCALENDAR\r\n";

    return "data:text/calendar;charset=utf-8;base64," . base64_encode($ics);
}

function vol_format_date($dateStr) {
    $d = new DateTime($dateStr);
    return $d->format("F j, Y");
}

function vol_format_time_range($startStr, $endStr) {
    $s = DateTime::createFromFormat("H:i", $startStr);
    if ($endStr === "" || $endStr === null) {
        return $s->format("g:i A");
    }
    $e = DateTime::createFromFormat("H:i", $endStr);
    return $s->format("g:i A") . " – " . $e->format("g:i A");
}

// "Goals" tab -> total service hours. Finds the "5,627.75/3,500" cell that sits
// above the "TOTAL SERVICE HOURS" label. Returns ["done"=>float,"goal"=>float] or null.
function vol_parse_goal_hours($rows) {
    foreach ($rows as $r => $row) {
        foreach ($row as $c => $cell) {
            if (!preg_match('/^\s*([\d,]*\.?\d+)\s*\/\s*([\d,]*\.?\d+)\s*$/', (string)$cell, $m)) continue;
            for ($k = $r + 1; $k <= $r + 6 && isset($rows[$k]); $k++) {
                $t = trim((string)($rows[$k][$c] ?? ""));
                if (preg_match('/[a-z]/i', $t) && stripos($t, "updated:") !== 0) {
                    if (stripos($t, "service hours") !== false) {
                        return [
                            "done" => (float)str_replace(",", "", $m[1]),
                            "goal" => (float)str_replace(",", "", $m[2]),
                        ];
                    }
                    break;
                }
            }
        }
    }
    return null;
}

// Number of COMPLETED events in the Community Service rows (or null if unreadable)
function vol_count_completed($rows, $exclude) {
    $hi = null; $cols = [];
    foreach ($rows as $i => $r) {
        if (strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)($r[0] ?? "")))) === "date"
            && strtolower(trim((string)($r[1] ?? ""))) === "name") {
            $hi = $i;
            foreach ($r as $k => $label) { $cols[strtolower(trim($label))] = $k; }
            break;
        }
    }
    if ($hi === null || !isset($cols["status"])) return null;
    $iName = $cols["name"] ?? 1;
    $n = 0;
    for ($i = $hi + 1; $i < count($rows); $i++) {
        $name   = trim((string)($rows[$i][$iName] ?? ""));
        $status = strtoupper(trim((string)($rows[$i][$cols["status"]] ?? "")));
        if ($name === "" || $status !== "COMPLETED") continue;
        $skip = false;
        foreach ($exclude as $x) { if (stripos($name, $x) !== false) { $skip = true; break; } }
        if (!$skip) $n++;
    }
    return $n;
}

function vol_fmt_num($n) {
    return rtrim(rtrim(number_format((float)$n, 2, ".", ","), "0"), ".");
}

function vol_percent($completed, $goal) {
    if ($goal <= 0) return 0;
    $pct = ($completed / $goal) * 100;
    return min(100, max(0, round($pct)));
}


/*
|--------------------------------------------------------------------------
| LOAD EVENTS
|--------------------------------------------------------------------------
*/

$vol_csv_url = "https://docs.google.com/spreadsheets/d/" . $vol_sheet_id
             . "/gviz/tq?tqx=out:csv&sheet=" . rawurlencode($vol_sheet_name);

$vol_goals_csv_url = "https://docs.google.com/spreadsheets/d/" . $vol_sheet_id
                   . "/gviz/tq?tqx=out:csv&sheet=" . rawurlencode($vol_goals_name);

$vol_goals_jsonp_url = "https://docs.google.com/spreadsheets/d/" . $vol_sheet_id
                     . "/gviz/tq?sheet=" . rawurlencode($vol_goals_name);

$vol_jsonp_url = "https://docs.google.com/spreadsheets/d/" . $vol_sheet_id
               . "/gviz/tq?sheet=" . rawurlencode($vol_sheet_name);

$volunteers = null;
$vol_err    = "";
$vol_source = "Google Sheet";
$vol_rows       = null;
$vol_via_script = false;
$vol_script_err = "";

if ($vol_script_url !== "") {
    // Apps Script feed: includes the real Tracker Link URLs
    $vol_json = vol_fetch_csv(
        $vol_script_url, $vol_cache_seconds, $vol_script_err,
        "Apps Script returned a Google web page instead of data. Redeploy it as a Web app with 'Who has access' set to Anyone, and use the URL ending in /exec"
    );
    if ($vol_json !== false) {
        $vol_rows = vol_json_to_rows($vol_json);
        if ($vol_rows === null) {
            $vol_script_err = "Apps Script URL did not return the expected data (use the Web app URL ending in /exec)";
        } else {
            $vol_via_script = true;
            $vol_script_err = "";
        }
    }
}

if ($vol_rows === null) {
    // Plain Google Sheet feed: no link URLs available
    $vol_err = "";
    $vol_csv = vol_fetch_csv($vol_csv_url, $vol_cache_seconds, $vol_err);
    if ($vol_csv !== false) {
        $vol_rows = vol_csv_to_rows($vol_csv);
    }
}

$vol_events_ok = false;
if ($vol_rows !== null) {
    $vol_done = vol_count_completed($vol_rows, $vol_count_exclude);
    if ($vol_done !== null) {
        $volunteerStats["events_completed"] = $vol_done;
        $vol_events_ok = true;
    }
    $volunteers = vol_parse_sheet($vol_rows, $vol_timezone, $vol_overrides, $vol_max_events, $vol_expire_days);
    if ($volunteers === null) {
        $vol_err = "Sheet was read but the Date/Name header row was not found (check the tab name)";
    }
}

// Service hours for the "Our Impact" bar come from the Goals tab
$vol_goals_ok  = false;
$vol_goals_err = "";
$vol_goals_csv = vol_fetch_csv($vol_goals_csv_url, $vol_cache_seconds, $vol_goals_err);
if ($vol_goals_csv !== false) {
    $vol_hours = vol_parse_goal_hours(vol_csv_to_rows($vol_goals_csv));
    if ($vol_hours !== null) {
        $volunteerStats["hours_completed"] = $vol_hours["done"];
        $volunteerStats["hours_goal"]      = $vol_hours["goal"];
        $vol_goals_ok = true;
    } else {
        $vol_goals_err = "Goals tab read, but 'TOTAL SERVICE HOURS' was not found";
    }
}

if ($volunteers === null) {
    // Sheet unavailable: use the fallback list, with the same expiry rule
    $vol_source = "FALLBACK list";
    $zone       = new DateTimeZone($vol_timezone);
    $cutoff     = new DateTime("today", $zone);
    $cutoff->modify("-" . (int)$vol_expire_days . " days");
    $today      = new DateTime("today", $zone);

    $volunteers = [];
    foreach ($volunteers_fallback as $fb) {
        $d = new DateTime($fb["date"], $zone);
        if ($d < $cutoff) continue;
        $fb["is_past"] = $d < $today;
        $volunteers[]  = $fb;
    }
}

?>

<link rel="stylesheet" href="assets/css/volunteer.css">

<title>Volunteer | Detachment 842</title>


<!-- =========================================================
     INTRO
========================================================= -->

<section class="vol-introduction">

    <div class="vol-container">

        <div class="section-heading centered">

            <p class="section-label">
                COMMUNITY SERVICE
            </p>

            <h2>
                Volunteer <span>Opportunities</span>
            </h2>

            <p>
                Sign up for upcoming service events, add them straight to
                your calendar, and help the detachment give back to the
                San Antonio community.
            </p>

        </div>

    </div>

</section>


<!-- =========================================================
     OPPORTUNITIES GRID
========================================================= -->

<section class="vol-opportunities">

    <div class="vol-container">

        <?php if (isset($_GET["vol_debug"])): ?>
            <pre style="background:#F4F7FA;border:1px solid #D9E0EA;padding:12px;margin:0 0 24px;white-space:pre-wrap;">Source: <?php echo htmlspecialchars($vol_source); ?>

Events shown: <?php echo count($volunteers); ?>

Error: <?php echo htmlspecialchars($vol_err !== "" ? $vol_err : "none"); ?>

Sign Up links: <?php
    if ($vol_script_url === "")      echo "off (no Apps Script URL set in \$vol_script_url)";
    elseif ($vol_via_script)         echo "on (Apps Script is working)";
    else                             echo "OFF - Apps Script problem: " . htmlspecialchars($vol_script_err !== "" ? $vol_script_err : "unknown");
?>

Events completed: <?php echo $vol_events_ok ? (int)$volunteerStats["events_completed"] . " (counted from the sheet)" : "not loaded by server"; ?>

Service hours: <?php echo $vol_goals_ok ? vol_fmt_num($volunteerStats["hours_completed"]) . " / " . vol_fmt_num($volunteerStats["hours_goal"]) . " (from Goals tab)" : "not loaded by server - " . htmlspecialchars($vol_goals_err); ?>

URL: <?php echo htmlspecialchars($vol_csv_url); ?></pre>
            <pre id="vol-js-status" style="background:#F4F7FA;border:1px solid #D9E0EA;padding:12px;margin:0 0 24px;white-space:pre-wrap;">Browser loader: <?php echo $vol_source === "Google Sheet" ? "not needed (server loaded the sheet)" : "running..."; ?>

</pre>
        <?php endif; ?>

        <p id="vol-empty" class="vol-card-description" style="text-align:center;<?php echo empty($volunteers) ? '' : 'display:none;'; ?>">
            No upcoming events right now. Check back soon!
        </p>

        <div class="vol-grid" id="vol-grid">

            <?php foreach ($volunteers as $index => $event): ?>

                <?php
                $hasSpots = !empty($event["spots_total"]);
                $spotsPct = $hasSpots ? vol_percent($event["spots_filled"] ?? 0, $event["spots_total"]) : 0;
                $isFull   = $hasSpots && ($event["spots_filled"] ?? 0) >= $event["spots_total"];

                $metaParts = [];
                if (!empty($event["start_time"])) {
                    $metaParts[] = vol_format_time_range($event["start_time"], $event["end_time"] ?? "");
                }
                if (!empty($event["location"])) {
                    $metaParts[] = htmlspecialchars($event["location"]);
                }
                if (!$metaParts && !empty($event["org"])) {
                    $metaParts[] = htmlspecialchars($event["org"]);
                }
                ?>

                <article class="vol-card">

                    <div class="vol-card-header">

                        <span class="vol-card-date">
                            <?php echo $event["date"] !== "" ? vol_format_date($event["date"]) : "Date TBD"; ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($event["name"]); ?>
                        </h3>

                        <?php if ($metaParts): ?>
                            <p class="vol-card-meta">
                                <?php echo implode("&nbsp;·&nbsp;", $metaParts); ?>
                            </p>
                        <?php endif; ?>

                    </div>


                    <?php if (!empty($event["description"])): ?>
                        <p class="vol-card-description">
                            <?php echo htmlspecialchars($event["description"]); ?>
                        </p>
                    <?php endif; ?>


                    <?php if ($hasSpots): ?>
                        <div class="vol-spots">

                            <div class="vol-spots-bar">
                                <div class="vol-spots-fill" style="width: <?php echo $spotsPct; ?>%;"></div>
                            </div>

                            <span class="vol-spots-label">
                                <?php echo (int)($event["spots_filled"] ?? 0); ?> / <?php echo (int)$event["spots_total"]; ?> spots filled
                            </span>

                        </div>
                    <?php endif; ?>


                    <div class="vol-card-footer">

                        <?php if (!empty($event["signup_link"]) && empty($event["is_past"])): ?>
                            <a
                                class="vol-signup-button <?php echo $isFull ? 'is-full' : ''; ?>"
                                href="<?php echo htmlspecialchars($event["signup_link"]); ?>"
                                target="_blank"
                                rel="noopener"
                            >
                                <?php echo $isFull ? "Waitlist" : "Sign Up"; ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($event["date"] !== "" && empty($event["is_past"])): ?>
                            <details class="vol-calendar-dropdown">

                                <summary>
                                    + Add to Calendar
                                </summary>

                                <div class="vol-calendar-menu">

                                    <a
                                        href="<?php echo htmlspecialchars(vol_build_google_link($event, $vol_timezone)); ?>"
                                        target="_blank"
                                        rel="noopener"
                                    >
                                        Google Calendar
                                    </a>

                                    <a
                                        href="<?php echo vol_build_ics_href($event, $vol_timezone); ?>"
                                        download="<?php echo preg_replace('/[^a-z0-9]+/i', '-', $event["name"]); ?>.ics"
                                    >
                                        Apple / Outlook (.ics)
                                    </a>

                                </div>

                            </details>
                        <?php endif; ?>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<!-- =========================================================
     SEMESTER PROGRESS (bottom of page)
========================================================= -->

<section class="vol-progress">

    <div class="vol-container">

        <div class="section-heading centered">

            <p class="section-label">
                <?php echo htmlspecialchars($volunteerStats["semester_label"]); ?> SO FAR
            </p>

            <h2>
                Our <span>Impact</span>
            </h2>

        </div>


        <div class="vol-progress-grid">

            <div class="vol-progress-item">

                <div class="vol-progress-numbers">
                    <strong id="vol-events-done"><?php echo vol_fmt_num($volunteerStats["events_completed"]); ?></strong>
                    <span>/ <span id="vol-events-goal"><?php echo vol_fmt_num($volunteerStats["events_goal"]); ?></span> events</span>
                </div>

                <div class="vol-progress-bar">
                    <div
                        id="vol-events-fill"
                        class="vol-progress-fill"
                        style="width: <?php echo vol_percent($volunteerStats["events_completed"], $volunteerStats["events_goal"]); ?>%;"
                    ></div>
                </div>

            </div>


            <div class="vol-progress-item">

                <div class="vol-progress-numbers">
                    <strong id="vol-hours-done"><?php echo vol_fmt_num($volunteerStats["hours_completed"]); ?></strong>
                    <span>/ <span id="vol-hours-goal"><?php echo vol_fmt_num($volunteerStats["hours_goal"]); ?></span> hours</span>
                </div>

                <div class="vol-progress-bar">
                    <div
                        id="vol-hours-fill"
                        class="vol-progress-fill"
                        style="width: <?php echo vol_percent($volunteerStats["hours_completed"], $volunteerStats["hours_goal"]); ?>%;"
                    ></div>
                </div>

            </div>

        </div>

    </div>

</section>

<?php if ($vol_source !== "Google Sheet" || !$vol_goals_ok): ?>
<!-- Browser-side loader: used only for whatever the server could not read -->
<script>
(function () {
    var CFG = <?php echo json_encode(["jsonp" => $vol_jsonp_url, "csv" => $vol_csv_url, "script" => $vol_script_url, "goals" => $vol_goals_jsonp_url, "needEvents" => $vol_source !== "Google Sheet", "needGoals" => !$vol_goals_ok, "exclude" => $vol_count_exclude, "expire" => $vol_expire_days, "max" => $vol_max_events, "tz" => $vol_timezone, "overrides" => (object)$vol_overrides], JSON_UNESCAPED_SLASHES); ?>;
    var grid  = document.getElementById("vol-grid");
    var empty = document.getElementById("vol-empty");
    var dbg   = document.getElementById("vol-js-status");
    if (!grid) return;

    function say(msg) { if (dbg) dbg.textContent += msg + "\n"; }
    function esc(s) {
        return String(s).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")
                        .replace(/"/g, "&quot;").replace(/'/g, "&#39;");
    }
    function pad(n) { return (n < 10 ? "0" : "") + n; }
    function ymd(d) { return d.getFullYear() + pad(d.getMonth() + 1) + pad(d.getDate()); }
    function fmtDate(d) { return d.toLocaleDateString("en-US", { month: "long", day: "numeric", year: "numeric" }); }
    function fmtTime(t) {
        var p = t.split(":"), h = parseInt(p[0], 10);
        return ((h % 12) || 12) + ":" + p[1] + " " + (h >= 12 ? "PM" : "AM");
    }
    function stamp(date, t) {
        var p = t.split(":");
        return ymd(date) + "T" + pad(parseInt(p[0], 10)) + p[1] + "00";
    }
    function endTime(e) {
        if (e.end_time) return e.end_time;
        var p = e.start_time.split(":");
        return pad(Math.min(parseInt(p[0], 10) + 1, 23)) + ":" + p[1];
    }
    function nextDay(d) { var n = new Date(d); n.setDate(n.getDate() + 1); return n; }
    function icsEsc(s) {
        return String(s).replace(/\\/g, "\\\\").replace(/,/g, "\\,").replace(/;/g, "\;").replace(/\s+/g, " ").trim();
    }

    function parseCSV(text) {
        var rows = [], row = [], cell = "", q = false;
        for (var i = 0; i < text.length; i++) {
            var c = text[i];
            if (q) {
                if (c === '"') {
                    if (text[i + 1] === '"') { cell += '"'; i++; } else { q = false; }
                } else { cell += c; }
            } else if (c === '"') { q = true; }
            else if (c === ",") { row.push(cell); cell = ""; }
            else if (c === "\n") { row.push(cell); rows.push(row); row = []; cell = ""; }
            else if (c !== "\r") { cell += c; }
        }
        if (cell !== "" || row.length) { row.push(cell); rows.push(row); }
        return rows;
    }

    function build(rows) {
        var hi = -1, cols = {};
        for (var i = 0; i < rows.length; i++) {
            var a = (rows[i][0] || "").replace(/^\uFEFF/, "").trim().toLowerCase();
            var b = (rows[i][1] || "").trim().toLowerCase();
            if (a === "date" && b === "name") {
                hi = i;
                rows[i].forEach(function (l, k) { cols[l.trim().toLowerCase()] = k; });
                break;
            }
        }
        if (hi < 0) return null;

        var iDate   = cols["date"] !== undefined ? cols["date"] : 0;
        var iName   = cols["name"] !== undefined ? cols["name"] : 1;
        var iOrg    = cols["org"];
        var iStatus = cols["status"];
        var iLink   = cols["tracker link"];

        var today = new Date(); today.setHours(0, 0, 0, 0);
        var cutoff = new Date(today); cutoff.setDate(cutoff.getDate() - CFG.expire);

        var ov = {};
        Object.keys(CFG.overrides).forEach(function (k) { ov[k.trim().toLowerCase()] = CFG.overrides[k]; });

        var out = [];
        for (var r = hi + 1; r < rows.length; r++) {
            var row  = rows[r];
            var name = (row[iName] || "").trim();
            if (!name) continue;

            var status = iStatus !== undefined ? (row[iStatus] || "").trim().toUpperCase() : "";
            if (status === "CANCELED" || status === "CANCELLED") continue;

            var ds = (row[iDate] || "").trim(), date = null, isPast = false;
            var m = /^(\d{1,2})\/(\d{1,2})\/(\d{4})$/.exec(ds);
            if (m) {
                date = new Date(+m[3], +m[1] - 1, +m[2]);
                if (date < cutoff) continue;
                isPast = date < today;
            }
            if (!date && status === "COMPLETED") continue;

            var org = iOrg !== undefined ? (row[iOrg] || "").trim() : "";
            if (org.toUpperCase() === "N/A") org = "";

            var ev = { name: name, date: date, org: org, is_past: isPast };
            var link = iLink !== undefined ? (row[iLink] || "").trim() : "";
            if (/^https?:\/\//i.test(link)) ev.signup_link = link;
            var extra = ov[name.toLowerCase()];
            if (extra) { for (var k in extra) { ev[k] = extra[k]; } }
            out.push(ev);
        }

        out.sort(function (a, b) {
            if (!a.date && !b.date) return a.name < b.name ? -1 : 1;
            if (!a.date) return 1;
            if (!b.date) return -1;
            return (a.date - b.date) || (a.name < b.name ? -1 : 1);
        });
        return out.slice(0, CFG.max);
    }

    function gLink(e) {
        var dates;
        if (e.start_time) {
            dates = stamp(e.date, e.start_time) + "/" + stamp(e.date, endTime(e));
        } else {
            dates = ymd(e.date) + "/" + ymd(nextDay(e.date));
        }
        return "https://www.google.com/calendar/render?action=TEMPLATE" +
            "&text="     + encodeURIComponent(e.name) +
            "&dates="    + dates +
            "&details="  + encodeURIComponent(e.description || "") +
            "&location=" + encodeURIComponent(e.location || "") +
            "&ctz="      + encodeURIComponent(CFG.tz);
    }

    function icsLink(e) {
        var s, en, now = new Date();
        if (e.start_time) {
            s  = "DTSTART:" + stamp(e.date, e.start_time);
            en = "DTEND:"   + stamp(e.date, endTime(e));
        } else {
            s  = "DTSTART;VALUE=DATE:" + ymd(e.date);
            en = "DTEND;VALUE=DATE:"   + ymd(nextDay(e.date));
        }
        var ics = [
            "BEGIN:VCALENDAR", "VERSION:2.0", "PRODID:-//Detachment 842//Volunteer Events//EN", "BEGIN:VEVENT",
            "UID:" + ymd(e.date) + "-" + e.name.replace(/[^a-z0-9]/gi, "") + "@det842",
            "DTSTAMP:" + ymd(now) + "T" + pad(now.getHours()) + pad(now.getMinutes()) + pad(now.getSeconds()),
            s, en,
            "SUMMARY:" + icsEsc(e.name),
            "DESCRIPTION:" + icsEsc(e.description || ""),
            "LOCATION:" + icsEsc(e.location || ""),
            "END:VEVENT", "END:VCALENDAR"
        ].join("\r\n") + "\r\n";
        return "data:text/calendar;charset=utf-8;base64," + btoa(unescape(encodeURIComponent(ics)));
    }

    function card(e) {
        var meta = [];
        if (e.start_time) meta.push(esc(fmtTime(e.start_time) + (e.end_time ? " \u2013 " + fmtTime(e.end_time) : "")));
        if (e.location) meta.push(esc(e.location));
        if (!meta.length && e.org) meta.push(esc(e.org));

        var hasSpots = !!e.spots_total;
        var filled   = e.spots_filled || 0;
        var isFull   = hasSpots && filled >= e.spots_total;
        var pct      = hasSpots ? Math.min(100, Math.max(0, Math.round(filled / e.spots_total * 100))) : 0;

        var h = '<article class="vol-card"><div class="vol-card-header">' +
            '<span class="vol-card-date">' + (e.date ? esc(fmtDate(e.date)) : "Date TBD") + '</span>' +
            '<h3>' + esc(e.name) + '</h3>' +
            (meta.length ? '<p class="vol-card-meta">' + meta.join("&nbsp;&middot;&nbsp;") + '</p>' : '') +
            '</div>';

        if (e.description) h += '<p class="vol-card-description">' + esc(e.description) + '</p>';

        if (hasSpots) {
            h += '<div class="vol-spots"><div class="vol-spots-bar"><div class="vol-spots-fill" style="width:' + pct + '%;"></div></div>' +
                 '<span class="vol-spots-label">' + filled + ' / ' + e.spots_total + ' spots filled</span></div>';
        }

        h += '<div class="vol-card-footer">';
        if (e.signup_link && !e.is_past) {
            h += '<a class="vol-signup-button ' + (isFull ? 'is-full' : '') + '" href="' + esc(e.signup_link) +
                 '" target="_blank" rel="noopener">' + (isFull ? "Waitlist" : "Sign Up") + '</a>';
        }
        if (e.date && !e.is_past) {
            h += '<details class="vol-calendar-dropdown"><summary>+ Add to Calendar</summary><div class="vol-calendar-menu">' +
                 '<a href="' + esc(gLink(e)) + '" target="_blank" rel="noopener">Google Calendar</a>' +
                 '<a href="' + esc(icsLink(e)) + '" download="' + esc(e.name.replace(/[^a-z0-9]+/gi, "-")) + '.ics">Apple / Outlook (.ics)</a>' +
                 '</div></details>';
        }
        return h + '</div></article>';
    }

    function cellText(cell) {
        if (!cell) return "";
        var v = cell.v, f = cell.f;
        if (typeof v === "string") {
            var m = /^Date\((\d+),(\d+),(\d+)/.exec(v);
            if (m) return (+m[2] + 1) + "/" + (+m[3]) + "/" + m[1];
            return v;
        }
        if (f !== undefined && f !== null) return String(f);
        return (v === undefined || v === null) ? "" : String(v);
    }

    function toRows(resp) {
        var t = resp.table, rows = [];
        rows.push(t.cols.map(function (c) { return c.label || ""; }));
        t.rows.forEach(function (r) {
            rows.push((r.c || []).map(cellText));
        });
        return rows;
    }

    // JSONP: a <script> tag is not subject to CORS, so this works from any site
    function loadJSONP(makeSrc, ok, fail) {
        var name = "volCb" + Date.now() + Math.floor(Math.random() * 1000), done = false, s = document.createElement("script");
        var timer = setTimeout(function () { finish(function () { fail("timed out"); }); }, 10000);
        function finish(fn) {
            if (done) return;
            done = true;
            clearTimeout(timer);
            try { delete window[name]; } catch (e) { window[name] = undefined; }
            if (s.parentNode) s.parentNode.removeChild(s);
            fn();
        }
        window[name] = function (resp) { finish(function () { ok(resp); }); };
        s.onerror = function () { finish(function () { fail("script failed to load"); }); };
        s.src = makeSrc(name);
        document.head.appendChild(s);
    }

    // Count of finished events for the "Our Impact" bar
    function countCompleted(rows) {
        var hi = -1, cols = {};
        for (var i = 0; i < rows.length; i++) {
            var a = (rows[i][0] || "").replace(/^\uFEFF/, "").trim().toLowerCase();
            var b = (rows[i][1] || "").trim().toLowerCase();
            if (a === "date" && b === "name") {
                hi = i;
                rows[i].forEach(function (l, k) { cols[l.trim().toLowerCase()] = k; });
                break;
            }
        }
        if (hi < 0 || cols["status"] === undefined) return null;
        var iName = cols["name"] !== undefined ? cols["name"] : 1, n = 0;
        for (var r = hi + 1; r < rows.length; r++) {
            var name = (rows[r][iName] || "").trim();
            var status = (rows[r][cols["status"]] || "").trim().toUpperCase();
            if (!name || status !== "COMPLETED") continue;
            var skip = false;
            (CFG.exclude || []).forEach(function (x) { if (name.toLowerCase().indexOf(x.toLowerCase()) >= 0) skip = true; });
            if (!skip) n++;
        }
        return n;
    }

    function showEvents(n) {
        var d = document.getElementById("vol-events-done");
        var g = document.getElementById("vol-events-goal");
        var f = document.getElementById("vol-events-fill");
        var goal = g ? parseFloat(g.textContent.replace(/,/g, "")) : 0;
        if (d) d.textContent = n.toLocaleString("en-US");
        if (f) f.style.width = (goal > 0 ? Math.min(100, Math.max(0, Math.round(n / goal * 100))) : 0) + "%";
        say("Events completed: " + n + ".");
    }

    function render(rows, via) {
        var done = countCompleted(rows);
        if (done !== null) showEvents(done);
        var ev = build(rows);
        if (!ev) { say("Header row (Date, Name) not found - check the tab name."); return false; }
        say("Loaded " + ev.length + " events (" + via + ").");
        grid.innerHTML = ev.map(card).join("");
        if (empty) empty.style.display = ev.length ? "none" : "";
        return true;
    }

    function viaCSV() {
        if (!window.fetch) { say("CSV fallback unavailable (no fetch support)."); return; }
        fetch(CFG.csv)
            .then(function (r) {
                say("CSV request: HTTP " + r.status);
                if (!r.ok) throw new Error("HTTP " + r.status);
                return r.text();
            })
            .then(function (t) { render(parseCSV(t), "csv, no sign-up links"); })
            .catch(function (err) { say("CSV request failed: " + err); });
    }

    function viaGviz() {
        loadJSONP(function (n) {
            return CFG.jsonp + "&tqx=" + encodeURIComponent("out:json;responseHandler:" + n);
        }, function (resp) {
            if (!resp || resp.status !== "ok" || !resp.table) {
                say("Sheet returned an error: " + JSON.stringify((resp && resp.errors) || resp));
                viaCSV();
                return;
            }
            render(toRows(resp), "google sheet, no sign-up links");
        }, function (why) {
            say("Sheet request failed: " + why);
            viaCSV();
        });
    }

    function viaScript() {
        loadJSONP(function (n) {
            return CFG.script + (CFG.script.indexOf("?") < 0 ? "?" : "&") + "callback=" + n;
        }, function (resp) {
            if (resp && resp.rows) { render(resp.rows, "apps script, with sign-up links"); return; }
            say("Apps Script returned an error: " + JSON.stringify(resp));
            viaGviz();
        }, function (why) {
            say("Apps Script request failed: " + why);
            viaGviz();
        });
    }

    // ---- Service hours for the "Our Impact" bar (Goals tab: "5,627.75/3,500") ----
    function parseGoalHours(rows) {
        var re = /^\s*([\d,]*\.?\d+)\s*\/\s*([\d,]*\.?\d+)\s*$/;
        for (var r = 0; r < rows.length; r++) {
            for (var c = 0; c < rows[r].length; c++) {
                var m = re.exec(rows[r][c] || "");
                if (!m) continue;
                for (var k = r + 1; k <= r + 6 && k < rows.length; k++) {
                    var t = (rows[k][c] || "").trim();
                    if (/[a-z]/i.test(t) && !/^updated:/i.test(t)) {
                        if (/service hours/i.test(t)) {
                            return { done: parseFloat(m[1].replace(/,/g, "")), goal: parseFloat(m[2].replace(/,/g, "")) };
                        }
                        break;
                    }
                }
            }
        }
        return null;
    }

    function showHours(h) {
        var fmt = function (n) { return n.toLocaleString("en-US", { maximumFractionDigits: 2 }); };
        var d = document.getElementById("vol-hours-done");
        var g = document.getElementById("vol-hours-goal");
        var f = document.getElementById("vol-hours-fill");
        if (d) d.textContent = fmt(h.done);
        if (g) g.textContent = fmt(h.goal);
        if (f) f.style.width = (h.goal > 0 ? Math.min(100, Math.max(0, Math.round(h.done / h.goal * 100))) : 0) + "%";
        say("Service hours: " + fmt(h.done) + " / " + fmt(h.goal) + " (goals tab).");
    }

    function loadGoals() {
        loadJSONP(function (n) {
            return CFG.goals + "&tqx=" + encodeURIComponent("out:json;responseHandler:" + n);
        }, function (resp) {
            if (!resp || resp.status !== "ok" || !resp.table) { say("Goals tab returned an error."); return; }
            var h = parseGoalHours(toRows(resp));
            if (h) showHours(h); else say("Could not find 'TOTAL SERVICE HOURS' on the Goals tab.");
        }, function (why) { say("Goals tab request failed: " + why); });
    }

    if (CFG.needEvents) { if (CFG.script) { viaScript(); } else { viaGviz(); } }
    if (CFG.needGoals)  { loadGoals(); }
})();
</script>
<?php endif; ?>

</body>
</html>

<?php require('footer.php'); ?>