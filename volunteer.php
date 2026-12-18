<?php
$poc_required_level = 1;   // optional, 1 is the default
require_once __DIR__ . '/poc_guard.php';
?>

<?php
/*
=======================================================================
 VOLUNTEER PAGE  -  Detachment 842 website
=======================================================================

 WHAT THIS PAGE DOES
   - Lists upcoming community-service events as cards, each with a
     Sign Up button and an Add-to-Calendar menu.
   - Shows the "Our Impact" totals (events completed, service hours).
   - Everything comes from the unit's Google Sheet ("F26 Master Event
     Tracker"). To add, change or cancel an event, edit the SHEET.
     You do not need to touch this file for that.

 FILES THAT BELONG TO THIS PAGE
   volunteer.php                      this file (settings + page)
   assets/css/volunteer.css           styling
   assets/js/volunteer-fallback.js    backup loader. Only runs when this web
                                      server cannot reach Google by itself.
   det842_sheet_feed.gs               Google Apps Script. It lives INSIDE the
                                      Google Sheet (Extensions > Apps Script),
                                      not on the web server. Copy kept here.
   VOLUNTEER_HANDOFF.md               step-by-step guide for the next maintainer

 WHERE DO I CHANGE THINGS?
   Add / finish / cancel an event ........ the Google Sheet
   Time, place, description, open spots .. $vol_overrides   (section 2)
   Goals, expiry days, semester label .... settings         (section 1)
   Sign Up buttons ....................... one-time Apps Script setup,
                                           then paste its URL into $vol_script_url

 HOW THE SHEET IS READ
   1. Events come from the "Community Service Events" tab. A row needs a
      Date (M/D/YYYY), a Name and a Status.
        - CANCELED rows are hidden.
        - A row disappears $vol_expire_days days after its date.
        - A row with no date shows last as "Date TBD".
   2. Sign Up buttons use the "Tracker Link" column. Those cells are
      hyperlinks that just say "Link", and Google's normal export drops the
      real address. The Apps Script reads the address and passes it along.
   3. "Our Impact" hours come from the "TOTAL SERVICE HOURS" cell on the
      Goals tab. "Events completed" is the number of COMPLETED rows on the
      events tab.
   4. The server keeps a saved copy of the sheet for $vol_cache_seconds, so a
      sheet edit can take up to 5 minutes to show up.

 KEEP THESE TRUE OR THE PAGE STOPS UPDATING
   - The sheet is shared as "Anyone with the link can view".
   - The tab names still match $vol_events_tab and $vol_goals_tab.
   - The events tab still has the header row: Date, Name, Org, Status,
     Tracker Link (extra columns are fine).
   - The Goals tab still has the "TOTAL SERVICE HOURS" label.

 WHEN SOMETHING LOOKS WRONG
   volunteer.php?vol_debug=1     shows what loaded, what did not, and why
   volunteer.php?vol_refresh=1   skips the saved copy once

 TWO LOADERS (why the rules exist in both PHP and JavaScript)
   The server reads the sheet first. If the web host blocks outgoing
   connections (no cURL / OpenSSL), the visitor's browser reads it instead
   using assets/js/volunteer-fallback.js. Both apply the same rules. If you
   change a rule in the functions below (expiry, CANCELED, counting...),
   make the same change in that .js file.

 NOTE FOR LIVE SERVERS
   Keep PHP's display_errors OFF in production. A warning printed before the
   page starts can break the POC login (session cookies cannot be set after
   output has begun).
*/

$page_title = 'Volunteer | Detachment 842';
  require('header.php');



/*
=======================================================================
 1. SETTINGS  (the part you are allowed to edit)
=======================================================================
*/

// ---- Where the data lives ---------------------------------------------
$vol_sheet_id   = "1EHDtaVV8iejSSIjRtvQBimGtarUu3YCiNF5QE5jjTo4";  // the long ID in the sheet's address
$vol_events_tab = "Community Service Events";                       // tab names, spelled exactly as in the sheet
$vol_goals_tab  = "Goals";

