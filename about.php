<?php $page_title = 'About | Detachment 842';
  require('header.php'); ?>

<link rel="stylesheet" href="assets/css/about.css?v=6">

<style>
/* =========================================================
   CRITICAL OVERRIDE: GUARANTEED 3-IN-A-ROW FLIP CARDS
========================================================= */
.dreq-section .about-container {
    max-width: 1180px !important;
    width: 100% !important;
    margin: 0 auto !important;
    padding: 0 24px !important;
    box-sizing: border-box !important;
}

.dreq-section .dreq-grid {
    display: flex !important;
    flex-direction: row !important;
    flex-wrap: nowrap !important;
    justify-content: space-between !important;
    align-items: stretch !important;
    gap: 24px !important;
    width: 100% !important;
    margin: 40px 0 0 0 !important;
    padding: 0 !important;
    box-sizing: border-box !important;
}

.dreq-section .dreq-card {
    position: relative !important;
    display: block !important;
    flex: 1 1 0px !important;
    width: 0 !important;
    min-width: 0 !important;
    height: 480px !important;
    margin: 0 !important;
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
    cursor: pointer !important;
    perspective: 1000px !important;
    box-sizing: border-box !important;
}

.dreq-section .dreq-card-inner {
    position: relative !important;
    width: 100% !important;
    height: 100% !important;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1) !important;
    transform-style: preserve-3d !important;
}

.dreq-section .dreq-card.flipped .dreq-card-inner {
    transform: rotateY(180deg) !important;
}

.dreq-section .dreq-card-front,
.dreq-section .dreq-card-back {
    position: absolute !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    padding: 1.75rem !important;
    background: #ffffff !important;
    border: 1px solid #D9E0EA !important;
    border-top: 3px solid #F15A24 !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05) !important;
    backface-visibility: hidden !important;
    -webkit-backface-visibility: hidden !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
}

.dreq-section .dreq-card-front {
    align-items: center !important;
    text-align: center !important;
}

.dreq-section .dreq-card-back {
    transform: rotateY(180deg) !important;
    text-align: left !important;
}

/* Stack vertically only on mobile screens */
@media (max-width: 768px) {
    .dreq-section .dreq-grid {
        flex-direction: column !important;
        flex-wrap: wrap !important;
        max-width: 420px !important;
        margin: 40px auto 0 !important;
    }

    .dreq-section .dreq-card {
        flex: none !important;
        width: 100% !important;
        height: 460px !important;
    }
}
</style>

<?php
$cadre = [
    [
        "name"  => "Mr. Agustin Llano",
        "role"  => "AFROTC Program Manager",
        "image" => "assets/images/cadre/llano.JPG",
    ],
    [
        "name"  => "Col Kevin Parsons",
        "role"  => "Detachment 842 Commander",
        "image" => "assets/images/cadre/parsons.JPG",
    ],
    [
        "name"  => "Lt Col Bobby Malesra",
        "role"  => "Education Officer",
        "image" => "assets/images/cadre/malesra.jpg",
    ],
    [
        "name"  => "Maj Jose Machuca",
        "role"  => "Director Of Staff",
        "image" => "assets/images/cadre/machuca.JPG",
    ],
    [
        "name"  => "Capt Steffon Jackson",
        "role"  => "Operations Flight Commander",
        "image" => "assets/images/cadre/jackson.JPG",
    ],
    [
        "name"  => "Capt Chase Fredrickson",
        "role"  => "Recruiting Officer",
        "image" => "assets/images/cadre/fredrickson.JPG",
    ],
    [
        "name"  => "SSgt Paige Archer",
        "role"  => "Senior Enlisted Leader",
        "image" => "assets/images/cadre/archer.JPG",
    ],
    [
        "name"  => "SSgt Ebony Brown",
        "role"  => "ROTC Training Instructor",
        "image" => "assets/images/cadre/brown.JPG",
    ],
    [
        "name"  => "SSgt Rashadd Taylor",
        "role"  => "NCOIC, Cadet Actions",
        "image" => "assets/images/cadre/taylor.JPG",
    ],
    [
        "name"  => "SSgt Bryanna Chandler-Rodgers",
        "role"  => "NCOIC, Administration",
        "image" => "assets/images/cadre/default.jpg",
    ],
];

$requirements = [
    [
        "name" => "Physical Fitness",
        "image" => "",
        "icon" => "🏃‍♂️",
        "details" => [
            "Cadets test twice per semester in the Physical Fitness Assessment (PFA): 2-minute max hand-release push-ups, 1-minute max sit-ups, and a 2-mile run.",
            "<strong>Minimums (&lt;25 yrs):</strong><br>Males: 27 push-ups, 33 sit-ups, 19:45 run<br>Females: 17 push-ups, 29 sit-ups, 25:23 run",
            "<strong>Competitive Goal (&lt;25 yrs):</strong><br>Males: 52 push-ups, 58 sit-ups, 13:25 run<br>Females: 42 push-ups, 54 sit-ups, 15:30 run",
        ],
    ],
    [
        "name" => "Academic Standards",
        "image" => "",
        "icon" => "🎓",
        "details" => [
            "Maintain full-time student status at UTSA or a cross-town partner university.",
            "Maintain a competitive cumulative GPA (3.5+ recommended for rated/scholarship competitiveness; 2.5 minimum to remain active).",
            "Pass the quantitative and verbal sections of the Air Force Officer Qualifying Test (AFOQT) to progress into the Professional Officer Course.",
        ],
    ],
    [
        "name" => "Eligibility & Medical",
        "image" => "",
        "icon" => "🩺",
        "details" => [
            "Be a U.S. citizen (or obtain citizenship prior to commissioning).",
            "Pass a Department of Defense Medical Examination Review Board (DoDMERB) physical.",
            "Be of good moral character and meet Air Force height, weight, and grooming standards.",
        ],
    ],
];
?>

