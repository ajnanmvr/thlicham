<?php

class Pincode extends Model{
    public $id;
    public $office_name;
    public $pincode;
    public $district;
    public $rms;
    public $created_at;
    public $updated_at;

   protected static $db_table = "pincodes";
   protected static $db_table_fields = array('office_name', 'pincode', 'district', 'rms', 'created_at', 'updated_at');


    
} // end of class Pincode



?>