// Apps Script web-app URL (ends in /exec). Turns "Tracker Link" cells into
// Sign Up buttons. Leave "" to run without Sign Up buttons.
$vol_script_url = "https://script.google.com/macros/s/AKfycbwzil5BzdbG6oPi0aq9_5VRe3G6fGkuCrPofUd_v5DGZsAGYrN0_Ucb6xvyyQBC6nTsqA/exec";

// ---- What shows on the page -------------------------------------------
$vol_expire_days = 5;     // hide an event this many days after its date
$vol_max_events  = 50;    // never show more cards than this
$vol_timezone    = "America/Chicago";   // used for Add-to-Calendar times

// Names containing any of these words are NOT counted as "events completed"
// (they are bulk hour entries, not single events). Not case sensitive.
$vol_count_exclude = ["individual volunteer"];

// ---- "Our Impact" bar -------------------------------------------------
// Only the label and the events goal are typed by hand. The completed
// numbers (and the hours goal) are filled in from the sheet automatically.
$vol_stats = [
    "semester_label"   => "Fall 2026",
    "events_goal"      => 20,
    "hours_goal"       => 3500,   // only used if the Goals tab cannot be read
    "events_completed" => 0,      // filled in automatically
    "hours_completed"  => 0,      // filled in automatically
];

// ---- Speed ------------------------------------------------------------
$vol_cache_seconds = 300;   // how long the server keeps its saved copy of the sheet


/*
=======================================================================
 2. EXTRA DETAILS FOR SPECIFIC EVENTS  (optional)
=======================================================================
 The sheet has no time, place or description, so add them here. The key is
 the event name exactly as it appears in the sheet (capitals do not matter).
 Every field is optional. Anything you set here beats the sheet.

     "SA Activate MARATHON" => [
         "start_time"   => "05:00",                       // 24-hour HH:MM
         "end_time"     => "10:00",
         "location"     => "Alamodome, San Antonio, TX",
         "description"  => "Help support the marathon course.",
         "spots_filled" => 4,
         "spots_total"  => 20,
         "signup_link"  => "https://forms.gle/your-form",  // beats the sheet's Tracker Link
     ],
*/

$vol_overrides = [

];


/*
=======================================================================
 3. HELPER FUNCTIONS  (no need to edit)
=======================================================================
*/

// ---- Talking to Google ------------------------------------------------

// Web address of one tab. $format "csv" is for this server, "json" is for
// the browser backup (the JavaScript adds its own ending).
function vol_sheet_url($sheetId, $tab, $format) {
    $base = "https://docs.google.com/spreadsheets/d/" . $sheetId . "/gviz/tq?";
    if ($format === "csv") {
        return $base . "tqx=out:csv&sheet=" . rawurlencode($tab);
    }
    return $base . "sheet=" . rawurlencode($tab);
}

// Download a URL, keeping a saved copy for $cacheSeconds. Returns the text,
// or false if it could not be read. $error is filled in when something went wrong.
function vol_fetch_url($url, $cacheSeconds, &$error, $htmlError = "Google returned a web page instead of data (the sheet is not shared publicly)") {

    $error     = "";
    $cacheFile = sys_get_temp_dir() . "/det842_vol_" . md5($url) . ".cache";

    // A recent saved copy is good enough.
    if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < $cacheSeconds) {
        return file_get_contents($cacheFile);
    }

    $body = vol_http_get($url, $error);

    // A sign-in or error page comes back as HTML instead of data.
    if ($body !== false) {
        $start = strtolower(substr(ltrim($body), 0, 15));
        if (strpos($start, "<!doctype") === 0 || strpos($start, "<html") === 0) {
            $body  = false;
            $error = $htmlError;
        }
    }

    if ($body !== false) {
        @file_put_contents($cacheFile, $body);
        return $body;
    }

    // Google could not be reached: an older saved copy beats nothing.
    if (is_file($cacheFile)) {
        $error .= " - showing the last saved copy";
        return file_get_contents($cacheFile);
    }

    return false;
}

