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
 $pmethod = "";

 if(isset($_GET['id'])){
  $_SESSION['sub_id'] = $_GET['id'];
  $id = $_GET['id'];
  $subscriber = Subscriber::findById($id);
  $payment_method = Subscription::getMethod($id);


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


  }


  while($mrow = mysqli_fetch_array($payment_method)){
    $pmethod = $mrow['name'];
  }


  
}

if(isset($_POST['update'])){
  $subscriber = new Subscriber();
  $subscriber->id = $_SESSION['sub_id'];
  $subscriber->name = trim($_POST['name']);
  $subscriber->so = trim($_POST['so']);
  $subscriber->house = trim($_POST['house']);
  $subscriber->place = trim($_POST['place']);
  $subscriber->email = trim($_POST['email']);
  $subscriber->phone = trim($_POST['phone']);
  $subscriber->rms = trim($_POST['rms']);
  $subscriber->district = trim($_POST['district']);
  $subscriber->post = trim($_POST['post']);
  $subscriber->pincode = trim($_POST['pincode']);
  $subscriber->type = trim($_POST['type']);
  $subscriber->duration = trim($_POST['duration']);
  $subscriber->period = trim($_POST['period']);
  $subscriber->total = trim($_POST['total']);
  $subscriber->payment = trim($_POST['payment']);
  $subscriber->promo = trim($_POST['promo']);
  $subscriber->created_at = trim($_POST['created_at']);

  $url = "";

  if($_POST['type'] == 'print'){
    $url = "subscribers";
  }else{
    $url = "subscribersDgt";
  }

  if($_POST['payment'] == 1){
    if(Subscription::hasSubscription($_SESSION['sub_id'])){
      if(Subscription::updateSubscription($_SESSION['sub_id'], $_POST['methods'], $_POST['period'], $_POST['duration'])){
        if($subscriber->update()){
            redirect("http://".$_SERVER['HTTP_HOST']."/manage/".$url.".php?updated");
          }else{
            header('Location: http://'.$_SERVER['HTTP_HOST'].'/manage/subscribers/edit.php?id='.$id);
          }
      }else{
        echo "update failed";
      }
    }else{
      if(Subscription::addSubscription($_SESSION['sub_id'], $_POST['methods'], $_POST['period'], $_POST['duration'])){
        if($subscriber->update()){
          redirect("http://".$_SERVER['HTTP_HOST']."/manage/".$url.".php?updated");
        }else{
          header('Location: http://'.$_SERVER['HTTP_HOST'].'/manage/subscribers/edit.php?id='.$_SESSION['sub_id']);
        }
    }
  }
  }else{
    if(Subscription::removeSubscription($_SESSION['sub_id'])){
      if($subscriber->update()){
        redirect("http://".$_SERVER['HTTP_HOST']."/manage/".$url.".php?updated");
      }else{
        header('Location: http://'.$_SERVER['HTTP_HOST'].'/manage/subscribers/edit.php?id='.$_SESSION['sub_id']);
      }
    }else{
      redirect("http://".$_SERVER['HTTP_HOST']."/manage/subscribers/edit.php?id=".$_SESSION['sub_id']."&notunsubscribed");
    }
  }

//   if($_POST['payment'] == 1){
//     if(Subscription::hasSubscription($_SESSION['sub_id'])){
//       if(Subscription::updateSubscription($_SESSION['sub_id'], $_POST['methods'],$_POST['period'], $_POST['duration'])){
//         if($subscriber->update()){
//           redirect("http://".$_SERVER['HTTP_HOST']."/manage/".$url.".php?updated");
//         }else{
//           header('Location: http://'.$_SERVER['HTTP_HOST'].'/manage/subscribers/edit.php?id='.$id);
//         }
        
//       }else{
//         redirect("http://".$_SERVER['HTTP_HOST']."/manage/subscribers/edit.php?id=".$_SESSION['sub_id']."&notsubscribed");
//       }
//     }else{
//       if(Subscription::addSubscription($_SESSION['sub_id'], $_POST['methods'], $_POST['period'], $_POST['duration'])){
//         if($subscriber->update()){
//           redirect("http://".$_SERVER['HTTP_HOST']."/manage/".$url.".php?updated");
//         }else{
//           header('Location: http://'.$_SERVER['HTTP_HOST'].'/manage/subscribers/edit.php?id='.$_SESSION['sub_id']);
//         }
//     }else{
//       redirect("http://".$_SERVER['HTTP_HOST']."/manage/subscribers/edit.php?id=".$_SESSION['sub_id']."&notsubscribed");
//     }
//   }
  

// }else{
//   if(Subscription::removeSubscription($_SESSION['sub_id'])){
//     if($subscriber->update()){
//       redirect("http://".$_SERVER['HTTP_HOST']."/manage/".$url.".php?updated");
//     }else{
//       header('Location: http://'.$_SERVER['HTTP_HOST'].'/manage/subscribers/edit.php?id='.$_SESSION['sub_id']);
//     }
//   }else{
//     redirect("http://".$_SERVER['HTTP_HOST']."/manage/subscribers/edit.php?id=".$_SESSION['sub_id']."&notunsubscribed");
//   }
// }


}

