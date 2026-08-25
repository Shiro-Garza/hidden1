<?php
require('header.php');

/*
|--------------------------------------------------------------------------
| HOW TO UPDATE THIS PAGE (read me first)
|--------------------------------------------------------------------------
| 1. To add/remove a volunteer opportunity, edit the $volunteers array below.
|    Just copy one of the existing entries, change the values, done.
|
| 2. To update the progress bar at the bottom, edit $volunteerStats.
|    These numbers are typed in by hand — they are NOT auto-calculated
|    from the events below. Update them weekly as hours/events get logged.
|
| 3. "signup_link" should be a Google Form link (or mailto: link) where
|    people sign up. If you don't have one yet, just use "#" and it will
|    show a disabled-looking button — swap it in later.
|
| 4. Dates must be in "YYYY-MM-DD" format and times in 24-hour "HH:MM"
|    format (e.g. "09:00" for 9 AM, "13:30" for 1:30 PM). This is what
|    makes the "Add to Calendar" buttons work correctly.
*/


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
| CURRENT VOLUNTEER OPPORTUNITIES
|--------------------------------------------------------------------------
*/

$volunteers = [

    [
        "name"        => "Kinetic Kids",
        "date"        => "2026-09-01",
        "start_time"  => "16:30",
        "end_time"    => "17:00",
        "location"    => "5084 De Zavala",
        "description" => "Help get children with special needs off the sidelines and into the game! Volunteers make it possible
        for Kinetic Kids to experience sports and fine arts in a fun and safe enviroment",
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
        "description" => "Join us Saturday, 12 September to support the Travis Manion Foundation 9/11 Memorial Run to honor the
         lives of the heroes lost twenty-five years ago. By taking action behind the scenes, we help our community move forward 
         together in unity, strength, and remembrance!",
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
        "description" => "Cadets will support AFSA by running the Ratama concessions.",
        "spots_filled" => 10,
        "spots_total"  => 10,
        "signup_link"  => "https://docs.google.com/spreadsheets/d/1GT_VJHzys_Q_ZmS_5krCWCP46v9ltFUp/edit?usp=sharing&ouid=108704818897985084906&rtpof=true&sd=true"
    ]

];

// ---- Timezone used for calendar links / ICS files ----
$vol_timezone = "America/Chicago";


/*
|--------------------------------------------------------------------------
| HELPERS — no need to touch these
|--------------------------------------------------------------------------
*/

function vol_build_google_link($event, $tz) {

    $start = new DateTime($event["date"] . " " . $event["start_time"], new DateTimeZone($tz));
    $end   = new DateTime($event["date"] . " " . $event["end_time"], new DateTimeZone($tz));

    $params = [
        "action"  => "TEMPLATE",
        "text"    => $event["name"],
        "dates"   => $start->format("Ymd\THis") . "/" . $end->format("Ymd\THis"),
        "details" => $event["description"],
        "location"=> $event["location"],
        "ctz"     => $tz
    ];

    return "https://www.google.com/calendar/render?" . http_build_query($params);
}

function vol_build_ics_href($event, $tz) {

    $start = new DateTime($event["date"] . " " . $event["start_time"], new DateTimeZone($tz));
    $end   = new DateTime($event["date"] . " " . $event["end_time"], new DateTimeZone($tz));
    $stamp = new DateTime("now", new DateTimeZone($tz));

    $escape = function ($text) {
        $text = str_replace(["\\", ",", ";"], ["\\\\", "\\,", "\\;"], $text);
        return preg_replace('/\s+/', ' ', trim($text));
    };

    $ics  = "BEGIN:VCALENDAR\r\n";
    $ics .= "VERSION:2.0\r\n";
    $ics .= "PRODID:-//Detachment 842//Volunteer Events//EN\r\n";
    $ics .= "BEGIN:VEVENT\r\n";
    $ics .= "UID:" . md5($event["name"] . $event["date"]) . "@det842\r\n";
    $ics .= "DTSTAMP:" . $stamp->format("Ymd\THis") . "\r\n";
    $ics .= "DTSTART:" . $start->format("Ymd\THis") . "\r\n";
    $ics .= "DTEND:" . $end->format("Ymd\THis") . "\r\n";
    $ics .= "SUMMARY:" . $escape($event["name"]) . "\r\n";
    $ics .= "DESCRIPTION:" . $escape($event["description"]) . "\r\n";
    $ics .= "LOCATION:" . $escape($event["location"]) . "\r\n";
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
    $e = DateTime::createFromFormat("H:i", $endStr);
    return $s->format("g:i A") . " – " . $e->format("g:i A");
}

function vol_percent($completed, $goal) {
    if ($goal <= 0) return 0;
    $pct = ($completed / $goal) * 100;
    return min(100, max(0, round($pct)));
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

        <div class="vol-grid">

            <?php foreach ($volunteers as $index => $event): ?>

                <?php
                $spotsPct = vol_percent($event["spots_filled"], $event["spots_total"]);
                $isFull   = $event["spots_filled"] >= $event["spots_total"];
                ?>

                <article class="vol-card">

                    <div class="vol-card-header">

                        <span class="vol-card-date">
                            <?php echo vol_format_date($event["date"]); ?>
                        </span>

                        <h3>
                            <?php echo htmlspecialchars($event["name"]); ?>
                        </h3>

                        <p class="vol-card-meta">
                            <?php echo vol_format_time_range($event["start_time"], $event["end_time"]); ?>
                            &nbsp;·&nbsp;
                            <?php echo htmlspecialchars($event["location"]); ?>
                        </p>

                    </div>


                    <p class="vol-card-description">
                        <?php echo htmlspecialchars($event["description"]); ?>
                    </p>


                    <div class="vol-spots">

                        <div class="vol-spots-bar">
                            <div class="vol-spots-fill" style="width: <?php echo $spotsPct; ?>%;"></div>
                        </div>

                        <span class="vol-spots-label">
                            <?php echo $event["spots_filled"]; ?> / <?php echo $event["spots_total"]; ?> spots filled
                        </span>

                    </div>


                    <div class="vol-card-footer">

                        <a
                            class="vol-signup-button <?php echo $isFull ? 'is-full' : ''; ?>"
                            href="<?php echo htmlspecialchars($event["signup_link"]); ?>"
                            target="_blank"
                            rel="noopener"
                        >
                            <?php echo $isFull ? "Waitlist" : "Sign Up"; ?>
                        </a>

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
                    <strong><?php echo $volunteerStats["events_completed"]; ?></strong>
                    <span>/ <?php echo $volunteerStats["events_goal"]; ?> events</span>
                </div>

                <div class="vol-progress-bar">
                    <div
                        class="vol-progress-fill"
                        style="width: <?php echo vol_percent($volunteerStats["events_completed"], $volunteerStats["events_goal"]); ?>%;"
                    ></div>
                </div>

            </div>


            <div class="vol-progress-item">

                <div class="vol-progress-numbers">
                    <strong><?php echo $volunteerStats["hours_completed"]; ?></strong>
                    <span>/ <?php echo $volunteerStats["hours_goal"]; ?> hours</span>
                </div>

                <div class="vol-progress-bar">
                    <div
                        class="vol-progress-fill"
                        style="width: <?php echo vol_percent($volunteerStats["hours_completed"], $volunteerStats["hours_goal"]); ?>%;"
                    ></div>
                </div>

            </div>

        </div>

    </div>

</section>

</body>
</html>

<?php require('footer.php'); ?>