// One plain GET request. Uses cURL when available, PHP streams otherwise.
function vol_http_get($url, &$error) {

    if (function_exists("curl_init")) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,   // Apps Script answers with a redirect
            CURLOPT_TIMEOUT        => 6,
            CURLOPT_CONNECTTIMEOUT => 4,
        ]);
        $body   = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $reason = curl_error($ch);

        if ($body !== false && $status === 200) {
            return $body;
        }
        $error = "cURL failed: HTTP " . $status . ($reason !== "" ? " - " . $reason : "");
        return false;
    }

    $context = stream_context_create(["http" => [
        "timeout"         => 6,
        "follow_location" => 1,
        "ignore_errors"   => true,
        "header"          => "User-Agent: Det842-Website\r\n",
    ]]);

    // fopen + stream_get_meta_data works on every PHP version. Do not switch
    // this to file_get_contents + the old magic response-header variable:
    // PHP 8.5 prints a deprecation notice for it, and that notice breaks sessions.
    $body   = false;
    $status = "no response";
    $stream = @fopen($url, "r", false, $context);
    if ($stream) {
        $body = stream_get_contents($stream);
        $meta = stream_get_meta_data($stream);
        fclose($stream);
        foreach (($meta["wrapper_data"] ?? []) as $line) {
            if (is_string($line) && strpos($line, "HTTP/") === 0) {
                $status = $line;
            }
        }
    }

    if ($body !== false && strpos($status, " 200") !== false) {
        return $body;
    }

    $last  = error_get_last();
    $error = "Could not open the address: " . $status
           . ($last ? " - " . $last["message"] : "")
           . " | cURL=" . (function_exists("curl_init") ? "yes" : "NO")
           . " | allow_url_fopen=" . (ini_get("allow_url_fopen") ? "on" : "OFF")
           . " | openssl=" . (extension_loaded("openssl") ? "yes" : "NO");
    return false;
}

// ---- Turning downloads into rows --------------------------------------

// CSV text -> list of rows
function vol_csv_to_rows($csv) {
    $rows   = [];
    $handle = fopen("php://temp", "r+");
    fwrite($handle, $csv);
    rewind($handle);
    while (($row = fgetcsv($handle, 0, ",", "\"", "")) !== false) {
        $rows[] = $row;
    }
    fclose($handle);
    return $rows;
}

// Apps Script JSON text -> list of rows (null if it is not the expected JSON)
function vol_json_to_rows($json) {
    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data["rows"]) || !is_array($data["rows"])) {
        return null;
    }
    return $data["rows"];
}

// Find the header row of the events tab (the row that starts "Date, Name").
// Returns ["index" => row number, "cols" => ["date" => 0, "name" => 1, ...]] or null.
function vol_find_header($rows) {
    foreach ($rows as $i => $row) {
        $first  = strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string)($row[0] ?? ""))));
        $second = strtolower(trim((string)($row[1] ?? "")));

        if ($first === "date" && $second === "name") {
            $cols = [];
            foreach ($row as $k => $label) {
                $cols[strtolower(trim((string)$label))] = $k;
            }
            return ["index" => $i, "cols" => $cols];
        }
    }
    return null;
}

// ---- Reading the sheet ------------------------------------------------

