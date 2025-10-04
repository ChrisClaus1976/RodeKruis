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
	//echo "start<br>";
	if (isset($_GET['artikel']))
	{
		$artikelzoek=$_GET['artikel'];
		$artikelsnieuw=array();
		$artikels=$_SESSION['Uitlening']['artikels'];
		foreach ($artikels as $artikel)
		{
			if ($artikel != $artikelzoek)
			{
				$artikelsnieuw[]=$artikel;
			}
		}
		$_SESSION['Uitlening']['artikels']=$artikelsnieuw;
		$_SESSION['Uitlening']['vervoeraanrekenen']='';
		$ontlener=$_SESSION['Uitlening']['ontlener'];
		echo "$ontlener";
	}
?>