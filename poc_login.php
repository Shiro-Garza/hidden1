<?php
session_start();
if (isset($_SESSION['is_logged_in'])) {
  header('Location: ' . $_GET['target']);
  exit;
}
require('header.php');
?>

<link rel="stylesheet" href="assets/css/login.css">

<!-- Begin Page Content -->
<?php
if (!isset($_POST['submit'])) {
  echo '<div class="container">';
  echo '<div class="form-area">';
  echo '<h1>POC ACCESS</h1>';
  echo '<form action="" method="post">';
  echo '<div class="row">';
  echo '<div class="form-group">';
  echo '<input type="password" name="password" id="password" class="form-control form-style" placeholder="Password" required>';
  echo '</div>';
  echo '</div>';
  echo '<div class="row">';
  echo '<div class="form-group">';
  echo '<button type="submit" name="submit" class="btn form-control">Submit</button>';
  echo '</div>';
  echo '</div>';
  echo '</form>';
  echo '</div>';
  echo '</div>';
} else {
  if ($_POST['password'] === 'femur') {
    $_SESSION['is_logged_in'] = TRUE;
    header('Location: ' . $_GET['target']);
    exit;
  } else {
    header('Location: poc_login.php?target=' . $_GET['target']);
    exit;
  }
}
?>

<?php require('footer.php'); ?>