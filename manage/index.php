<?php include_once('includes/head.php'); ?>
<?php if($session->isLoggedIn()){}else{ redirect("login.php"); } ?>


<?php include_once('includes/sidebar.php'); ?>

<?php include_once('includes/topnav.php'); ?>


<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
  <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i class="fas fa-download fa-sm text-white-50"></i> Generate Report</a>
</div>

<!-- Content Row -->
<div class="row">

<?php 
  $totalSubsPrint = mysqli_num_rows($db->query("SELECT * FROM subscribers WHERE type = 'print'"));
  $totalSubsDigital = mysqli_num_rows($db->query("SELECT * FROM subscribers WHERE type = 'digital'"));
  $totalSubs = mysqli_num_rows($db->query("SELECT * FROM subscribers"));
  $totalPaid = mysqli_num_rows($db->query("SELECT * FROM subscribers WHERE payment = 1"));
  $totalPaidPerc = ($totalPaid * 100) / $totalSubs;
  $total = Subscription::totalAmount();
  
  
?>

  <!-- Earnings (Monthly) Card Example -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-primary shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Subscribers (Print)</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalSubsPrint; ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-users fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Earnings (Monthly) Card Example -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-success shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Subscribers (Digital)</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalSubsDigital; ?></div>
          </div>
          <div class="col-auto">
            <i class="fas fa-users fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Earnings (Monthly) Card Example -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Paid</div>
            <div class="row no-gutters align-items-center">
              <div class="col-auto">
                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800"><?php echo number_format($totalPaidPerc, 2); ?>%</div>
              </div>
              <div class="col">
                <div class="progress progress-sm mr-2">
                  <div class="progress-bar bg-info" role="progressbar" style="width:<?php echo number_format($totalPaidPerc, 2); ?>%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Pending Requests Card Example -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-warning shadow h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Amount</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">
              <?php
                while($amount= mysqli_fetch_array($total)){
                  echo !empty($amount['total']) ? $amount['total'] : 0;
                }
              ?>
            </div>
          </div>
          <div class="col-auto">
            <i class="fas fa-rupee-sign fa-2x text-gray-300"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Content Row -->



<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>

<?php include('includes/footer.php'); ?>