?>

<?php include('../includes/sidebar.php'); ?>

<?php include('../includes/topnav.php'); ?>

<!-- Begin Page Content -->
<div class="container-fluid">


<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Edit subscriber</h1>
</div>

<!-- Content Row -->

<!-- <div class="row"></div> -->


<!-- Content Row -->
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
<div class="row">
  <div class="col-md-8">
    <div class="card shadow mb-4" id="personal">
      <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary clearfix">Personal Info <span title="Delete" class="float-right text-danger" style="cursor:pointer" role="button" data-toggle="modal" data-target="#deleteModal"><i class="fa fa-trash"></i></span></h6>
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
                <td><input class="form-control" name="name" type="text" value="<?php echo $name; ?>" required></td>
                <th>So, Do, Co</th>
                <td><input class="form-control" name="so" type="text" value="<?php echo $so; ?>" required></td>
              </tr>
              <tr>
                <th>Email</th>
                <td><input class="form-control" name="email" type="email" value="<?php echo $email; ?>" required></td>
                <th>Phone</th>
                <td><input class="form-control" name="phone" type="text" value="<?php echo $phone; ?>" required></td>
              </tr>
            </table>
        </div>
      </div>
    </div>


      <div class="row">
        <div class="col-md-12">
          <div class="card shadow mb-4">
            <div class="card-header">
              <h6 class="text-info m-0 font-weight-bold">Subscription</h6>
            </div>
            <div class="card-body">
              <table class="table">
                <tr>
                  <th>Type</th>
                  <td>
                    <select class="form-control" name="type" id="type" required>
                      <option value="">Select type</option>
                      <option value="print" <?php echo $type == 'print' ? 'selected' : ''; ?>>Print</option>
                      <option value="digital" <?php echo $type == 'digital' ? 'selected' : ''; ?>>Digital</option>
                  </select>
                </td>
                  <th>Duration</th>
                  <td>
                    <select class="form-control" name="duration" id="duration" required>
                        <option value="">Select duration</option>
                        <option value="year" <?php echo $duration == 'year' ? 'selected' : ''; ?>>Year</option>
                        <option value="month" <?php echo $duration == 'month' ? 'selected' : ''; ?>>Month</option>
                    </select>
                  </td>
                </tr>
                <tr>
                  <th>Period</th>
                  <td><input id="period" type="number" name="period" class="form-control" value="<?php echo $period; ?>" required></td>
                  <th>Date</th>
                  <td><input type="date" name="created_at" class="form-control" value="<?php echo date('Y-m-d',strtotime($created_at)); ?>"></td>
                </tr>
              </table>
            </div>
            <div class="card-footer"></div>
          </div>  
        </div>
        <?php
        if(!empty($promo)){

          $instName = "No data";
          $instPlace = "No data";
          $instPhone = "No data";

         $insts =  $db->query("SELECT * FROM institutions WHERE promo = '{$promo}'");
          while($row = mysqli_fetch_array($insts)){
              $instName = $row['name'];
              $instPlace = $row['place'];
              $instPhone = $row['phone'];
          }

          ?>
        <div class="col-md-6">
          <div class="card shadow mb-4 h-100">
            <div class="card-header">
              <h6 class="m-0 font-weight-bold text-warning">Promo code</h6>
            </div>
            <div class="card-body">
              <table class="table">
                <tr>
                  <th>Promo code</th>
                  <td><input type="text" class="form-control" name="promo" value="<?php echo $promo; ?>" required></td>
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
        <?php }else{ ?>

          <div class="col-md-6">
          <div class="card shadow mb-4 h-100">
            <div class="card-header">
              <h6 class="m-0 font-weight-bold text-info">Have a promo code</h6>
            </div>
            <div class="card-body d-flex justify-content-center" style="flex-direction: column;">
              <span class="text-center mb-2">Insert your promo code here</span>
              <input type="text" name="promo" class="form-control">
            </div>
          </div>
          </div>
        <?php }?>

        <div class="col-md-6">
          <div class="card shadow mb-4 h-100">
            <div class="card-header">
              <h6 class="m-0 font-weight-bold text-secondary">Save</h6>
            </div>
            <div class="card-body">
              <p>Make sure you have filled all fields. Editable values are compulsory.</p>
            </div>
            <div class="card-footer d-flex justify-content-between">
              <button class="btn btn-info" name="update" role="submit">Update</button>
              <a href="http://<?php echo $_SERVER['HTTP_HOST']; ?>/manage/subscribers.php" class="btn btn-secondary">Cancel</a>
          </div>
          </div>
        </div>
        <div class="clearfix"></div>
      </div>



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
            <td><input class="form-control" name="house" type="text" value="<?php echo $house; ?>" required></td>
          </tr>
          <tr>
            <th>Place</th>
            <td><input class="form-control" name="place" type="text" value="<?php echo $place; ?>" required></td>
          </tr>
          <tr>
            <th>District</th>
            <td><input class="form-control" name="district" type="text" value="<?php echo $district; ?>" required></td>
          </tr>
          <tr>
            <th>Post</th>
            <td><input class="form-control" name="post" type="text" value="<?php echo $post; ?>" required></td>
          </tr>
          <tr>
            <th>PIN</th>
            <td><input class="form-control" name="pincode" type="text" value="<?php echo $pincode; ?>" required></td>
          </tr>
          <tr>
            <th>RMS</th>
            <td><input class="form-control" name="rms" type="text" value="<?php echo $rms; ?>"></td>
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
                <td><select class="form-control" name="payment" id="payment" required><option value="">Select Status</option><option value="0" <?php echo $payment == '0' ? 'selected' : ''; ?>>Not payed</option><option value="1" <?php echo $payment == '1' ? 'selected' : ''; ?>>Payed</option></select></td>
              </tr>
              <tr>
                <th>Amount</th>
                <td><input class="form-control" id="totali" name="total" type="number" value="<?php echo $total; ?>" required></td>
              </tr>
              <tr>
                <th>Method</th>
                <td>
                  <select name="methods" id="methods" class="form-control" required>
                      <option value="">Select a method</option>
                      <option value="1" <?php echo $pmethod == 'direct' ? 'selected' : ''; ?>>Direct</option>
                      <option value="2" <?php echo $pmethod == 'google pay' ? 'selected' : ''; ?>>Google Pay</option>
                      <option value="3" <?php echo $pmethod == 'payu money' ? 'selected' : ''; ?>>Payu money</option>
                  </select>
                </td>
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
</form>

