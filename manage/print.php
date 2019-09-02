
<?php include('includes/head.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0-11/css/all.min.css">
<link rel="stylesheet" href="style.css">
<title>Active subscribers</title>
<style>
    .bordered{
        padding: 10px;
        border: 1px solid #444;
        margin: 5px;
    }
    p{
        margin: 0;
    }
</style>
</head>
<body>
    <div class="container">
        <div class="row">
            <?php
                $subscribers = Subscriber::allPrtSubscribers();
                foreach($subscribers as $subscriber){
                    echo '<div class="col-xs-3">
                    <div class="bordered mb-4">
                        <p>
                        '.$subscriber->name.'<br>
                        '.$subscriber->so.'<br>
                        '.$subscriber->house.'<br>
                        '.$subscriber->place.'<br>
                        '.$subscriber->rms.'(RMS)<br>
                        '.$subscriber->district.'<br>
                        '.$subscriber->post.', '.$subscriber->pincode.'
                        </p>
                    </div>
                </div>';
                }
            ?>
        </div>
    </div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js"></script>
</body>
</html>