// Rows -> the list of events to show (soonest first). Null if the header is missing.
function vol_parse_events($rows, $tz, $overrides, $maxEvents, $expireDays) {

    $header = vol_find_header($rows);
    if ($header === null) return null;

    $cols    = $header["cols"];
    $iDate   = $cols["date"]         ?? 0;
    $iName   = $cols["name"]         ?? 1;
    $iOrg    = $cols["org"]          ?? null;
    $iStatus = $cols["status"]       ?? null;
    $iLink   = $cols["tracker link"] ?? null;

    $zone   = new DateTimeZone($tz);
    $today  = new DateTime("today", $zone);
    $cutoff = (clone $today)->modify("-" . (int)$expireDays . " days");

    $events = [];

    for ($i = $header["index"] + 1; $i < count($rows); $i++) {
        $row = $rows[$i];

        $name = trim((string)($row[$iName] ?? ""));
        if ($name === "") continue;                       // blank and TOTAL rows

        $status = $iStatus !== null ? strtoupper(trim((string)($row[$iStatus] ?? ""))) : "";
        if ($status === "CANCELED" || $status === "CANCELLED") continue;

        // Date: expired events are dropped, recent ones stay (without buttons).
        $date   = "";
        $isPast = false;
        $parsed = DateTime::createFromFormat("!n/j/Y", trim((string)($row[$iDate] ?? "")), $zone);
        if ($parsed !== false) {
            if ($parsed < $cutoff) continue;
            $date   = $parsed->format("Y-m-d");
            $isPast = $parsed < $today;
        }
        if ($date === "" && $status === "COMPLETED") continue;   // finished and undated: nothing to show

        $org = $iOrg !== null ? trim((string)($row[$iOrg] ?? "")) : "";
        if (strtoupper($org) === "N/A") $org = "";

        $event = [
            "name"    => $name,
            "date"    => $date,
            "org"     => $org,
            "status"  => $status,
            "is_past" => $isPast,
        ];

        // Tracker Link -> Sign Up button. Only real addresses count; the plain
        // word "Link" (what the normal export gives us) is ignored.
        $link = $iLink !== null ? trim((string)($row[$iLink] ?? "")) : "";
        if (preg_match('#^https?://#i', $link)) {
            $event["signup_link"] = $link;
        }

        // Extra details from section 2 beat the sheet.
        foreach ($overrides as $overrideName => $extra) {
            if (strtolower(trim($overrideName)) === strtolower($name)) {
                $event = array_merge($event, $extra);
                break;
            }
        }

        $events[] = $event;
    }

    // Soonest first; undated events last.
    usort($events, function ($a, $b) {
        if ($a["date"] === $b["date"]) return strcmp($a["name"], $b["name"]);
        if ($a["date"] === "")         return 1;
        if ($b["date"] === "")         return -1;
        return strcmp($a["date"], $b["date"]);
    });

    return array_slice($events, 0, $maxEvents);
}

// How many events are COMPLETED (null if the Status column is missing).
function vol_count_completed($rows, $excludeWords) {

    $header = vol_find_header($rows);
    if ($header === null || !isset($header["cols"]["status"])) return null;

    $iName   = $header["cols"]["name"] ?? 1;
    $iStatus = $header["cols"]["status"];
    $count   = 0;

    for ($i = $header["index"] + 1; $i < count($rows); $i++) {
        $name   = trim((string)($rows[$i][$iName] ?? ""));
        $status = strtoupper(trim((string)($rows[$i][$iStatus] ?? "")));
        if ($name === "" || $status !== "COMPLETED") continue;

        foreach ($excludeWords as $word) {
            if (stripos($name, $word) !== false) continue 2;
        }
        $count++;
    }
    return $count;
}

// Goals tab -> ["done" => 5627.75, "goal" => 3500], or null.
// The tab shows "5,627.75/3,500" in a cell with the label "TOTAL SERVICE HOURS"
// a few rows BELOW it, so we find each "x/y" cell and check the label under it.
function vol_parse_goal_hours($rows) {
    foreach ($rows as $r => $row) {
        foreach ($row as $c => $cell) {

            if (!preg_match('/^\s*([\d,]*\.?\d+)\s*\/\s*([\d,]*\.?\d+)\s*$/', (string)$cell, $m)) continue;

            for ($k = $r + 1; $k <= $r + 6 && isset($rows[$k]); $k++) {
                $label = trim((string)($rows[$k][$c] ?? ""));
                if (!preg_match('/[a-z]/i', $label) || stripos($label, "updated:") === 0) continue;

                if (stripos($label, "service hours") !== false) {
                    return [
                        "done" => (float)str_replace(",", "", $m[1]),
                        "goal" => (float)str_replace(",", "", $m[2]),
                    ];
                }
                break;   // first label under this number belongs to a different total
            }
        }
    }
    return null;
}

