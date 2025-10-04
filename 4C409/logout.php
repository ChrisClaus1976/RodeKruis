<?php
	session_name('RKUitleendienst');
	session_start();
	date_default_timezone_set('Europe/Brussels');
	include('includes/db_conn.php');
	$consultnr=$_SESSION['ConsulentNr'];
	$datum=date('Y-m-d');
	$tijd=date('H:i:s', time());
	$querylog = "INSERT into tbl_log 
				(LogDatum, LogTijd, LogConsulent, LogActie) 
				values ('$datum', \"$tijd\", \"$consultnr\", \"Afmelden\")";
	if (mysqli_query($link, $querylog))
	{
		//echo "insert in LOG=OK.<br>";
	}
	else
	{
		echo "Error schrijven in log.".mysqli_error($link)."<br>";
		echo $querylog."<br>";
	}	
	$_SESSION = array();

	//var_dump($_SESSION);
	header("Location: ./");
?>