<!-- Subscriber delete confirmation Modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
          <div class="modal-content">
              <div class="modal-header">
              <h5 class="modal-title" id="promoModalLabel">Are sure?</h5>
              <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
              </div>
              <div class="modal-body">You are going to delete this subscriber. You cannot undo after deleted.<br>
              </div>
              <div class="modal-footer">
              <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

              <form action="http://<?php echo $_SERVER['HTTP_HOST']; ?>/manage/subscribers/delete.php" method="post">
                <input type="hidden" name="id" value="<?php echo $id; ?>">
                <input type="hidden" name="type" value="<?php echo $type; ?>">
                <button type="submit" role="submit" name="delete" class="btn btn-danger">Delete</button>
              </form>

              </div>
          </div>
          </div>
      </div>



<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>

<?php include('../includes/footer.php'); ?>

<script>
  $(function(){
    
    // total price calculator
    $('#period').on('change keyup', function(){
        var type = $('#type').val();
        var duration = $('#duration').val();
        var period = $(this).val();
        var total = $('#total');
        var price = 15;
        var totali = $('#totali');

        // console.log('Period changed');

        if($(this).val() >= 1){
            if(type == 'print'){
                if(duration == 'month' && period == 1){
                    price = 15;
                }else{
                    price = 10;
                }

                if(duration == 'year'){
                    price = 150;
                }
            }else{
                price = 10;
            }

            if(type == 'digital'){
                if(duration == 'month' && period == 1){
                    price = 10;
                }

                if(duration == 'year'){
                    price = 100;
                }
            }

            if(type == '' || duration == ''){
                price = 0;
                total.empty();
            }

            price = price * $(this).val();

            total.text(price);
            totali.val(price);
        }else{
            total.text(0);
        } 
        

    });

    $('#type').change(function(){
        var type = $(this).val();
        var duration = $('#duration').val();
        var period = $('#period').val();
        var price = 0;
        var total = $('#total');
        var totali = $('#totali');


        if(type !== '' && duration !== '' && period !== ''){
            if(type == 'print'){
                price = 15;

                if(duration == 'year'){
                    price = 150;
                }
            }else{
                price = 10;

                if(duration == 'year'){
                    price = 100;
                }
            }

            

            if(period >= 1){
                price = price * period;
            }else{
                price = 0;
            }

            total.text(price);
            totali.val(price);
            
        }else{
            total.text(0);
        }
    });

    $('#duration').change(function(){
        var duration = $(this).val();
        var type = $('#type').val();
        var period = $('#period').val();
        var price = 0;
        var total = $('#total');
        var totali = $('#totali');

        if(type !== '' || period !== ''){
            if(type == 'print'){
                price = 15;

                if(duration == 'year'){
                    price = 150;
                }
            }else{
                price = 10;

                if(duration == 'year'){
                    price = 100;
                }
            }

            

            if(period >= 1){
                price = price * period;
            }else{
                price = 0;
            }

            total.text(price);
            totali.val(price);
            
        }else{
            price = 0;
            total.text(price);
            totali.val(price);
        }

        if(duration == ''){
            price = 0;
            total.text(price);
            totali.val(price);
        }
    });
  });
</script>