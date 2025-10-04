<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('../includes/db_conn.php');
	include('../includes/opmaak.php');
	
	$debug = 0;
	$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	//echo "start<br>";
	if (isset($_GET['artikel']))
	{
		$artikel=$_GET['artikel'];
		//echo "$artikel<br>";
		echo "<input type=\"image\" src=\"pictures/plus.jpg\" height=15px onclick=\"artikelToevoegen('$artikel')\">";
	}
?>