<!-- =========================================================
     MISSION STATEMENT
========================================================= -->
<section class="about-mission">
    <div class="about-container">
        <div class="section-heading centered">
            <p class="section-label">DETACHMENT 842</p>
            <h2>Our <span>Mission</span></h2>
        </div>

        <p class="mission-statement">
            We forge warrior leaders dedicated to service with excellence,
            integrity, courage, and commitment.
        </p>
    </div>
</section>

<!-- =========================================================
     WHY JOIN
========================================================= -->
<section class="about-why">
    <div class="about-container">
        <div class="section-heading centered">
            <p class="section-label">WHY JOIN</p>
            <h2>Detachment <span>842</span></h2>
        </div>

        <p class="mission-statement">
            Located in Military City, USA, Detachment 842 is San Antonio's premier AFROTC program.
            We offer a direct pathway to commission as a Second Lieutenant in the United States Air Force
            or Space Force while developing transferable leadership principles for any career field.
        </p>

        <div class="highlights-grid">
            <div class="highlight-item">
                <h3>Commissioning</h3>
                <p>Graduate with both a college degree and an officer commission in the USAF or USSF.</p>
            </div>
            <div class="highlight-item">
                <h3>Scholarships</h3>
                <p>Compete for tuition scholarships, textbook allowances, and monthly tax-free stipends.</p>
            </div>
            <div class="highlight-item">
                <h3>Camaraderie</h3>
                <p>Train alongside driven peers across UTSA and San Antonio cross-town universities.</p>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     CADRE
========================================================= -->
<section class="about-cadre">
    <div class="about-container">
        <div class="section-heading centered">
            <p class="section-label">LEADERSHIP</p>
            <h2>Meet Our <span>Cadre</span></h2>
        </div>

        <div class="cadre-grid">
            <?php foreach ($cadre as $member): ?>
                <div class="cadre-card">
                    <img
                        src="<?php echo htmlspecialchars($member['image']); ?>"
                        alt="<?php echo htmlspecialchars($member['name']); ?>"
                        loading="lazy"
                    >
                    <div class="cadre-overlay">
                        <p class="cadre-name"><?php echo htmlspecialchars($member['name']); ?></p>
                        <?php if (!empty($member['role'])): ?>
                            <span class="cadre-role"><?php echo htmlspecialchars($member['role']); ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- =========================================================
     REQUIREMENTS
========================================================= -->
<section class="dreq-section">
    <div class="about-container">
        <div class="section-heading centered">
            <p class="section-label">WHAT ARE THE REQUIREMENTS TO JOIN</p>
            <h2><span>The Best in</span> Blue</h2>
        </div>

        <div class="dreq-grid">
            <?php foreach ($requirements as $card): ?>
                <div class="dreq-card" role="button" tabindex="0" aria-expanded="false">
                    <div class="dreq-card-inner">

                        <!-- FRONT OF CARD -->
                        <div class="dreq-card-front">
                            <div class="dreq-image">
                                <?php if (!empty($card['image'])): ?>
                                    <img
                                        src="<?php echo htmlspecialchars($card['image']); ?>"
                                        alt="<?php echo htmlspecialchars($card['name']); ?>"
                                    >
                                <?php elseif (!empty($card['icon'])): ?>
                                    <span class="dreq-icon"><?php echo $card['icon']; ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="dreq-header">
                                <h3><?php echo htmlspecialchars(strtoupper($card['name'])); ?></h3>
                            </div>

                            <span class="flip-hint">Click to view details ➔</span>
                        </div>

                        <!-- BACK OF CARD -->
                        <div class="dreq-card-back">
                            <div class="dreq-header">
                                <h3><?php echo htmlspecialchars(strtoupper($card['name'])); ?></h3>
                            </div>

                            <div class="dreq-details">
                                <?php foreach ($card['details'] as $detail): ?>
                                    <div class="dreq-detail-item">
                                        <p><?php echo strip_tags($detail, '<strong><br>'); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <span class="flip-hint">← Click to flip back</span>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.dreq-card').forEach(card => {
        const toggle = () => {
            const isFlipped = card.classList.toggle('flipped');
            card.setAttribute('aria-expanded', isFlipped);
        };

        card.addEventListener('click', toggle);
        card.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                toggle();
            }
        });
    });
</script>

<?php require('footer.php'); ?>