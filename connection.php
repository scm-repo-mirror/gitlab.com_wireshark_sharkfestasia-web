<?php


function Connect()
{

 $dbpass = "Att1cuss@Att1cuss@";
 $dbconn = new SQLite3('sqlite/sf18asia-speakers.db');

 return $dbconn;
}

?>