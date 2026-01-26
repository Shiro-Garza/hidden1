<?php require('header.php'); ?>
<link rel="stylesheet" href="assets/css/clubs.css">

<!-- Main Club Section -->
<section class="clubs-section">
  <!-- Club 1 -->
  <div class="club-card">
    <div class="club-image">
      <img src="assets/images/clubs/valor_club.png" alt="Valor" />
    </div>
    <div class="club-info">
      <div class="club-header">
        <div>
          <h3>VALOR</h3>
          <p class="contact">Contact(s): <span> Commander - C/Fuller | Deputy Commander - C/Sanchez, I. </span></p>
        </div>
        <button class="dropdown-btn">▼</button>
      </div>
      <div class="club-details">
        <p><strong>Mission:</strong> Valor aims to aid others in growing a relationship with God and how to apply it
          while serving in the military. Valor is open to everyone, and all cadets, regardless of background or faith,
          are welcomed.</p>
        <p><strong>Candidacy:</strong> N/A, Join anytime!</p>
        <p><strong>Meeting Times:</strong> Every Thursday after LLAB, 1900-2000</p>
      </div>
    </div>
  </div>

  <!-- Club 2 -->
  <div class="club-card">
    <div class="club-image">
      <img src="assets/images/clubs/aaslogo.png" alt="Arnold Air Society" />
    </div>
    <div class="club-info">
      <div class="club-header">
        <div>
          <h3>ARNOLD AIR SOCIETY</h3>
          <p class="contact">Contact: <span>Squadron Commander - C/Burri | Deputy SQ Commander - C/Scroggins</span>
          </p>
        </div>
        <button class="dropdown-btn">▼</button>
      </div>
      <div class="club-details">
        <p><strong>Mission:</strong>Join to be a part of a squadron defined by professionalism, respect, and servant
          leadership. Develop as a cadet through
          meaningful service and contribute to a supportive community that upholds the highest standards embodying the
          ideals of Arnold Air Society and the
          US Air and Space Forces. </p>
        <p><strong>Candidacy:</strong> Fall Semester Only</p>
        <p><strong>Meeting Times:</strong> Candidacy: Tuesdays, 1600–1800 | Actives: Biweekly Thursdays, 1825–1855</p>
        <p><strong>Benefits:</strong> Arnold Air Society offers cadets opportunities for leadership development,
          professional growth
          through guest speakers and events, community service, access to national scholarships, and participation in
          conferences like RCON and NATCON.</p>
      </div>
    </div>
  </div>

  <!-- Club 3 -->
  <div class="club-card">
    <div class="club-image">
      <img src="assets/images/clubs/honorguardlogo.png" alt="Honor Guard" />
    </div>
    <div class="club-info">
      <div class="club-header">
        <div>
          <h3>HONOR GUARD</h3>
          <p class="contact">Contact(s): <span> Commander - C/Vazquez, I. | Deputy Commander - C/Davis, W.</span></p>
        </div>
        <button class="dropdown-btn">▼</button>
      </div>
      <div class="club-details">
        <p><strong>Mission: </strong> Ensure the preservation of Air Force & Space Force heritage through training,
          adherence to standards, and promotion of traditions. </p>
        <p><strong>Candidacy:</strong> Come to practice, take the test, and be a part of Honor Guard!</p>
        <p><strong>Meeting Times:</strong> Monday and Wednesday 1430-1530, Friday 1300-1400</p>
      </div>
    </div>
  </div>

  <!-- Club 4 -->
  <div class="club-card">
    <div class="club-image">
      <img src="assets/images/clubs/i5_club.png" alt="i5" />
    </div>
    <div class="club-info">
      <div class="club-header">
        <div>
          <h3>i5</h3>
          <p class="contact">Contact: <span> Squadron Commander - C/Solis</span></p>
        </div>
        <button class="dropdown-btn">▼</button>
      </div>
      <div class="club-details">
        <p><strong>Mission:</strong> If you’re curious about Space, Cyber, or Intel, i5 is the place to be. We bring
          cadets together to lead, collaborate, and innovate while developing real-world skills that make an impact.
        </p>
        <p><strong>Candidacy:</strong> Reach out for more info.</p>
        <p><strong>Meeting Times:</strong> Wednesdays at 1600-1700</p>
        <p><strong>Benefits:</strong> You can get a ribbon, a cord, and opportunities for an all expense paid visit to
          national i5 events!</p>
      </div>
    </div>
  </div>

  <!-- Club 5 -->
  <div class="club-card">
    <div class="club-image">
      <img src="assets/images/clubs/boosterclub_club.png" alt="Booster Club" />
    </div>
    <div class="club-info">
      <div class="club-header">
        <div>
          <h3>BOOSTER CLUB</h3>
          <p class="contact">Contact: <span>Ops Commander - C/Trevino, B.</span></p>
        </div>
        <button class="dropdown-btn">▼</button>
      </div>
      <div class="club-details">
        <p><strong>Mission:</strong>To support cadet life through vital acquisitions and morale events. </p>
        <p><strong>Candidacy:</strong> N/A</p>
        <p><strong>Meeting Times:</strong> As needed.</p>
      </div>
    </div>
  </div>

  <!-- Club 6 -->
  <div class="club-card">
    <div class="club-image">
      <img src="assets/images/clubs/silverwings_club.png" alt="Silver Wings" />
    </div>
    <div class="club-info">
      <div class="club-header">
        <div>
          <h3>SILVER WINGS</h3>
          <p class="contact">Contact: <span> Chapter President - C/Navarro</span></p>
        </div>
        <button class="dropdown-btn">▼</button>
      </div>
      <div class="club-details">
        <p><strong>Mission:</strong> Silver Wings is a civilian-led organization that fosters civic leadership,
          community service, and business professionals. </p>
        <p><strong>Candidacy:</strong> Fall and Spring semesters</p>
        <p><strong>Meeting Times:</strong> Tuesdays - 1600</p>
        <p><strong>Benefits:</strong> Community Service and Business Trips (RCON, NATCON, USAA)</p>
      </div>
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