<?php
require_once('init.php');

$pincodes = Pincode::allPincodes();
echo '{"suggestions": [';
foreach($pincodes as $pincode){
    echo '"'. $pincode->pincode .'",';
    
}
echo ']}';

?>