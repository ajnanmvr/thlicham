<?php include('includes/head.php'); ?>

<?php include('includes/sidebar.php'); ?>

<?php include('includes/topnav.php'); ?>

<?php

$msg;

  // all issues
  $issues = Issue::all();

  // subscribers active list
  $subscribers = Subscriber::activePrntSubs();


    // dispatch grp

    if(isset($_POST['dispatch_grp'])){
      $issue = $_POST['issue'];

      foreach($subscribers as $subscriber){
        $id = $subscriber->subscriber_id;
        if(Subscription::dispatch($id)){
         
        }else{
          $msg = "Dispatch success";
        }

        if(Subscription::dispatchLog($id, $issue, 'group')){
          
        }else{
          // echo "dispatch log failed";
          $msg = 'Dispatched';
        }
      }
    }

    // personal dispatch
    if(isset($_POST['dispatch'])){
      $issue = $_POST['issue'];

      if(Subscription::dispatch($_POST['subscriber'])){
        
      }else{
        $msg = "Dispatch success";
      }
      if(Subscription::dispatchLog($_POST['subscriber'], $issue, 'personal')){

      }else{
        echo "dispatch log failed";
      }
    }

    // Get dispatch log
    $logs = Subscription::getDispatchLog();


    
?>

<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">Dispatch</h1>
</div>

<!-- Content Row -->

<!-- <div class="row"></div> -->

<!-- Content Row -->

<div class="row">
  <div class="col-md-6">
    <div class="card shadow mb-4">
      <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Batch process</h6>
      </div>
      <div class="card-body">
        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
          <div class="form-group">
            <b>Dispatch:</b> Every active subscribers
          </div>
          <div class="form-group">
            <label for="issue">Select Issue</label>
            <select name="issue" id="issue" class="form-control" required>
              <option value="" selected>Select Issue</option>
              <?php
                foreach($issues as $issue){
                  echo '<option value="'.$issue->id.'">'.$issue->month.' '.$issue->year.'</option>';
                }
              ?>
            </select>
          </div>
          <div class="form-group">
            <input type="submit" value="Dispatch now" class="btn btn-primary" name="dispatch_grp">
          </div>
        </form>
      </div>
      <div class="card-footer text-right">
          <i class="fa fa-clock fa-fw"></i> <?php echo isset($msg) ? $msg : 'Not dispatched yet'; ?>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card shadow mb-4">
        <div class="card-header">
          <h6 class="m-0 font-weight-bold text-secondary">Personal dispatch</h6>
        </div>
        <div class="card-body">
          <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
            <div class="form-group">
              <label for="issue">Issue</label>
              <select name="issue" id="issue" class="form-control" required>
                <option value="" selected>Select Issue</option>
                <?php
                foreach($issues as $issue){
                  echo '<option value="'.$issue->id.'">'.$issue->month.' '.$issue->year.'</option>';
                }
              ?>
              </select>
            </div>
            <div class="form-group">
              <label for="subscriber">Subscriber</label>
              <select name="subscriber" id="subscriber" class="form-control" required>
                <?php 
                  if(count($subscribers) >= 1){
                    echo '<option value="" selected>Select subscriber</option>';
                    foreach($subscribers as $subscriber){
                      echo '<option value="'.$subscriber->subscriber_id.'">'.$subscriber->name.'</option>';
                    }
                  }else{
                    echo '<option value="" selected>No subscriber found</option>';
                  }
                ?>
              </select>
            </div>
              <div class="form-group">
                <input type="submit" value="Dispatch" class="btn btn-secondary" name="dispatch">
            </div>
          </form>
        </div>
      </div>
  </div>
  <div class="clearfix"></div>
</div>


<!-- Dispatch history -->
<div class="row">
  <div class="col-md-12">
    <div class="card shadow mb-4">
      <div class="card-header">
        <h6 class="m-0 font-weight-bold text-info">History</h6>
      </div>
      <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Issue</th>
                  <th>Type</th>
                  <th>Subscriber</th>
                  <th>Date</th>
                  <th></th>
                </tr>
              </thead>
              <tfoot>
                <tr>
                    <th>#</th>
                    <th>Issue</th>
                    <th>Type</th>
                    <th>Subscriber</th>
                    <th>Date</th>
                    <th></th>
                  </tr>
              </tfoot>
              <tbody>
                <?php
                  $i =1;
                  foreach($logs as $log){
                    $subscriber = Subscriber::findById($log['subscriber_id']);
                    foreach($subscriber as $sub){
                      $name = $sub->name;
                    }

                    $issue = Issue::findById($log['issue_id']);
                    // print_r($subscriber);
                    echo '<tr>
                    <td>'.$i.'</td>
                    <td>'.$issue->month.' '.$issue->year.'</td>
                    <td>'.ucfirst($log['type']).'</td>
                    <td>'.$name.'</td>
                    <td>'.date('Y-m-d', strtotime($log['date'])).'</td>
                    <td width="100" class="text-center">'.($log['type'] == 'personal' ? '<a href="subscribers/view.php?id='.$log['subscriber_id'].'" class="btn btn-default text-primary" title="View"><i class="fa fa-eye"></i></a>' : '').'</td>
                  </tr>';

                  $i++;
                  }

                  $grp = $db->query("SELECT DISTINCT issue_id, date FROM dispatch_history WHERE type='group'");
                  $i =1;
                  foreach($grp as $gr){
                    $issueId = $gr['issue_id'];
                    $subCount = $db->query("SELECT COUNT(*) as total FROM dispatch_history WHERE issue_id = {$issueId} AND type='group'");
                    foreach($subCount as $count){
                      $count = $count['total'];
                    }

                    $issueGrp = Issue::findById($gr['issue_id']);
                    echo '<tr>
                    <td>'.$i.'</td>
                    <td>'.$issueGrp->month.' '.$issueGrp->year.'</td>
                    <td>Group</td>
                    <td>'.$count.'</td>
                    <td>'.date('Y-m-d', strtotime($gr['date'])).'</td>
                    <td></td>
                  </tr>';

                  $i++;
                  }

                ?>
                
              </tbody>
            </table>
          </div>
      </div>
    </div>
  </div>
</div>

<!-- Content Row -->


</div>
<!-- /.container-fluid -->

</div>

<?php include('includes/footer.php'); ?>
<script>
$(document).ready(function() {
  $('#dataTable').DataTable();
});
</script>