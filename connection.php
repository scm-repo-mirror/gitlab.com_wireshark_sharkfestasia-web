<?php 


function Connect()
{



 $dbpass = "Att1cuss@Att1cuss@";
 $dbconn = new SQLite3($_SERVER['DOCUMENT_ROOT'] . "/../sqlite/sf18asia-speakers.db";);


 return $dbconn;
}

?>