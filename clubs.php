<?php require('header.php'); ?>

    <link rel="stylesheet" href="assets/css/clubs.css">

    <title>Clubs &amp; Organizations | Detachment 842</title>

<?php

$clubs = [
        [
                "name"      => "Valor",
                "image"     => "assets/images/clubs/valor_club.png",
                "contact"   => "Commander - C/Sanchez",
                "mission"   => "To explore the relationship 
                                between living a life of faith and while having a career in the military.",
                "candidacy" => "N/A, Join anytime!",
                "meetings"  => "Every Thursday after LLAB, 1900",
                "benefits"  => "You get to explore what faith is and 
                                hear other perspectives while building community with peers. Great way to 
                                connect with cadets in other AS levels. Anyone is welcome to join.",
        ],
        [
                "name"      => "Arnold Air Society",
                "image"     => "assets/images/clubs/aaslogo.png",
                "contact"   => "Squadron Commander - C/Ver Hoef",
                "mission"   => "Join to be a part of a squadron defined by professionalism, respect, and servant
                                leadership. Develop as a cadet through
                                meaningful service and contribute to a supportive community that upholds the highest standards embodying the
                                ideals of Arnold Air Society and the US Air and Space Forces.",
                "candidacy" => "Fall Semester Only",
                "meetings"  => "Candidacy: Tuesdays, 1600–1800 | Actives: Biweekly Thursdays, 1825–1855",
                "benefits"  => "Arnold Air Society offers cadets opportunities for leadership development,
                                professional growth through guest speakers and events, community service, access to national scholarships, and participation in 
                                conferences like RCON and NATCON.",
        ],
        [
                "name"      => "Honor Guard",
                "image"     => "assets/images/clubs/honorguardlogo.png",
                "contact"   => "Commander - C/Palanca",
                "mission"   => " Ensure the preservation of Air Force & Space Force heritage through training,
                                 adherence to standards, and promotion of traditions. ",
                "candidacy" => "Come to practice, take the test, and be a part of Honor Guard!",
                "meetings"  => "Monday and Wednesday 1430–1530, Friday 1300–1400",
                "benefits"  => null,
        ],
        [
                "name"      => "i5",
                "image"     => "assets/images/clubs/i5_club.png",
                "contact"   => "Squadron Commander - C/Wegner",
                "mission"   => "The premier undergraduate space education and training club!",
                "candidacy" => "Reach out for more info.",
                "meetings"  => "Wednesdays at 1600–1700",
                "benefits"  => "You can get a ribbon, a cord, and opportunities for an all expense paid visit to
                                national i5 events!",
        ],
        [
                "name"      => "Booster Club",
                "image"     => "assets/images/clubs/boosterclub_club.png",
                "contact"   => "Ops Commander - C/Trevino, B.",
                "mission"   => "To support cadet life through vital acquisitions and morale events.",
                "candidacy" => "Contact CC for more info.",
                "meetings"  => "As needed.",
                "benefits"  => null,
        ],
        [
                "name"      => "Silver Wings",
                "image"     => "assets/images/clubs/silver_club.png",
                "contact"   => "Chapter President - C/Jungman",
                "mission"   => " Silver Wings is a civilian-led organization that fosters civic leadership,
                                community service, and business professionals.",
                "candidacy" => "Fall and Spring semesters",
                "meetings"  => "Tuesdays - 1600",
                "benefits"  => "Community Service and Business Trips (RCON, NATCON, USAA)",
        ],
        [
                "name"      => "Special Warfare",
                "image"     => "assets/images/clubs/spec_war_club.png",
                "contact"   => "Commander - C/Sneed",
                "mission"   => "To train and develop Air Force Special Warfare Competencies.",
                "candidacy" => "Contact CC for more info.",
                "meetings"  => "Pool sessions Tuesday/Thursday immediately following PT. Academic sessions TBD.",
                "benefits"  => "Access to experienced AFSPECWAR community members 
                                and cadets who have attended AFSPECWAR ODTs. Information/help on applying to AFSPECWAR ODTs and Immersion Weekends. 
                                If you become an active member you will have access to gear that can be rented out, such as dive masks, snorkels, fins, and rucks.",
        ],
        [
                "name"      => "Teal Rope",
                "image"     => "assets/images/clubs/teal_rope.png",
                "contact"   => "Commander - C/Maxey",
                "mission"   => "Dedicated to fostering a community where every individual feels safe, respected, and supported.",
                "candidacy" => "Contact CCs for more info.",
                "meetings"  => "As needed.",
                "benefits"  => "Community Service and Business Trips (RCON, NATCON, USAA).",
        ],
];

