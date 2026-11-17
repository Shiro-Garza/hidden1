<?php
$poc_required_level = 2;   // optional, 1 is the default
require_once __DIR__ . '/poc_guard.php';
?>
<?php require('header.php'); ?>

    <link rel="stylesheet" href="assets/css/pocjob.css">

    <title>POC Job Board | Detachment 842</title>

<?php

$semesters = [

        "spring2025" => [
                "label"  => "Spring 2025",
                "active" => true,
                "sections" => [
                        [
                                "title"     => "Command Staff",
                                "driveLink" => "https://drive.google.com/drive/folders/1ggNAwImgySa-fGc-nCj7OwETPNaioNp4?usp=sharing",
                                "positions" => [
                                        "Wing Commander",
                                        "Deputy Wing Commander",
                                        "Inspector General",
                                        "Chief Innovation Officer",
                                        "Operations Group Commander",
                                        "Chief of Staff",
                                ],
                        ],
                        [
                                "title"     => "A1/2: Personnel &amp; Protection",
                                "driveLink" => "https://drive.google.com/drive/folders/1QVNRV2OtbvG_rF0IwZigtLopDo8qMQml?usp=sharing",
                                "positions" => [
                                        "A-Staff Commander",
                                        "Commander's Action Group Officers",
                                        "Force Protection Officers",
                                ],
                        ],
                        [
                                "title"     => "A3: Operations",
                                "driveLink" => "https://drive.google.com/drive/folders/1AtV5Ma-Cdm_fNblaekvFee0LV9IWvAAP?usp=sharing",
                                "positions" => [
                                        "BC Squadron Commander",
                                        "BCL Squadron Commander",
                                        "BCL Leadership Laboratory Officers",
                                        "BC Flight Commanders",
                                        "BCL Flight Commanders",
                                ],
                        ],
                        [
                                "title"     => "A4: Logistics &amp; Assets",
                                "driveLink" => "https://drive.google.com/drive/folders/17N0-FH2_8pBo4K0UWikc-pJKMD4ZZQxS?usp=sharing",
                                "positions" => [
                                        "A-Staff Commander",
                                        "Logistics and Assets Officers",
                                ],
                        ],
                        [
                                "title"     => "A5: Plans &amp; Requirements",
                                "driveLink" => "https://drive.google.com/drive/folders/1EG5a6rkSdQOqLjSpRBA7tWH9P_BWpsBY?usp=sharing",
                                "positions" => [
                                        "A-Staff Commander",
                                        "Leadership Laboratory Execution Commander",
                                        "Leadership Laboratory Execution Officers",
                                        "Physical Training Execution Commander",
                                        "Physical Training Execution Officers",
                                ],
                        ],
                        [
                                "title"     => "A6/7: Communications &amp; Outreach",
                                "driveLink" => "https://drive.google.com/drive/folders/1sfsePiFeoO4xjx5plaGJ9GYB2MrA3zVf?usp=sharing",
                                "positions" => [
                                        "A-Staff Commander",
                                        "Public Affairs Commander",
                                        "Public Affairs Officers",
                                        "Knowledge Operations Manager",
                                        "Community Support Officers",
                                        "Project Warrior Officers",
                                ],
                        ],
                        [
                                "title"     => "A8/9: Assessments &amp; Programs",
                                "driveLink" => "https://drive.google.com/drive/folders/13vt-Jv2P_S6TED3KrZpCmPcvCUqbI5l5?usp=sharing",
                                "positions" => [
                                        "A-Staff Commander",
                                        "Standards and Evaluations Commander",
                                        "Standards and Evaluation Officers",
                                ],
                        ],
                ],
        ],

        "fall2025" => [
                "label"    => "Fall 2025",
                "active"   => false,
                "sections" => [],
        ],

];

?>

    <!-- ================= INTRODUCTION ================= -->
    <section class="pocjob-introduction">
        <div class="container">
            <div class="section-heading centered">
                <p class="section-label">DETACHMENT 842</p>
                <h2>POC <span>Job Board</span></h2>
                <p>
                    Command staff and A-Staff position rosters by semester,
                    with the corresponding Google Drive folder for each section.
                </p>
            </div>
        </div>
    </section>

    <!-- ================= SEMESTER TABS ================= -->
    <section class="pocjob-section">
        <div class="container">
            <div class="semester-tabs">

                <!-- Tab Buttons -->
                <div class="tab-buttons">
                    <?php foreach ($semesters as $key => $semester): ?>
                        <button
                                class="tab-btn <?php echo $semester['active'] ? 'active' : ''; ?>"
                                data-tab="<?php echo htmlspecialchars($key); ?>"
                        >
                            <?php echo htmlspecialchars($semester['label']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($semesters as $key => $semester): ?>
                    <div
                            id="<?php echo htmlspecialchars($key); ?>"
                            class="tab-content <?php echo $semester['active'] ? 'active' : ''; ?>"
                    >
                        <?php if (empty($semester['sections'])): ?>
                            <p class="empty-note">No positions have been posted for this semester yet.</p>
                        <?php else: ?>
                            <?php foreach ($semester['sections'] as $i => $section): ?>
                                <?php $checkboxId = htmlspecialchars($key) . '-' . $i; ?>

                                <div class="dropdown">
                                    <input type="checkbox" id="<?php echo $checkboxId; ?>" class="sr-only">

                                    <label for="<?php echo $checkboxId; ?>" class="trigger">
                                        <?php echo $section['title']; ?>
                                        <span class="trigger-arrow">▼</span>
                                    </label>

                                    <div class="nested-section">
                                        <a
                                                class="drive-link"
                                                href="<?php echo htmlspecialchars($section['driveLink']); ?>"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                        >
                                            Google Drive Folder Link →
                                        </a>

                                        <ul class="list">
                                            <?php foreach ($section['positions'] as $position): ?>
                                                <li><?php echo htmlspecialchars($position); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll(".tab-btn").forEach(btn => {
            btn.addEventListener("click", () => {
                document.querySelectorAll(".tab-btn").forEach(b => b.classList.remove("active"));
                document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));

                btn.classList.add("active");
                document.getElementById(btn.dataset.tab).classList.add("active");
            });
        });
    </script>

<?php require('footer.php'); ?>