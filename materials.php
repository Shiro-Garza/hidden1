<?php
$poc_required_level = 1;   // optional, 1 is the default
require_once __DIR__ . '/poc_guard.php';
?>
<?php require('header.php'); ?>

    <link rel="stylesheet" href="assets/css/materials.css">

    <title>Materials &amp; Resources | Detachment 842</title>

<?php

$materialCategories = [

        "Manuals" => [
                [
                        "title"       => "Tongue and Quill",
                        "description" => "AFH 33-337 writing and correspondence guide.",
                        "link"        => "https://static.e-publishing.af.mil/production/1/saf_aa/publication/afh33-337/afh33-337.pdf",
                        "image"       => "assets/images/materials/nsop-cadets.JPG",
                ],
                [
                        "title"       => "BMT Manual",
                        "description" => "Reference manual for Basic Military Training.",
                        "link"        => "https://drive.google.com/file/d/100AjqdQjNLNnUnklSw7198M9qPBhUpPT/view?usp=sharing",
                        "image"       => "assets/images/materials/mti.jpg",
                ],
                [
                        "title"       => "DAFI 36-2903",
                        "description" => "Dress and personal appearance standards.",
                        "link"        => "https://static.e-publishing.af.mil/production/1/af_a1/publication/dafi36-2903/dafi36-2903.pdf",
                        "image"       => "assets/images/materials/mti-inspection.JPG",
                ],
                [
                        "title"       => "DAFPAM 34-1203",
                        "description" => "Drill and ceremonies procedures.",
                        "link"        => "https://static.e-publishing.af.mil/production/1/af_a1/publication/dafpam34-1203/dafpam34-1203.pdf",
                        "image"       => "assets/images/materials/dafpam.JPG",
                ],
        ],

        "Cadet Resources" => [
                [
                        "title"       => "Cadet Handbook",
                        "description" => "Policies and expectations for all cadets.",
                        "link"        => "assets/resources/F26handbook.pdf",
                        "image"       => "assets/images/materials/nsop-f25.JPG",
                ],
                [
                        "title"       => "Organization Chart",
                        "description" => "Current cadet wing organizational structure.",
                        "link"        => "assets/resources/F26 Cadet Organizational Chart.png",
                        "image"       => "assets/images/materials/change-of-command.JPG",
                ],
                [
                        "title"       => "FSQ",
                        "description" => "AF Form 4446A field survey questionnaire.",
                        "link"        => "https://static.e-publishing.af.mil/production/1/af_a1/form/af4446a/af4446a.pdf",
                        "image"       => "assets/images/materials/log-pt.JPG",
                ],
                [
                        "title"       => "Warrior Knowledge",
                        "description" => "Study material for warrior knowledge boards.",
                        "link"        => "https://docs.google.com/presentation/d/1q8JqKH_S3DquAiKdHp2AUGq6_s1AVJRX_OEEXQfeVSg/edit?usp=sharing",
                        "image"       => "assets/images/materials/warrior-knowledge.JPG",
                ],
                [
                        "title"       => "PT Scorecard",
                        "description" => "AF Form 4446 physical training scorecard.",
                        "link"        => "https://static.e-publishing.af.mil/production/1/af_a1/form/af4446/af4446_locked.pdf",
                        "image"       => "assets/images/materials/glasser-hero.JPG",
                ],
                [
                        "title"       => "AFROTC Form 2",
                        "description" => "Cadet activities and information form.",
                        "link"        => "assets/resources/form2.pdf",
                        "image"       => "assets/images/materials/honor-guard.JPG",
                ],
                [
                        "title"       => "ORI Procedures",
                        "description" => "Open Ranks Inspection procedures and standards.",
                        "link"        => "assets/resources/ORI.pdf",
                        "image"       => "assets/images/materials/mti-1.JPG",
                ],
        ],

        "Templates" => [
                [
                        "title"       => "Memorandums",
                        "description" => "Standard formal memorandum template.",
                        "link"        => "https://docs.google.com/document/d/1Jhlqjud2BrKhGCEbPxmEwlnqe2itHFZk/edit?usp=sharing&ouid=109263377781552805610&rtpof=true&sd=true",
                        "image"       => "assets/images/materials/cstaff-takeover.JPG",
                ],
                [
                        "title"       => "Slides",
                        "description" => "Standard briefing slide deck template.",
                        "link"        => "https://docs.google.com/presentation/d/1nqc0TabF6_baWVnYobqyd2tNra4q7RvR/edit?usp=sharing&ouid=109263377781552805610&rtpof=true&sd=true",
                        "image"       => "assets/images/materials/auditorium.JPG",
                ],
                [
                        "title"       => "Flight Rankings",
                        "description" => "Template for tracking flight rankings.",
                        "link"        => "https://docs.google.com/document/d/1dv_wETftru9E-O4RH7Cc6K50he0J0rQ9/edit?usp=sharing&ouid=101999497999038349968&rtpof=true&sd=true",
                        "image"       => "assets/images/materials/zoe-pose.JPG",
                ],
        ],

        "Other" => [
                [
                        "title"       => "Past PA Albums",
                        "description" => "Archive of past Public Affairs photo albums.",
                        "link"        => "https://docs.google.com/document/d/1gCW1pfp_ax7Q7-QH17Vdci_Kql_HHfL9UNANJTPw1HU/edit?usp=sharing",
                        "image"       => "assets/images/materials/pastpaalbums.jpg",
                ],
                [
                        "title"       => "WINGS",
                        "description" => "Holm Center WINGS cadet management system.",
                        "link"        => "https://wings.holmcenter.com/",
                        "image"       => "assets/images/materials/bmtmanual.JPG",
                ],
        ],

];

$totalResources = 0;

foreach ($materialCategories as $items) {
    $totalResources += count($items);
}

$categoryIndex = 0;

?>


    <!-- =========================================================
         INTRODUCTION
    ========================================================= -->

    <section class="materials-introduction">

        <div class="container">

            <div class="section-heading centered">

                <p class="section-label">
                    DETACHMENT 842
                </p>

                <h2>
                    Materials &amp; <span>Resources</span>
                </h2>

                <p>
                    Manuals, forms, templates, and other resources
                    cadets and cadre reference throughout the year,
                    all in one place.
                </p>

            </div>

        </div>

    </section>


    <!-- =========================================================
         MATERIAL CATEGORIES
    ========================================================= -->

<?php foreach ($materialCategories as $categoryName => $items): ?>

    <section class="materials-category <?php echo ($categoryIndex % 2 === 1) ? 'alt-bg' : ''; ?>">

        <div class="container">

            <div class="section-heading">

                <p class="section-label">
                    <?php echo htmlspecialchars(strtoupper($categoryName)); ?>
                </p>

                <h2>
                    <?php echo htmlspecialchars($categoryName); ?>
                </h2>

            </div>

            <div class="resource-grid">

                <?php foreach ($items as $item): ?>

                    <a
                            class="resource-card"
                            href="<?php echo htmlspecialchars($item['link']); ?>"
                            target="_blank"
                            rel="noopener noreferrer"
                    >

                        <div class="resource-thumb">
                            <img
                                    src="<?php echo htmlspecialchars($item['image']); ?>"
                                    alt="<?php echo htmlspecialchars($item['title']); ?>"
                            >
                        </div>

                        <div class="resource-info">
                            <h3>
                                <?php echo htmlspecialchars($item['title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($item['description']); ?>
                            </p>
                        </div>

                        <span class="resource-arrow">
                            →
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <?php $categoryIndex++; ?>

<?php endforeach; ?>


<?php require('footer.php'); ?>