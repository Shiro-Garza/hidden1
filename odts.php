<?php
$poc_required_level = 1;   // optional, 1 is the default
require_once __DIR__ . '/poc_guard.php';
?>
<?php
$page_title = 'Officer Development Training | Detachment 842';
  require('header.php');

/*
|--------------------------------------------------------------------------
| MANUAL ODT STATISTICS
|--------------------------------------------------------------------------
| Change these numbers manually whenever you want.
| They are NOT connected to the number of ODT cards or cadets listed below.
*/

$odtStats = [
    "odts" => "10 +",
    "cadets" => "30 +"
];


$odts = [
    [
        "name" => "Azimuth",
        "term" => "SUMMER 2026",
        "image" => "assets/images/odts/azimuth.jpg",
        "description" => "Summer immersive program for selected Space Force cadets. Combines academic instruction,
        military and industry visits, neutral-buoyancy and zero-gravity training, 
        and rocket design and launch activities.",
        "cadets" => [
            "Summer 2026" => [
                "C/Osborne Mahiques",
                "C/Solis",
                "C/Talamantez",
                "C/Martinez, R.",
                "C/Rivera, Y.",
                "C/Valadez"
            ]
        ],
        "photos_link" => "#"
    ],

    [
        "name" => "Clarkson Aerospace Internship",
        "term" => "Summer 2026",
        "image" => "assets/images/odts/clarkson.jpg",
        "description" => "Provides cadets with professional experience in the aerospace industry, allowing them to 
        apply technical and academic skills in a real-world environment.",
        "cadets" => [
            "Summer 2026" => [
                "C/Loftus",
                "C/Campos",
                "C/Berrones",
                "C/Hoover"
            ],

            "Summer 2025" => [
                "C/Superales"
            ]
        ]
    ],

     [
        "name" => "USAFA BMT",
        "term" => "Summer 2026",
        "image" => "assets/images/odts/usafabmt.jpg",
        "description" => "Allows cadets to serve in or observe Basic Military Training for the U.S. Air Force Academy Preparatory School. 
        Cadets can develop leadership and training-management skills while helping prepare incoming cadet candidates for life in a military 
        environment.",
        "cadets" => [
            "Summer 2026" => [
                "C/Roskamp",
                "C/Nguyen"
            ]
        ]
    ],

    [
        "name" => "Freefall",
        "term" => "Summer 2026",
        "image" => "assets/images/odts/freefall.jpg",
        "description" => "The Air Force Academy Freefall program is a 12-day parachute training program at the U.S. Air Force Academy. 
        Cadets complete physical conditioning, ground training, and five freefall jumps from approximately 4,500 feet; successful 
        completion earns the Basic Parachutist Badge.",
        "cadets" => [
            "Summer 2026" => [
                "C/Gussman"
            ],

            "Summer 2025" => [
                "C/Molloy",
                "C/Davis, A."
            ],

            "Summer 2024" => [
                "C/Glasser",
                "C/Davis, W."
            ]
        ]
    ]
];
?>

<link rel="stylesheet" href="assets/css/odts.css">



<!-- =========================================================
     WHAT IS ODT?
========================================================= -->

<section class="odt-introduction">

    <div class="odt-container">

        <div class="odt-intro-grid">

            <!-- LEFT -->

            <div class="section-heading">

                <p class="section-label">
                    OFFICER DEVELOPMENT TRAINING
                </p>

                <h2>
                    What is <span>ODT?</span>
                </h2>

            </div>


            <!-- RIGHT -->

            <div class="odt-intro-text">

                <p>
                    Officer Development Training provides cadets
                    with opportunities to apply leadership principles
                    beyond the classroom through hands-on training,
                    teamwork, and real-world experiences.
                </p>

                <p>
                    These experiences challenge cadets to step outside
                    their comfort zones, develop practical leadership
                    skills, and grow alongside their fellow cadets.
                </p>


                <!-- INLINE STATISTICS -->

                <div class="odt-inline-stats">

                    <div class="inline-stat">

                        <strong>
                            <?php echo $odtStats["odts"]; ?>
                        </strong>

                        <span>
                            ODTs
                        </span>

                    </div>


                    <div class="inline-stat">

                        <strong>
                            <?php echo $odtStats["cadets"]; ?>
                        </strong>

                        <span>
                            Cadets
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     ODT Cards
========================================================= -->

