<?php include('includes/head.php'); ?>
<?php if($session->isLoggedIn()){}else{ redirect("login.php"); } ?>

<?php include('includes/sidebar.php'); ?>

<?php include('includes/topnav.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Test page</h1>
</div>
<?php
  $credits;
  $subId;
  if(isset($_GET['credits'])){
    $credits = $_GET['credits'];
    $subId = $_GET['id'];
    if(Subscription::updateCredits($subId, $credits)){
      echo "Updated";
    }
  }
?>
<!-- Content Row -->

<!-- <div class="row"></div> -->

<!-- Content Row -->



<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>

<?php include('includes/footer.php'); ?>