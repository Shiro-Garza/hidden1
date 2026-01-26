<?php require('header.php'); ?>
<style>
      .container {
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      height: calc(100vh - 100px);
    }

    .form_area {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 20px;
      background-color: transparent;
      border: 2px solid #264143;
      border-radius: 20px;
      box-shadow: 3px 4px 0px 1px rgb(191, 191, 191);
    }

    .form_style {
      outline: none;
      border: 2px solid #264143;
      box-shadow: 3px 4px 0px 1px rgb(191, 191, 191);
      width: 290px;
      padding: 12px;
      border-radius: 4px;
      font-size: 15px;
      font-family: 'Orbitron', sans-serif;
      color: #00308F;
    }

    .btn {
      padding: 15px;
      margin: 20px 0px;
      width: 290px;
      font-size: 15px;
      color: #00308F;
      background: transparent;
      border-radius: 10px;
      font-weight: 800;
      box-shadow: 3px 3px 0px 0px rgb(191, 191, 191);
      cursor: pointer;
      font-family: 'Orbitron', sans-serif;
    }

    .btn:hover {
      opacity: .9;
    }
  </style>

  <!-- ================= Container ================= -->
  <div class="container">
    <div class="form_area">
      <h1>POC ACCESS</h1>
      <input placeholder="ENTER PASSWORD" class="form_style" type="password" id="password" required>
      <button type="button" class="btn" id="submit">LOG IN</button>
    </div>
  </div>

<script src="assets/js/poc_login.js"></script>

<?php require('footer.php'); ?>