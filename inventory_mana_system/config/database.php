<?php
    function connect_db(){
        $host = "localhost";
        $user = "root";
        $pass = "";
        $port = "3309";
        $db_name = "inventory_manager_system";
        $conn = mysql_connect($host, $user, $pass, $db_name, $port);
        return $conn;
    }
    $connection = connect_db();
    if($connection){
        echo "connect db successfull" ;
    }

?>