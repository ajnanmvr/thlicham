<?php include('../includes/head.php'); ?>
<?php
 $id = "";
 $name = "";
 $so = "";
 $house = "";
 $place = "";
 $email = "";
 $phone = "";
 $rms = "";
 $district = "";
 $post = "";
 $pincode = "";
 $type = "";
 $duration = "";
 $period = "";
 $total = "";
 $created_at = "";
 $payment = "";

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $subscriber = Subscriber::findById($id);

    foreach($subscriber as $sub){
      $name = $sub->name;
      $so = $sub->so;
      $house = $sub->house;
      $place = $sub->place;
      $email = $sub->email;
      $phone = $sub->phone;
      $rms = $sub->rms;
      $district = $sub->district;
      $post = $sub->post;
      $pincode = $sub->pincode;
      $type = $sub->type;
      $duration = $sub->duration;
      $period = $sub->period;
      $total = $sub->total;
      $created_at = $sub->created_at;
      $payment = $sub->payment;
      $promo = $sub->promo;


      if($period >1){
        $duration = $duration."s";
      }
    }

    // update rms automatically
    if(isset($_POST['updaterms'])){
      $id = $_POST['id'];
      $pincode = $_POST['pincode'];

      if(Subscriber::updateRms($pincode, $id)){
        header('Location: Refresh:0');
      }

    }


    $start = strtotime($created_at);
    $end = strtotime("2020-05-06");

    $diff = abs($start - $end);

    $years = floor($diff / (365*60*60*24));

    $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));  
    


}else{
  header('Location: http://'.$_SERVER['HTTP_HOST'].'/manage/subscribers.php');
}


?>

<?php include('../includes/sidebar.php'); ?>

<?php include('../includes/topnav.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">


<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <!-- <h1 class="h3 mb-0 text-gray-800">View <?php echo $name; ?></h1> -->
</div>

<!-- Content Row -->

<!-- <div class="row"></div> -->

<!-- Content Row -->
<div class="row">
  <div class="col-md-8">
    <div class="card shadow mb-4" id="personal">
      <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Personal Info <span class="text-right"><a href="http://<?php echo $_SERVER['HTTP_HOST'] ?>/manage/subscribers/edit.php?id=<?php echo $_GET['id']; ?>" class="small"><i class="fa fa-edit"></i></a></span></h6>
      </div>
      <div class="card-body">
        <div class="prof-pic">
          <p class="text-center">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSzTfxWVyzy3C3nJUSoW8_I8UZE9-pfOYO3c9zceejO-0r4Tp--" alt="User" width="150">
          </p>
        </div>
        <div class="personal-info">
            <table class="table">
              <tr>
                <th>Name</th>
                <td><?php echo $name; ?></td>
                <th>So, Do, Co</th>
                <td><?php echo $so; ?></td>
              </tr>
              <tr>
                <th>Email</th>
                <td><?php echo $email; ?></td>
                <th>Phone</th>
                <td><?php echo $phone; ?></td>
              </tr>
            </table>
        </div>
      </div>
    </div>

    <div class="card shadow mb-4">
      <div class="card-header">
        <h6 class="text-info m-0 font-weight-bold">Subscription</h6>
      </div>
      <div class="card-body">
        <table class="table">
          <tr>
            <th>Type</th>
            <td><?php echo ucfirst($type); ?></td>
            <th>Duration</th>
            <td><?php echo $period." ".ucfirst($duration); ?></td>
          </tr>
          <tr>
            <th>Date</th>
            <td><?php echo date("d-m-Y", strtotime($created_at)); ?></td>
            <th>Validity</th>
            <td><?php echo date("Y-m-d", strtotime($created_at)); ?></td>
          </tr>
          <tr>
            <th>Status</th>
            <td>Not active</td>
            <th>Credits</th>
            <td>0</td>
          </tr>
        </table>
      </div>
      <div class="card-footer"></div>
    </div>

    <?php
        if(!empty($promo)){
          $instName = "";
          $instPlace = "";
          $instPhone = "";
         $insts =  $db->query("SELECT * FROM institutions WHERE promo = '{$promo}'");
          while($row = mysqli_fetch_array($insts)){
              $instName = $row['name'];
              $instPlace = $row['place'];
              $instPhone = $row['phone'];
          }

          if($insts->num_rows >= 1){
          ?>
        <div class="row">
        <div class="col-md-6">
          <div class="card shadow mb-4">
            <div class="card-header">
              <h6 class="m-0 font-weight-bold text-warning">Promo code</h6>
            </div>
            <div class="card-body">
              <table class="table">
                <tr>
                  <th>Promo code</th>
                  <td><?php echo $promo; ?></td>
                </tr>
                <tr>
                  <th>Instituiton</th>
                  <td><?php echo $instName; ?></td>
                </tr>
                <tr>
                  <th>Place</th>
                  <td><?php echo $instPlace; ?></td>
                </tr>
              </table>
            </div>
          </div>
        </div>
        </div>
        <?php } }?>

  </div>
  <div class="col-md-4">
    <div class="card shadow mb-4">
      <div class="card-header">
        <h6 class="m-0 font-weight-bold">Address</h6>
      </div>
      <div class="card-body">
        <table class="table">
          <tr>
            <th>House</th>
            <td><?php echo ucfirst($house); ?></td>
          </tr>
          <tr>
            <th>Place</th>
            <td><?php echo ucfirst($place); ?></td>
          </tr>
          <tr>
            <th>Post</th>
            <td><?php echo ucfirst($post); ?></td>
          </tr>
          <tr>
            <th>PIN</th>
            <td><?php echo ucfirst($pincode); ?></td>
          </tr>
          <tr>
            <th>RMS</th>
            <td><?php 
              if(empty($rms)){
                echo '<form action="" method="post">
                <input type="hidden" name="id" value="'.$id.'">
                <input type="hidden" name="pincode" value="'.$pincode.'">
                <button name="updaterms" type="submit" class="btn-sm btn btn-primary">Update</button>
              </form>';
              }else{
                echo ucwords($rms);
              }
            ?></td>
          </tr>
        </table>
      </div>
    </div>

    <div class="card shadow mb-4">
      <div class="card-header">
        <h6 class="m-0 font-weight-bold text-danger">Payment</h6>
      </div>
      <div class="card-body">
        <table class="table">
          <tr>
            <th>Status</th>
            <td><span class="badge <?php echo $payment == 0 ? 'badge-danger' : 'badge-success'; ?>"><?php echo $payment == 0 ? 'Not payed' : 'Payed'; ?></span></td>
          </tr>
          <tr>
            <th>Amount</th>
            <td><span class="small"><i class="fas fa-rupee-sign fa-fw"></i></span><?php echo $total; ?></td>
          </tr>
          <tr>
            <th>Tax ID</th>
            <td>NULL</td>
          </tr>
          <tr>
            <th>Date</th>
            <td>NULL</td>
          </tr>
        </table>
      </div>
    </div>
    
  </div>
  <div class="clearfix"></div>
</div>


<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>

<?php include('../includes/footer.php'); ?>