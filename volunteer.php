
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
<?php require('header.php'); ?>
<link rel="stylesheet" href="assets/css/volunteer.css">

<!-- =========================================================
     WHY VOLUNTEER

<section class="volunteer-why">

    <div class="volunteer-container">

        <div class="volunteer-why-grid">

            <!-- TEXT -->

            <div class="volunteer-why-content">

                <p class="section-label">
                    DET 842's
                </p>

                <h2>
                    Volunteer
                    <span>Highlights!</span>
                </h2>

                <p>
                    Volunteering gives cadets the opportunity
                    to serve their community while developing
                    leadership skills.
                </p>

            </div>


            <!-- SLIDESHOW -->

            <div class="volunteer-slideshow">

                <div class="volunteer-slide active">

                    <img
                        src="assets/images/volunteer-ops/cf5k.jpg"
                        alt="Cadets participating in a volunteer event"
                    >

                    <div class="volunteer-slide-caption">

                        <h3>
                            Roarin' for Rory!
                        </h3>

                        <p>
                            Cystic Fibrosis 5k Fundraiser
                        </p>

                    </div>

                </div>


                <div class="volunteer-slide">

                    <img
                        src="assets/images/volunteer/volunteer-2.jpg"
                        alt="Cadets volunteering"
                    >

                    <div class="volunteer-slide-caption">

                        <h3>
                            Serving Together
                        </h3>

                        <p>
                            Working together to make a positive
                            impact in our community.
                        </p>

                    </div>

                </div>


                <div class="volunteer-slide">

                    <img
                        src="assets/images/volunteer/volunteer-3.jpg"
                        alt="Cadets participating in community service"
                    >

                    <div class="volunteer-slide-caption">

                        <h3>
                            Making an Impact
                        </h3>

                        <p>
                            Putting leadership into action
                            through service.
                        </p>

                    </div>

                </div>


                <!-- CONTROLS -->

                <button
                    class="volunteer-prev"
                    type="button"
                    aria-label="Previous volunteer photo"
                >
                    ‹
                </button>

                <button
                    class="volunteer-next"
                    type="button"
                    aria-label="Next volunteer photo"
                >
                    ›
                </button>


                <!-- DOTS -->

                <div class="volunteer-dots">

                    <button
                        class="volunteer-dot active"
                        type="button"
                        aria-label="Show slide 1"
                    ></button>

                    <button
                        class="volunteer-dot"
                        type="button"
                        aria-label="Show slide 2"
                    ></button>

                    <button
                        class="volunteer-dot"
                        type="button"
                        aria-label="Show slide 3"
                    ></button>

                </div>

            </div>

        </div>

    </div>

    <header>
  <!-- <h1>SIGN UP HERE:</h1> -->
  <p>Edit the spreadsheet below to sign-up!</p>
</header>

<div class="sheet-container">
  <iframe
    src="https://docs.google.com/spreadsheets/d/1MOwgvCG38AVDxBiVEDZSW8x4ewVhcetGGV1u1bJ6oeA/edit?gid=0#gid=0">
  </iframe>
</div>

<div class="button-container">
  <a class="edit-button"
     href="https://docs.google.com/spreadsheets/d/1MOwgvCG38AVDxBiVEDZSW8x4ewVhcetGGV1u1bJ6oeA/edit?gid=0#gid=0"
     target="_blank">
     EDIT IN GOOGLE SHEETS
  </a>
</div>

</section>

<?php require('footer.php'); ?>
