<?php
require('header.php');

$odts = [
    [
        "name" => "ODT NAME",
        "term" => "FALL 2026",
        "image" => "assets/images/odts/odt-placeholder.jpg",
        "description" => "Add a short description of this Officer Development Training experience. Describe what cadets participated in, what they learned, and how the experience contributed to their development.",
        "cadets" => [
            "Fall 2026" => [
                "Cadet Name",
                "Cadet Name",
                "Cadet Name"
            ]
        ],
        "photos_link" => "#"
    ],

    [
        "name" => "ANOTHER ODT",
        "term" => "SPRING 2026",
        "image" => "assets/images/odts/odt-placeholder.jpg",
        "description" => "Describe this training experience and the leadership, teamwork, and professional development opportunities provided to participating cadets.",
        "cadets" => [
            "Spring 2026" => [
                "Cadet Name",
                "Cadet Name"
            ]
        ],
        "photos_link" => "#"
    ]
];

$totalOdts = count($odts);

$totalCadets = 0;

$trainingAreas = [];

foreach ($odts as $odt) {

    foreach ($odt["cadets"] as $classCadets) {
        $totalCadets += count($classCadets);
    }
}
?>

<link rel="stylesheet" href="assets/css/odts.css">

<title>Officer Development Training | Detachment 842</title>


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
                            <?php echo $totalOdts; ?>
                        </strong>

                        <span>
                            ODTs
                        </span>

                    </div>


                    <div class="inline-stat">

                        <strong>
                            <?php echo $totalCadets; ?>
                        </strong>

                        <span>
                            Cadets
                        </span>

                    </div>


                    <div class="inline-stat">

                        <strong>
                            <?php echo count($trainingAreas); ?>
                        </strong>

                        <span>
                            Training Areas
                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- =========================================================
     TRAINING AREAS
========================================================= -->

<section class="odt-training-areas">

    <div class="odt-container">

        <div class="section-heading centered">

            <p class="section-label">
                DEVELOPMENT OPPORTUNITIES
            </p>

            <h2>
                Training <span>Areas</span>
            </h2>

            <p>
                Explore the different areas of development
                cadets experience through ODT.
            </p>

        </div>


        <div class="training-area-grid">


            <!-- CARD 1 -->

            <button class="training-card" type="button">

                <div class="training-card-inner">

                    <div class="training-card-front">

                        <span class="training-card-number">
                            01
                        </span>

                        <h3>
                            Leadership
                        </h3>

                        <span class="flip-hint">
                            Click to learn more
                        </span>

                    </div>


                    <div class="training-card-back">

                        <span class="training-card-number">
                            01
                        </span>

                        <p>
                            Develop leadership skills through
                            hands-on situations that challenge
                            cadets to make decisions, communicate
                            effectively, and lead others.
                        </p>

                        <span class="flip-hint">
                            Click to flip back
                        </span>

                    </div>

                </div>

            </button>



            <!-- CARD 2 -->

            <button class="training-card" type="button">

                <div class="training-card-inner">

                    <div class="training-card-front">

                        <span class="training-card-number">
                            02
                        </span>

                        <h3>
                            Teamwork
                        </h3>

                        <span class="flip-hint">
                            Click to learn more
                        </span>

                    </div>


                    <div class="training-card-back">

                        <span class="training-card-number">
                            02
                        </span>

                        <p>
                            Work alongside fellow cadets to
                            accomplish objectives, solve problems,
                            and build trust within a team.
                        </p>

                        <span class="flip-hint">
                            Click to flip back
                        </span>

                    </div>

                </div>

            </button>



            <!-- CARD 3 -->

            <button class="training-card" type="button">

                <div class="training-card-inner">

                    <div class="training-card-front">

                        <span class="training-card-number">
                            03
                        </span>

                        <h3>
                            Professional Development
                        </h3>

                        <span class="flip-hint">
                            Click to learn more
                        </span>

                    </div>


                    <div class="training-card-back">

                        <span class="training-card-number">
                            03
                        </span>

                        <p>
                            Build professional skills and gain
                            exposure to experiences that prepare
                            cadets for future military and
                            professional responsibilities.
                        </p>

                        <span class="flip-hint">
                            Click to flip back
                        </span>

                    </div>

                </div>

            </button>



            <!-- CARD 4 -->

            <button class="training-card" type="button">

                <div class="training-card-inner">

                    <div class="training-card-front">

                        <span class="training-card-number">
                            04
                        </span>

                        <h3>
                            Problem Solving
                        </h3>

                        <span class="flip-hint">
                            Click to learn more
                        </span>

                    </div>


                    <div class="training-card-back">

                        <span class="training-card-number">
                            04
                        </span>

                        <p>
                            Face unfamiliar situations and
                            develop the ability to assess problems,
                            adapt quickly, and make effective
                            decisions.
                        </p>

                        <span class="flip-hint">
                            Click to flip back
                        </span>

                    </div>

                </div>

            </button>



            <!-- CARD 5 -->

            <button class="training-card" type="button">

                <div class="training-card-inner">

                    <div class="training-card-front">

                        <span class="training-card-number">
                            05
                        </span>

                        <h3>
                            Resilience
                        </h3>

                        <span class="flip-hint">
                            Click to learn more
                        </span>

                    </div>


                    <div class="training-card-back">

                        <span class="training-card-number">
                            05
                        </span>

                        <p>
                            Develop confidence and resilience
                            by working through challenging
                            environments and experiences.
                        </p>

                        <span class="flip-hint">
                            Click to flip back
                        </span>

                    </div>

                </div>

            </button>


        </div>

    </div>

</section>

<!-- =========================================================
     ODT EXPERIENCES
========================================================= -->

<section class="odt-experiences">

    <div class="odt-container">


        <!-- SECTION HEADING -->

        <div class="section-heading centered">

            <p class="section-label">
                TRAINING EXPERIENCES
            </p>

            <h2>
                ODT <span>Experiences</span>
            </h2>

        </div>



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



                                <!-- VIEW PHOTOS -->

                                <a
                                    class="view-photos-button"
                                    href="<?php echo htmlspecialchars($odt["photos_link"]); ?>"
                                >

                                    <span>
                                        View Photos
                                    </span>

                                    <span class="button-icon">
                                        →
                                    </span>

                                </a>


                            </div>

                        </div>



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
     CLOSING
========================================================= -->

<section class="odt-closing">

    <div class="odt-container">

        <p class="section-label">
            DETACHMENT 842
        </p>

        <h2>
            BEST.
            <span>IN.</span>
            BLUE.
        </h2>

        <p>
            Every training experience is an opportunity
            to become a stronger leader.
        </p>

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