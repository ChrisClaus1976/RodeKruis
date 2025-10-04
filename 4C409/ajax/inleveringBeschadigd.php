<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('../includes/db_conn.php');
	include('../includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	if ($debug==1)
	{
		echo "start<br>";
	}
	if (isset($_GET['beschadigd']))
	{
		$beschadigd=$_GET['beschadigd'];
		
		$_SESSION['Inlevering']['beschadigd']=$beschadigd;
		echo 1;
	}
?>