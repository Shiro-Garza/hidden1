<?php require('header.php'); ?>

<link rel="stylesheet" href="assets/css/about.css">

<title>About | Detachment 842</title>

<?php

$cadre = [
    [
        "name"  => "Mr. Agustin Llano",
        "image" => "assets/images/cadre/llano.JPG",
    ],
    [
        "name"  => "Col Kevin Parsons",
        "image" => "assets/images/cadre/parsons.JPG",
    ],
    [
        "name"  => "Lt Col Bobby Malesra",
        "image" => "assets/images/cadre/malesra.png",
    ],
    [
        "name"  => "Maj Jose Machuca",
        "image" => "assets/images/cadre/machuca.JPG",
    ],
    [
        "name"  => "Capt Steffon Jackson",
        "image" => "assets/images/cadre/jackson.JPG",
    ],
    [
        "name"  => "Capt Chase Fredrickson",
        "image" => "assets/images/cadre/fredrickson.JPG",
    ],
    [
        "name"  => "SSgt Paige Archer",
        "image" => "assets/images/cadre/archer.JPG",
    ],
    [
        "name"  => "SSgt Ebony Brown",
        "image" => "assets/images/cadre/brown.JPG",
    ],
    [
        "name"  => "SSgt Rashadd Taylor",
        "image" => "assets/images/cadre/taylor.JPG",
    ],
    [
        "name"  => "SSgt Bryanna Chandler-Rodgers",
        "image" => "assets/images/cadre/defalut.jpg",
    ],
];

?>


<!-- =========================================================
     MISSION STATEMENT
========================================================= -->

<section class="about-mission">

    <div class="about-container">

        <div class="section-heading centered">

            <p class="section-label">
                DETACHMENT 842
            </p>

            <h2>
                Our <span>Mission</span>
            </h2>

        </div>

        <p class="mission-statement">
            We forge warrior leaders dedicated to service with excellence,
            integrity, courage and commitment.
        </p>

    </div>

</section>


<!-- =========================================================
     CADRE
========================================================= -->

<section class="about-cadre">

    <div class="about-container">

        <div class="section-heading centered">

            <p class="section-label">
                LEADERSHIP
            </p>

            <h2>
                Meet Our <span>Cadre</span>
            </h2>

        </div>

        <div class="cadre-grid">

            <?php foreach ($cadre as $member): ?>

                <div class="cadre-card">

                    <img
                        src="<?php echo htmlspecialchars($member['image']); ?>"
                        alt="<?php echo htmlspecialchars($member['name']); ?>"
                    >

                    <div class="cadre-overlay">
                        <p>
                            <?php echo htmlspecialchars($member['name']); ?>
                        </p>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php require('footer.php'); ?>