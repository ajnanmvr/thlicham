<?php

require_once('config.php');

class Database {

    public $connection;

    function __construct()
    {
        $this->connect();
    }

    public function connect(){
        $this->connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if($this->connection->errno){
            die('Connection Failed'. $this->connection->connect_error);
        }
    }

    public function query($sql){
        $result = $this->connection->query($sql);
        $this->confirmQuery($result);
        return $result;
    }

    private function confirmQuery($result){
        if(!$result){
            die("Query failed. ". $this->connection->error);
        }
    }

    public function escapeString($string){
        $escaped = $this->connection->real_escape_string($string);
        return $escaped;
    }

    public function inserted_id(){
        return mysqli_insert_id($this->connection);
    }
}

$db = new Database();

?>