<section class="odt-experiences">

    <div class="odt-container">


        <!-- SECTION HEADING -->

        <!-- <div class="section-heading centered">

            <p class="section-label">
                TRAINING EXPERIENCES
            </p>

            <h2>
                Explore <span>More!</span>
            </h2>

        </div> -->



        <!-- ODT EXPERIENCES -->

        <div class="odt-list">


            <?php foreach ($odts as $index => $odt): ?>


                <?php

                $cadetCount = 0;

                foreach ($odt["cadets"] as $classCadets) {
                    $cadetCount += count($classCadets);
                }

                ?>


                <article class="odt-experience-card">


                    <!-- =================================================
                         LARGE IMAGE
                    ================================================== -->

                    <div class="odt-experience-image">

                        <img
                            src="<?php echo htmlspecialchars($odt["image"]); ?>"
                            alt="<?php echo htmlspecialchars($odt["name"]); ?>"
                        >

                    </div>



                    <!-- =================================================
                         CONTENT
                    ================================================== -->

                    <div class="odt-experience-content">


                        <div class="odt-experience-heading">

                            <div>

                                <p class="odt-card-label">
                                    OFFICER DEVELOPMENT TRAINING
                                </p>

                                <h3>
                                    <?php echo htmlspecialchars($odt["name"]); ?>
                                </h3>

                            </div>


                            <span class="odt-term">

                                <?php echo htmlspecialchars($odt["term"]); ?>

                            </span>

                        </div>



                        <!-- DESCRIPTION -->

                        <p class="odt-description">

                            <?php echo htmlspecialchars($odt["description"]); ?>

                        </p>



                        <!-- BOTTOM INFORMATION -->

                        <div class="odt-experience-footer">


                            <div class="cadet-count">

                                <strong>
                                    <?php echo $cadetCount; ?>
                                </strong>

                                <span>
                                    Cadets Participated
                                </span>

                            </div>



                            <div class="odt-actions">


                                <!-- VIEW CADETS -->

                                <button
                                    class="view-cadets-button"
                                    type="button"
                                    onclick="toggleCadets(<?php echo $index; ?>)"
                                    aria-expanded="false"
                                    aria-controls="cadets-<?php echo $index; ?>"
                                >

                                    <span>
                                        View Cadets
                                    </span>

                                    <span class="button-icon">
                                        +
                                    </span>

                                </button>

                        <!-- =================================================
                             CADET LIST
                        ================================================== -->

                        <div
                            class="cadet-list"
                            id="cadets-<?php echo $index; ?>"
                        >


                            <div class="cadet-list-header">

                                <span>
                                    Participating Cadets
                                </span>

                            </div>



                            <?php foreach ($odt["cadets"] as $class => $cadets): ?>

                                <div class="cadet-group">

                                    <h4>
                                        <?php echo htmlspecialchars($class); ?>
                                    </h4>


                                    <div class="cadet-names">

                                        <?php foreach ($cadets as $cadet): ?>

                                            <p>
                                                <?php echo htmlspecialchars($cadet); ?>
                                            </p>

                                        <?php endforeach; ?>

                                    </div>

                                </div>

                            <?php endforeach; ?>


                        </div>


                    </div>

                </article>


            <?php endforeach; ?>


        </div>

    </div>

</section>



<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

function toggleCadets(index) {

    const list = document.getElementById("cadets-" + index);

    const button = document.querySelector(
        '[aria-controls="cadets-' + index + '"]'
    );

    const isOpen = list.classList.contains("show");


    if (isOpen) {

        list.classList.remove("show");

        button.setAttribute("aria-expanded", "false");

        button.querySelector(".button-icon").textContent = "+";

    } else {

        list.classList.add("show");

        button.setAttribute("aria-expanded", "true");

        button.querySelector(".button-icon").textContent = "−";

    }

}

document.querySelectorAll(".training-card").forEach(card => {

    card.addEventListener("click", () => {

        card.classList.toggle("flipped");

    });

});

</script>


</body>
</html>

<?php require('footer.php'); ?>