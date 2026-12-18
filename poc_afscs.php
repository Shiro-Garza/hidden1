<?php
$poc_required_level = 1;   // optional, 1 is the default
require_once __DIR__ . '/poc_guard.php';
?>
<?php $page_title = 'POC AFSCs | Detachment 842';
  require('header.php'); ?>
    <link rel="stylesheet" href="assets/css/poc_afscs.css">


    <!-- Begin Page Content -->

    <!-- INTRODUCTION -->
    <section class="afscs-introduction">
        <div class="container">
            <div class="section-heading centered">
                <p class="section-label">DETACHMENT 842</p>
                <h2>POC <span>AFSCs</span></h2>
                <p>Browse cadets by Air Force Specialty Code to see who's training for what and connect with cadets already headed down a career path you're curious about.</p>
            </div>
        </div>
    </section>

    <!-- FILTER SECTION -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-buttons">
                <button class="filter-btn active" data-afsc="all">All</button>
                <button class="filter-btn" data-afsc="AF">Aviation and Flight</button>
                <button class="filter-btn" data-afsc="CW">Combat and Warfare</button>
                <button class="filter-btn" data-afsc="Engineering">Engineering</button>
                <button class="filter-btn" data-afsc="Healthcare">Healthcare</button>
                <button class="filter-btn" data-afsc="Intel">Intelligence</button>
                <button class="filter-btn" data-afsc="LO">Law and Order</button>
                <button class="filter-btn" data-afsc="LA">Logistics and Administration</button>
                <button class="filter-btn" data-afsc="MR">Maintenance and Repair</button>
                <button class="filter-btn" data-afsc="ST">Science and Technology</button>
                <button class="filter-btn" data-afsc="Space">Space Force</button>

            </div>
        </div>
    </section>

    <!-- ================= Pilot ================= -->
    <section class="afsc-section">
        <div class="afsc-group" data-afsc="AF">
            <button class="afsc-header">11X – Pilot <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <div class="afsc-img-container">
                        <img src="assets/images/afsc/pilot.webp" alt="Pilot Cadets" class="afsc-image"> <br>
                        <!-- <p class="afsc-img-caption">“We like planes.”</p> -->
                    </div>

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Bushong</li>
                            <li>C/Diaz De Leon</li>
                            <li>C/Gussman</li>
                            <li>C/Hoover</li>
                            <li>C/Molloy</li>
                            <li>C/van Haarlem Flores</li>
                        </ul>
                        <p class="afsc-note">Operates and commands aircraft in a variety of missions including air combat, airlift,
                            refueling, reconnaissance, and training.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <h4>AFSC FAQs</h4>
                    <div class="faq-item">
                        <button class="faq-question">What’s the timeline for UPT?<span>+</span></button>
                        <div class="faq-answer">UPT typically begins within a year of commissioning and lasts about a year.</div>
                    </div>
                    <div class="faq-item">
                        <button class="faq-question">Can I choose my aircraft?<span>+</span></button>
                        <div class="faq-answer">Aircraft selection is based on performance and availability during training.</div>
                    </div>
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/aviation-and-flight/pilot/pilot" target="_blank" rel="noopener noreferrer" class="learn-more-btn">
                            Learn More About 11X Pilot
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>

        <!-- ================= RPA ================= -->

        <div class="afsc-group" data-afsc="AF">
            <button class="afsc-header">11UX – Remotely Piloted Aircraft Pilot <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/rpa.webp" alt="RPA Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Abbott</li>
                            <li>C/Sneed</li>
                            <li>C/Warnick</li>
                        </ul>
                        <p class="afsc-note">Review mission requirements, oversee aircraft and crew readiness, supervise mission planning and
                            flight operations, and develop operational plans while advising commanders.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/aviation-and-flight/pilot/remotely-piloted-aircraft-pilot" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 11UX RPA</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= CSO ================= -->

        <div class="afsc-group" data-afsc="CW">
            <button class="afsc-header">12X – Combat System Officer <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/cso.webp" alt="CSO Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Nguyen</li>
                        </ul>
                        <p class="afsc-note">Manages aircraft mission systems such as navigation, sensors, and weapons;
                            acts as the tactical mission planner and in-flight operator supporting pilots.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/aviation-and-flight/combat-systems-officer" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 12X CSO</a>
                    </div>
                </div>
            </div>
        </div>


        <!-- ================= ABM ================= -->

        <div class="afsc-group" data-afsc="CW">
            <button class="afsc-header">13BX – Air Battle Manager <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/abm.webp" alt="ABM Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Roskamp</li>
                        </ul>
                        <p class="afsc-note">Directs air combat and mission operations from command and control
                            platforms like the E-3 AWACS, coordinating aircraft and assets in real time.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/aviation-and-flight/air-battle-manager" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 13BX ABM</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Intel ================= -->

        <div class="afsc-group" data-afsc="Intel">
            <button class="afsc-header">14NX – Intelligence Officer <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/intel.webp" alt="Intel Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Burri</li>
                        </ul>
                        <p class="afsc-note">Collects, analyzes, and interprets intelligence to support operational planning,
                            targeting, and national security decision-making.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/science-and-technology/intelligence-officer" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 14NX Intel</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Ops Analysis ================= -->

        <div class="afsc-group" data-afsc="LA">
            <button class="afsc-header">15AX – Operations Analyst <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/opsa.webp" alt="OA Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Battle</li>
                            <li>C/Graschel</li>
                        </ul>
                        <p class="afsc-note">Applies mathematical modeling, data analytics, and statistical methods
                            to optimize Air Force operations, logistics, and resource allocation.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/science-and-technology/operations-analyst" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 15AX Ops Analyst</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Weather ================= -->

        <div class="afsc-group" data-afsc="ST">
            <button class="afsc-header">15WX – Weather and Environmental Sciences Officer <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/weather.webp" alt="Weather Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Barmore</li>
                            <li>C/Glasser</li>
                        </ul>
                        <p class="afsc-note">Lead weather operations by providing meteorological expertise, conducting
                            environmental research, and supporting Air Force, Army, Special Operations, and joint missions.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/aviation-and-flight/weather-and-environmental-sciences-officer" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 15WX Weather</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Cyber ================= -->

        <div class="afsc-group" data-afsc="ST">
            <button class="afsc-header">17X – Cyberspace Operations Officer <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/cyber.webp" alt="Cyber Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Al Luhaibat</li>
                            <li>C/Campbell</li>
                            <li>C/Davis, W.</li>
                            <li>C/Fuller</li>
                            <li>C/Garza</li>
                            <li>C/Herd</li>
                            <li>C/Martin</li>
                            <li>C/Superales</li>
                            <li>C/Wayne</li>
                        </ul>
                        <p class="afsc-note">Plans and conducts offensive and defensive cyber
                            missions to protect Air Force networks and enable global operations in cyberspace.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <h4>AFSC FAQs</h4>
                    <div class="faq-item">
                        <button class="faq-question">Where is Tech school?<span>+</span></button>
                        <div class="faq-answer">Keesler AFB, MS</div>
                    </div>
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/intelligence/cyberspace-operations-officer" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 17X Cyber</a>
                    </div>
                </div>
            </div>
        </div>



        <!-- ================= Logi ================= -->

        <div class="afsc-group" data-afsc="LA">
            <button class="afsc-header">21RX – Logistics Readiness Officer <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/logi.webp" alt="Logi Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Cansimbe</li>
                        </ul>
                        <p class="afsc-note">Lead logistics operations by managing supply distribution,
                            readiness planning, materiel requirements, transportation, and fiscal policies to support mission success.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/logistics-and-administration/logistics-readiness-officer" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 21RX LOR</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Security Forces ================= -->

        <div class="afsc-group" data-afsc="LO">
            <button class="afsc-header">31PX – Security Forces Officer <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/secfo.webp" alt="SF Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Ireland</li>
                        </ul>
                        <p class="afsc-note">Lead Security Forces operations by managing personnel,
                            protecting critical resources, developing security policies, and assessing installation and deployment vulnerabilities.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/law-and-order/security-forces-officer" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 31PX SECFO</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Civil Engineer ================= -->

        <div class="afsc-group" data-afsc="MR, Engineering">
            <button class="afsc-header">32EX – Civil Engineering <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/civil.webp" alt="Engineering Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Dela Cruz</li>
                        </ul>
                        <p class="afsc-note">Responsible for drafting, surveying, and planning solutions for our
                            Air Force buildings and structures while remaining combat ready.
                        </p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/maintenance-and-repair/civil-engineer" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 32EXE CE</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Public Affairs ================= -->

        <div class="afsc-group" data-afsc="LA">
            <button class="afsc-header">35PX – Public Affairs Officer<span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/pa.webp" alt="PA Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Barden</li>
                            <li>C/Trevino, B. </li>
                        </ul>
                        <p class="afsc-note">Lead strategic communications by advising leaders, managing
                            media relations, developing communication strategies, and promoting public understanding
                            of mission objectives and capabilities.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/logistics-and-administration/public-affairs-officer"
                           target="_blank" rel="noopener noreferrer" class="learn-more-btn"> Learn More About 35PX PA</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Force Support ================= -->

        <div class="afsc-group" data-afsc="LA">
            <button class="afsc-header">38PX – Force Support Officer<span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/fs.webp" alt="Force Support Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Castillo</li>
                            <li>C/Ehabe</li>
                        </ul>
                        <p class="afsc-note">Manages personnel, manpower, and services programs—ensuring Airmen are trained,
                            supported,
                            and mission-ready.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/logistics-and-administration/force-support-officer"
                           target="_blank" rel="noopener noreferrer" class="learn-more-btn"> Learn More About 38PX Force Support</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Nursing ================= -->

        <div class="afsc-group" data-afsc="Healthcare">
            <button class="afsc-header">46NX – Nursing <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/nurse.webp" alt="Nursing Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Hohertz</li>
                            <li>C/Mena</li>
                            <li>C/Preusse</li>
                            <li>C/Salinas</li>
                            <li>C/Villamaria</li>
                        </ul>
                        <p class="afsc-note">Commissioned as Air Force Nurses, these cadets will provide medical care and leadership
                            across global operations.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq-item"><br>
                    <a href="https://www.airforce.com/careers/healthcare/nurse" target="_blank" rel="noopener noreferrer"
                       class="learn-more-btn"> Learn More About Air Force Nursing</a>
                </div>
            </div>
        </div>
        </div>

        <!-- ================= Dev Engineer ================= -->

        <div class="afsc-group" data-afsc="LA, Engineering">
            <button class="afsc-header">62EX – Developmental Engineer <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/dev.webp" alt="Engineering Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Loftus</li>
                            <li>C/Ortegon</li>
                        </ul>
                        <p class="afsc-note">Lead strategic communications by advising leaders, managing
                            media relations, developing communication strategies, and promoting public understanding
                            of mission objectives and capabilities.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/logistics-and-administration/developmental-engineer"
                           target="_blank" rel="noopener noreferrer" class="learn-more-btn"> Learn More About 35EX Dev Engineer</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Aquisitions ================= -->

        <div class="afsc-group" data-afsc="LA">
            <button class="afsc-header">63AX – Aquisition Manager <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/aquire.webp" alt="Aquisitions Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadet:</h3>
                        <ul>
                            <li>C/Vazquez</li>
                        </ul>
                        <p class="afsc-note">Oversees the development, procurement, and life-cycle management of Air Force systems,
                            weapons, and technologies to meet operational needs.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.airforce.com/careers/logistics-and-administration/acquisition-manager" target="_blank" rel="noopener noreferrer"
                           class="learn-more-btn"> Learn More About 63AX Aquisitions</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= Space Force ================= -->

        <div class="afsc-group" data-afsc="Space">
            <button class="afsc-header">Space Force Cadets <span>+</span></button>
            <div class="afsc-content">
                <div class="afsc-flex">
                    <img src="assets/images/afsc/space.webp" alt="Space Force Cadets" class="afsc-image">

                    <div class="cadet-list">
                        <h3>Cadets:</h3>
                        <ul>
                            <li>C/Martinez, R.</li>
                            <li>C/Osborne Mahiques</li>
                            <li>C/Rivera, Y.</li>
                            <li>C/Solis</li>
                            <li>C/Shepherd</li>
                            <li>C/Talamantez</li>
                            <li>C/Valadez</li>
                            <li>C/Wegner</li>
                        </ul>
                        <p class="afsc-note">Guardians in training, pioneering the next frontier of defense and technology.</p>
                    </div>
                </div>

                <!-- FAQ -->
                <div class="faq">
                    <div class="faq-item">
                        <a href="https://www.spaceforce.com/career-finder?type=officer" target="_blank" rel="noopener noreferrer" class="learn-more-btn">
                            Learn More About Space Force Officer Careers</a>
                    </div>
                </div>
            </div>
        </div>




    </section>

    <!-- LINKS SECTION -->
    <section class="links-section">
        <div class="container">
            <div class="section-heading centered">
                <p class="section-label">KEEP EXPLORING</p>
                <h2>Explore <span>More</span></h2>
            </div>
            <div class="links-grid">
                <a href="https://www.airforce.com/careers" target="_blank" rel="noopener noreferrer">Air Force Careers</a>
                <a href="https://www.spaceforce.com/careers" target="_blank" rel="noopener noreferrer">Space Force Careers</a>
                <a href="https://www.airuniversity.af.edu/" target="_blank" rel="noopener noreferrer">Air University</a>
            </div>
        </div>
    </section>

    <script>
        // Filter logic
        const filterBtns = document.querySelectorAll('.filter-btn');
        const afscGroups = document.querySelectorAll('.afsc-group');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active button
                document.querySelector('.filter-btn.active').classList.remove('active');
                btn.classList.add('active');

                const selectedAfsc = btn.dataset.afsc;

                afscGroups.forEach(group => {
                    // Get all categories for this group
                    const categories = group.dataset.afsc
                        .split(',')
                        .map(category => category.trim());

                    // Show if "all" is selected or the group contains the selected category
                    if (selectedAfsc === 'all' || categories.includes(selectedAfsc)) {
                        group.style.display = 'block';
                    } else {
                        group.style.display = 'none';
                    }
                });
            });
        });

        // AFSC collapsible sections
        document.querySelectorAll('.afsc-header').forEach(header => {
            header.addEventListener('click', () => {
                const content = header.nextElementSibling;
                const isOpen = content.style.display === 'block';
                document.querySelectorAll('.afsc-content').forEach(c => c.style.display = 'none');
                document.querySelectorAll('.afsc-header span').forEach(s => s.textContent = '+');
                if (!isOpen) {
                    content.style.display = 'block';
                    header.querySelector('span').textContent = '−';
                }
            });
        });

        // FAQ logic
        document.querySelectorAll('.faq-question').forEach(q => {
            q.addEventListener('click', () => {
                const answer = q.nextElementSibling;
                const open = answer.style.display === 'block';
                q.parentElement.parentElement.querySelectorAll('.faq-answer').forEach(a => a.style.display = 'none');
                q.parentElement.parentElement.querySelectorAll('.faq-question span').forEach(s => s.textContent = '+');
                if (!open) {
                    answer.style.display = 'block';
                    q.querySelector('span').textContent = '−';
                }
            });
        });
    </script>

    </body>

    </html>

<?php require('footer.php'); ?>