<?php
session_start();
require('header.php');
?>

<link rel="stylesheet" href="assets/css/pocjob.css">

  <!-- ================= SEMESTER TABS ================= -->
  <div class="semester-tabs">

    <!-- Tab Buttons -->
    <div class="tab-buttons">
      <button class="tab-btn active" data-tab="spring2025">Spring 2025</button>
      <button class="tab-btn" data-tab="fall2025">Fall 2025</button>
    </div>

    <!-- ================= SPRING 2025 CONTENT ================= -->
    <div id="spring2025" class="tab-content active">

      <!-- Command Staff -->
      <div class="dropdown">
        <input type="checkbox" id="spring-cs" class="sr-only">
        <label for="spring-cs" class="trigger">Command Staff</label>
        <div class="nested-section">
          <a href="https://drive.google.com/drive/folders/1ggNAwImgySa-fGc-nCj7OwETPNaioNp4?usp=sharing"
            target="_blank">Google Drive Folder Link</a>
          <ul class="list">
            <li>Wing Commander</li>
            <li>Deputy Wing Commander</li>
            <li>Inspector General</li>
            <li>Chief Innovation Officer</li>
            <li>Operations Group Commander</li>
            <li>Chief of Staff</li>
          </ul>
        </div>
      </div>

      <!-- A1/2 -->
      <div class="dropdown">
        <input type="checkbox" id="spring-a12" class="sr-only">
        <label for="spring-a12" class="trigger">A1/2: Personnel & Protection</label>
        <div class="nested-section">
          <a href="https://drive.google.com/drive/folders/1QVNRV2OtbvG_rF0IwZigtLopDo8qMQml?usp=sharing"
            target="_blank">Google Drive Folder Link</a>
          <ul class="list">
            <li>A-Staff Commander</li>
            <li>Commander's Action Group Officers</li>
            <li>Force Protection Officers</li>
          </ul>
        </div>
      </div>

      <!-- A3 -->
      <div class="dropdown">
        <input type="checkbox" id="spring-a3" class="sr-only">
        <label for="spring-a3" class="trigger">A3: Operations</label>
        <div class="nested-section">
          <a href="https://drive.google.com/drive/folders/1AtV5Ma-Cdm_fNblaekvFee0LV9IWvAAP?usp=sharing"
            target="_blank">Google Drive Folder Link</a>
          <ul class="list">
            <li>BC Squadron Commander</li>
            <li>BCL Squadron Commander</li>
            <li>BCL Leadership Laboratory Officers</li>
            <li>BC Flight Commanders</li>
            <li>BCL Flight Commanders</li>
          </ul>
        </div>
      </div>

      <!-- A4 -->
      <div class="dropdown">
        <input type="checkbox" id="spring-a4" class="sr-only">
        <label for="spring-a4" class="trigger">A4: Logistics & Assets</label>
        <div class="nested-section">
          <a href="https://drive.google.com/drive/folders/17N0-FH2_8pBo4K0UWikc-pJKMD4ZZQxS?usp=sharing"
            target="_blank">Google Drive Folder Link</a>
          <ul class="list">
            <li>A-Staff Commander</li>
            <li>Logistics and Assets Officers</li>
          </ul>
        </div>
      </div>

      <!-- A5 -->
      <div class="dropdown">
        <input type="checkbox" id="spring-a5" class="sr-only">
        <label for="spring-a5" class="trigger">A5: Plans & Requirements</label>
        <div class="nested-section">
          <a href="https://drive.google.com/drive/folders/1EG5a6rkSdQOqLjSpRBA7tWH9P_BWpsBY?usp=sharing"
            target="_blank">Google Drive Folder Link</a>
          <ul class="list">
            <li>A-Staff Commander</li>
            <li>Leadership Laboratory Execution Commander</li>
            <li>Leadership Laboratory Execution Officers</li>
            <li>Physical Training Execution Commander</li>
            <li>Physical Training Execution Officers</li>
          </ul>
        </div>
      </div>

      <!-- A6/7 -->
      <div class="dropdown">
        <input type="checkbox" id="spring-a67" class="sr-only">
        <label for="spring-a67" class="trigger">A6/7: Communications & Outreach</label>
        <div class="nested-section">
          <a href="https://drive.google.com/drive/folders/1sfsePiFeoO4xjx5plaGJ9GYB2MrA3zVf?usp=sharing"
            target="_blank">Google Drive Folder Link</a>
          <ul class="list">
            <li>A-Staff Commander</li>
            <li>Public Affairs Commander</li>
            <li>Public Affairs Officers</li>
            <li>Knowledge Operations Manager</li>
            <li>Community Support Officers</li>
            <li>Project Warrior Officers</li>
          </ul>
        </div>
      </div>

      <!-- A8/9 -->
      <div class="dropdown">
        <input type="checkbox" id="spring-a89" class="sr-only">
        <label for="spring-a89" class="trigger">A8/9: Assessments & Programs</label>
        <div class="nested-section">
          <a href="https://drive.google.com/drive/folders/13vt-Jv2P_S6TED3KrZpCmPcvCUqbI5l5?usp=sharing"
            target="_blank">Google Drive Folder Link</a>
          <ul class="list">
            <li>A-Staff Commander</li>
            <li>Standards and Evaluations Commander</li>
            <li>Standards and Evaluation Officers</li>
          </ul>
        </div>
      </div>

    </div>

    <!-- ================= FALL 2025 CONTENT (EMPTY) ================= -->
    <div id="fall2025" class="tab-content">
      <!-- Empty for now as requested -->
    </div>

  </div>

  <!-- TAB SWITCHING SCRIPT -->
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