<?php

function Connect()
{
 $dbhost = "localhost:8889";
 $dbuser = "root";
 $dbpass = "root";
 $dbname = "sf18us_speakers";

 $conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname) or die($conn->connect_error);

 return $conn;
}
 
?>