// ---- Calendar buttons -------------------------------------------------

// Start and end of an event. No start time = an all-day event.
function vol_event_times($event, $tz) {
    $zone = new DateTimeZone($tz);

    if (empty($event["start_time"])) {
        $start = new DateTime($event["date"], $zone);
        return ["all_day" => true, "start" => $start, "end" => (clone $start)->modify("+1 day")];
    }

    $start = new DateTime($event["date"] . " " . $event["start_time"], $zone);
    $end   = !empty($event["end_time"])
        ? new DateTime($event["date"] . " " . $event["end_time"], $zone)
        : (clone $start)->modify("+1 hour");

    return ["all_day" => false, "start" => $start, "end" => $end];
}

// "Google Calendar" link
function vol_google_calendar_link($event, $tz) {
    $t      = vol_event_times($event, $tz);
    $format = $t["all_day"] ? "Ymd" : "Ymd\THis";

    return "https://www.google.com/calendar/render?" . http_build_query([
        "action"   => "TEMPLATE",
        "text"     => $event["name"],
        "dates"    => $t["start"]->format($format) . "/" . $t["end"]->format($format),
        "details"  => $event["description"] ?? "",
        "location" => $event["location"] ?? "",
        "ctz"      => $tz,
    ]);
}

// "Apple / Outlook (.ics)" download, built right into the link
function vol_ics_link($event, $tz) {
    $t     = vol_event_times($event, $tz);
    $stamp = new DateTime("now", new DateTimeZone($tz));

    $clean = function ($text) {
        $text = str_replace(["\\", ",", ";"], ["\\\\", "\\,", "\\;"], $text);
        return preg_replace('/\s+/', ' ', trim($text));
    };

    if ($t["all_day"]) {
        $starts = "DTSTART;VALUE=DATE:" . $t["start"]->format("Ymd");
        $ends   = "DTEND;VALUE=DATE:"   . $t["end"]->format("Ymd");
    } else {
        $starts = "DTSTART:" . $t["start"]->format("Ymd\THis");
        $ends   = "DTEND:"   . $t["end"]->format("Ymd\THis");
    }

    $ics = implode("\r\n", [
        "BEGIN:VCALENDAR",
        "VERSION:2.0",
        "PRODID:-//Detachment 842//Volunteer Events//EN",
        "BEGIN:VEVENT",
        "UID:" . md5($event["name"] . $event["date"]) . "@det842",
        "DTSTAMP:" . $stamp->format("Ymd\THis"),
        $starts,
        $ends,
        "SUMMARY:"     . $clean($event["name"]),
        "DESCRIPTION:" . $clean($event["description"] ?? ""),
        "LOCATION:"    . $clean($event["location"] ?? ""),
        "END:VEVENT",
        "END:VCALENDAR",
    ]) . "\r\n";

    return "data:text/calendar;charset=utf-8;base64," . base64_encode($ics);
}

// ---- Small formatting helpers -----------------------------------------

