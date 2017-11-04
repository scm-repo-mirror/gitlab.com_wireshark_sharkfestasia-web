<?php

function Connect()
{
 $dbhost = "../sqlite";
 $dbuser = "";
 $dbpass = "******";
 $dbname = "sf18asiaspeakers";

 $conn = new SQLite3( $dbuser, $dbpass, $dbname) or die($conn->connect_error);

 return $conn;
}
 
?>