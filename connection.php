<?php 


function Connect()
{

$dh = dir($_SERVER['DOCUMENT_ROOT']);
while ( $file = read($dh))
{
	echo $file."<br />";
}
close($dh);

 $dbpass = "Att1cuss@Att1cuss@";
 $dbconn = new SQLite3($_SERVER['DOCUMENT_ROOT'] . "../sqlite/sf18asiaspeakers.db";);


 return $dbconn;
}

?>