function vol_e($text) {                       // safe text for HTML
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

function vol_format_date($dateStr) {          // "2026-11-18" -> "November 18, 2026"
    return (new DateTime($dateStr))->format("F j, Y");
}

function vol_format_time_range($start, $end) {   // "05:00","09:00" -> "5:00 AM – 9:00 AM"
    $text = DateTime::createFromFormat("H:i", $start)->format("g:i A");
    if ($end !== "" && $end !== null) {
        $text .= " – " . DateTime::createFromFormat("H:i", $end)->format("g:i A");
    }
    return $text;
}

function vol_format_number($n) {              // 5627.75 -> "5,627.75", 3500 -> "3,500"
    return rtrim(rtrim(number_format((float)$n, 2, ".", ","), "0"), ".");
}

function vol_percent($done, $goal) {          // 0 to 100, for the bars
    if ($goal <= 0) return 0;
    return min(100, max(0, round($done / $goal * 100)));
}


/*
=======================================================================
 4. LOAD THE DATA
=======================================================================
 Order: Apps Script (has the Sign Up links) -> plain sheet -> hours.
 Anything the server cannot load is handed to the browser backup.
*/

if (isset($_GET["vol_refresh"])) {
    $vol_cache_seconds = 0;                   // ?vol_refresh=1 skips the saved copy
}

$vol_events_url = vol_sheet_url($vol_sheet_id, $vol_events_tab, "csv");
$vol_goals_url  = vol_sheet_url($vol_sheet_id, $vol_goals_tab,  "csv");

$vol_rows         = null;    // rows of the events tab
$vol_events       = null;    // the events to show (null = server could not load them)
$vol_via_script   = false;   // true when the rows came from Apps Script
$vol_count_loaded = false;
$vol_hours_loaded = false;
$vol_script_error = "";
$vol_events_error = "";
$vol_goals_error  = "";

// Step 1: Apps Script feed (includes the real Tracker Link addresses)
if ($vol_script_url !== "") {
    $json = vol_fetch_url(
        $vol_script_url, $vol_cache_seconds, $vol_script_error,
        "Apps Script returned a Google web page instead of data. Redeploy it as a Web app with 'Who has access' set to Anyone, and use the URL ending in /exec"
    );
    if ($json !== false) {
        $vol_rows = vol_json_to_rows($json);
        if ($vol_rows === null) {
            $vol_script_error = "Apps Script URL did not return the expected data (use the Web app URL ending in /exec)";
        } else {
            $vol_via_script   = true;
            $vol_script_error = "";
        }
    }
}

// Step 2: the plain sheet (no Sign Up links) if Step 1 did not work or was skipped
if ($vol_rows === null) {
    $csv = vol_fetch_url($vol_events_url, $vol_cache_seconds, $vol_events_error);
    if ($csv !== false) {
        $vol_rows = vol_csv_to_rows($csv);
    }
}

// Step 3: events and the "events completed" count
if ($vol_rows !== null) {
    $count = vol_count_completed($vol_rows, $vol_count_exclude);
    if ($count !== null) {
        $vol_stats["events_completed"] = $count;
        $vol_count_loaded = true;
    }

    $vol_events = vol_parse_events($vol_rows, $vol_timezone, $vol_overrides, $vol_max_events, $vol_expire_days);
    if ($vol_events === null) {
        $vol_events_error = "Sheet was read but the Date/Name header row was not found (check the tab name)";
    }
}

// Step 4: service hours from the Goals tab
$csv = vol_fetch_url($vol_goals_url, $vol_cache_seconds, $vol_goals_error);
if ($csv !== false) {
    $hours = vol_parse_goal_hours(vol_csv_to_rows($csv));
    if ($hours !== null) {
        $vol_stats["hours_completed"] = $hours["done"];
        $vol_stats["hours_goal"]      = $hours["goal"];
        $vol_hours_loaded = true;
    } else {
        $vol_goals_error = "Goals tab was read but 'TOTAL SERVICE HOURS' was not found";
    }
}

// Step 5: what is left for the browser backup?
$vol_browser_needs_events = ($vol_events === null);
$vol_browser_needs_hours  = !$vol_hours_loaded;
$vol_browser_needed       = $vol_browser_needs_events || $vol_browser_needs_hours;

if ($vol_events === null) {
    $vol_events = [];
}

// ---- Text for the ?vol_debug=1 boxes ----
$vol_debug = [];
if (isset($_GET["vol_debug"]) && poc_has_level(POC_LEVEL_ADMIN)) {

    if ($vol_browser_needs_events) {
        $vol_debug[] = "Events:        NOT loaded by the server - " . ($vol_events_error !== "" ? $vol_events_error : "unknown reason") . " (the browser backup will try)";
    } else {
        $vol_debug[] = "Events:        loaded by the server (" . count($vol_events) . " shown)";
    }

    if ($vol_script_url === "") {
        $vol_debug[] = "Sign Up links: off (no Apps Script URL set in \$vol_script_url)";
    } elseif ($vol_via_script) {
        $vol_debug[] = "Sign Up links: on (Apps Script is working)";
    } else {
        $vol_debug[] = "Sign Up links: OFF - Apps Script problem: " . ($vol_script_error !== "" ? $vol_script_error : "unknown reason");
    }

    $vol_debug[] = "Events count:  " . ($vol_count_loaded
        ? $vol_stats["events_completed"] . " completed (counted from the sheet)"
        : "not loaded by the server");

    $vol_debug[] = "Service hours: " . ($vol_hours_loaded
        ? vol_format_number($vol_stats["hours_completed"]) . " / " . vol_format_number($vol_stats["hours_goal"]) . " (from the Goals tab)"
        : "not loaded by the server - " . ($vol_goals_error !== "" ? $vol_goals_error : "unknown reason"));

    $vol_debug[] = "Sheet address: " . $vol_events_url;
}

$vol_debug_style = "background:#F4F7FA;border:1px solid #D9E0EA;padding:12px;margin:0 0 24px;white-space:pre-wrap;";

?>

<link rel="stylesheet" href="assets/css/volunteer.css">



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
     (the cards are drawn here by PHP, or by the browser backup)
========================================================= -->

<section class="vol-opportunities">

    <div class="vol-container">

        <?php if ($vol_debug): ?>
            <pre style="<?php echo $vol_debug_style; ?>"><?php echo vol_e(implode("\n", $vol_debug)); ?></pre>
            <pre id="vol-js-status" style="<?php echo $vol_debug_style; ?>">Browser backup: <?php echo $vol_browser_needed ? "running..." : "not needed (the server loaded everything)"; ?>
</pre>
        <?php endif; ?>

        <p id="vol-empty" class="vol-card-description" style="text-align:center;<?php echo $vol_events ? "display:none;" : ""; ?>">
            <?php echo $vol_browser_needs_events ? "Loading events..." : "No upcoming events right now. Check back soon!"; ?>
        </p>

        <div class="vol-grid" id="vol-grid">

            <?php foreach ($vol_events as $event): ?>

                <?php
                $hasSpots = !empty($event["spots_total"]);
                $spotsPct = $hasSpots ? vol_percent($event["spots_filled"] ?? 0, $event["spots_total"]) : 0;
                $isFull   = $hasSpots && ($event["spots_filled"] ?? 0) >= $event["spots_total"];

                // Line under the title: time and place, or the organization if we have neither
                $meta = [];
                if (!empty($event["start_time"])) $meta[] = vol_e(vol_format_time_range($event["start_time"], $event["end_time"] ?? ""));
                if (!empty($event["location"]))   $meta[] = vol_e($event["location"]);
                if (!$meta && !empty($event["org"])) $meta[] = vol_e($event["org"]);
                ?>

                <article class="vol-card">

                    <div class="vol-card-header">

                        <span class="vol-card-date">
                            <?php echo $event["date"] !== "" ? vol_format_date($event["date"]) : "Date TBD"; ?>
                        </span>

                        <h3><?php echo vol_e($event["name"]); ?></h3>

                        <?php if ($meta): ?>
                            <p class="vol-card-meta"><?php echo implode("&nbsp;·&nbsp;", $meta); ?></p>
                        <?php endif; ?>

                    </div>

                    <?php if (!empty($event["description"])): ?>
                        <p class="vol-card-description"><?php echo vol_e($event["description"]); ?></p>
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

                        <?php /* Past events keep their card but lose both buttons. */ ?>

                        <?php if (!empty($event["signup_link"]) && empty($event["is_past"])): ?>
                            <a class="vol-signup-button <?php echo $isFull ? "is-full" : ""; ?>"
                               href="<?php echo vol_e($event["signup_link"]); ?>"
                               target="_blank" rel="noopener">
                                <?php echo $isFull ? "Waitlist" : "Sign Up"; ?>
                            </a>
                        <?php endif; ?>

                        <?php if ($event["date"] !== "" && empty($event["is_past"])): ?>
                            <details class="vol-calendar-dropdown">
                                <summary>+ Add to Calendar</summary>
                                <div class="vol-calendar-menu">
                                    <a href="<?php echo vol_e(vol_google_calendar_link($event, $vol_timezone)); ?>"
                                       target="_blank" rel="noopener">Google Calendar</a>
                                    <a href="<?php echo vol_ics_link($event, $vol_timezone); ?>"
                                       download="<?php echo preg_replace('/[^a-z0-9]+/i', '-', $event["name"]); ?>.ics">Apple / Outlook (.ics)</a>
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
     OUR IMPACT
     (ids are used by the browser backup to fill in the numbers)
========================================================= -->

<section class="vol-progress">

    <div class="vol-container">

        <div class="section-heading centered">

            <p class="section-label">
                <?php echo vol_e($vol_stats["semester_label"]); ?> SO FAR
            </p>

            <h2>
                Our <span>Impact</span>
            </h2>

        </div>

        <div class="vol-progress-grid">

            <div class="vol-progress-item">
                <div class="vol-progress-numbers">
                    <strong id="vol-events-done"><?php echo vol_format_number($vol_stats["events_completed"]); ?></strong>
                    <span>/ <span id="vol-events-goal"><?php echo vol_format_number($vol_stats["events_goal"]); ?></span> events</span>
                </div>
                <div class="vol-progress-bar">
                    <div id="vol-events-fill" class="vol-progress-fill"
                         style="width: <?php echo vol_percent($vol_stats["events_completed"], $vol_stats["events_goal"]); ?>%;"></div>
                </div>
            </div>

            <div class="vol-progress-item">
                <div class="vol-progress-numbers">
                    <strong id="vol-hours-done"><?php echo vol_format_number($vol_stats["hours_completed"]); ?></strong>
                    <span>/ <span id="vol-hours-goal"><?php echo vol_format_number($vol_stats["hours_goal"]); ?></span> hours</span>
                </div>
                <div class="vol-progress-bar">
                    <div id="vol-hours-fill" class="vol-progress-fill"
                         style="width: <?php echo vol_percent($vol_stats["hours_completed"], $vol_stats["hours_goal"]); ?>%;"></div>
                </div>
            </div>

        </div>

    </div>

</section>


<?php if ($vol_browser_needed): ?>
<!-- Browser backup: only included when the server could not load everything itself -->
<script>
window.VOL_CONFIG = <?php echo json_encode([
    "scriptUrl"    => $vol_script_url,
    "eventsUrl"    => vol_sheet_url($vol_sheet_id, $vol_events_tab, "json"),
    "goalsUrl"     => vol_sheet_url($vol_sheet_id, $vol_goals_tab,  "json"),
    "needEvents"   => $vol_browser_needs_events,
    "needHours"    => $vol_browser_needs_hours,
    "countExclude" => $vol_count_exclude,
    "expireDays"   => $vol_expire_days,
    "maxEvents"    => $vol_max_events,
    "timezone"     => $vol_timezone,
    "overrides"    => (object)$vol_overrides,
], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP); ?>;
</script>
<script src="assets/js/volunteer-fallback.js"></script>
<?php endif; ?>

<?php require('footer.php'); ?>