?>


    <!-- =========================================================
         INTRODUCTION
    ========================================================= -->

    <section class="clubs-introduction">

        <div class="container">

            <div class="section-heading centered">

                <p class="section-label">
                    DETACHMENT 842
                </p>

                <h2>
                    Clubs &amp; <span>Organizations</span>
                </h2>

                <p>
                    Beyond the core curriculum, cadets can get involved
                    in a range of clubs and organizations built around
                    faith, leadership, service, and specialized interests.
                </p>

            </div>

        </div>

    </section>


    <!-- =========================================================
         CLUBS
    ========================================================= -->

    <section class="clubs-section">

        <div class="container">

            <div class="club-list">

                <?php foreach ($clubs as $club): ?>

                    <div class="club-card">

                        <div class="club-image">
                            <img
                                    src="<?php echo htmlspecialchars($club['image']); ?>"
                                    alt="<?php echo htmlspecialchars($club['name']); ?>"
                            >
                        </div>

                        <div class="club-info">

                            <div class="club-header">

                                <div>
                                    <h3><?php echo htmlspecialchars(strtoupper($club['name'])); ?></h3>
                                    <p class="contact">
                                        Contact(s): <span><?php echo htmlspecialchars($club['contact']); ?></span>
                                    </p>
                                </div>

                                <button class="dropdown-btn" aria-label="Toggle club details">
                                    ▼
                                </button>

                            </div>

                            <div class="club-details">

                                <div class="club-detail-item">
                                    <h4>Mission</h4>
                                    <p><?php echo htmlspecialchars($club['mission']); ?></p>
                                </div>

                                <div class="club-detail-item">
                                    <h4>Candidacy</h4>
                                    <p><?php echo htmlspecialchars($club['candidacy']); ?></p>
                                </div>

                                <div class="club-detail-item">
                                    <h4>Meeting Times</h4>
                                    <p><?php echo htmlspecialchars($club['meetings']); ?></p>
                                </div>

                                <?php if (!empty($club['benefits'])): ?>

                                    <div class="club-detail-item">
                                        <h4>Benefits</h4>
                                        <p><?php echo htmlspecialchars($club['benefits']); ?></p>
                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- JS -->
    <script>
        const dropdownButtons = document.querySelectorAll('.dropdown-btn');

        dropdownButtons.forEach(button => {
            button.addEventListener('click', () => {
                const card = button.closest('.club-card');
                const details = card.querySelector('.club-details');
                const isOpen = card.classList.contains('open');

                // Close all other cards first
                document.querySelectorAll('.club-card.open').forEach(openCard => {
                    if (openCard !== card) {
                        openCard.classList.remove('open');
                        const openDetails = openCard.querySelector('.club-details');
                        openDetails.style.maxHeight = '0';
                        openDetails.style.opacity = '0';
                    }
                });

                if (isOpen) {
                    // Close this one
                    card.classList.remove('open');
                    details.style.maxHeight = '0';
                    details.style.opacity = '0';
                } else {
                    // Open this one
                    card.classList.add('open');
                    details.style.maxHeight = details.scrollHeight + 'px';
                    details.style.opacity = '1';
                }
            });
        });
    </script>

<?php require('footer.php'); ?>