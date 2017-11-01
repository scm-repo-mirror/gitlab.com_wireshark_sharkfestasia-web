<?php

function Connect()
{
 $dbhost = "../sqlite";
 $dbuser = "";
 $dbpass = "Att1cuss@Att1cuss@";
 $dbname = "sf18us-speakers";

 $conn = new mysqli($dbhost, $dbuser, $dbpass, $dbname) or die($conn->connect_error);

 return $conn;
}
 
?>