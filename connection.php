<?php 


function Connect()
{



 $dbpass = "Att1cuss@Att1cuss@";
 $dbconn = new SQLite3($_SERVER['DOCUMENT_ROOT'] . "/../sf18asiaspeakers.db";);


 return $dbconn;
}

?>