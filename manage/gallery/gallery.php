<?php include('../includes/head.php'); ?>

<?php include('../includes/sidebar.php'); ?>

<?php include('../includes/topnav.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Gallery</h1>
</div>

<!-- Content Row -->

<!-- <div class="row"></div> -->

<!-- Content Row -->

<div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <!-- <h1 class="page-header">Dashboard</h1> -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-yellow">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-instagram fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge"><?php 
$result = $db->query("select count(*) as total from tbl_album where status='process'");
$data=mysqli_fetch_assoc($result);
echo $data['total'];
 ?></div>
                                    <div>Albums</div>
                                </div>
                            </div>
                        </div>
                        <a href="viewallalbums.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-file-photo-o fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
									<?php 
									
                $result = $db->query("select count(*) as total from tbl_gallery where status='process'");
                $data=mysqli_fetch_assoc($result);
                echo $data['total'];
                ?></div>
                                        <div>Gallery Images</div>
                                </div>
                            </div>
                        </div>
                        <a href="viewallgallery.php">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a>
                    </div>
                </div>
                
                           <!-- /.row -->
            
        </div>
        <!-- /#page-wrapper -->

    </div>



<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>

<?php include('../includes/footer.php'); ?>