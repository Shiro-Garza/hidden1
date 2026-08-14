<?php require('poc_guard.php'); ?>
<?php require('header.php'); ?>

    <link rel="stylesheet" href="assets/css/poc_resources.css">

    <title>POC Resources | Detachment 842</title>

<?php

$pocResources = [
        [
                "title" => "Cadet Duty Descriptions",
                "link"  => "/assets/resources/F26 Cadet Duty Descriptions.pdf",
                "image" => "/assets/images/poc_resources/s26dutydesc.jpg",
        ],
        [
                "title" => "Fall 26 OPLAN",
                "link"  => "https://docs.google.com/document/d/1Rc9JD_drbFJhHtvKU9kGXIjh9Hj7NQ5k-eQI-_Kceuo/edit?tab=t.0",
                "image" => "/assets/images/poc_resources/s26oplan.jpg",
        ],
        [
                "title" => "Feedback Form",
                "link"  => "/assets/resources/Fall 26 Feedback Form.pdf",
                "image" => "/assets/images/poc_resources/s26feedback.JPG",
        ],
        [
                "title" => "USAF Form 724",
                "link"  => "https://static.e-publishing.af.mil/production/1/af_a1/form/af724/af724.pdf",
                "image" => "/assets/images/materials/career-day.JPG",
        ],
];

?>

    <!-- ================= INTRODUCTION ================= -->
    <section class="poc-resources-introduction">
        <div class="container">
            <div class="section-heading centered">
                <p class="section-label">DETACHMENT 842</p>
                <h2>POC <span>Resources</span></h2>
                <p>Duty descriptions, the current OPLAN, feedback forms, and other reference documents for POC staff.</p>
            </div>
        </div>
    </section>

    <!-- ================= RESOURCES ================= -->
    <section class="poc-resources-section">
        <div class="container">
            <div class="resource-grid">
                <?php foreach ($pocResources as $item): ?>
                    <a class="resource-card" href="<?php echo htmlspecialchars($item['link']); ?>" target="_blank" rel="noopener noreferrer">
                        <div class="resource-thumb">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                        </div>
                        <div class="resource-info">
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        </div>
                        <span class="resource-arrow">→</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

<?php require('footer.php'); ?>