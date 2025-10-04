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
	if (isset($_GET['artikel']))
	{
		$artikelzoek=$_GET['artikel'];
		$artikelsnieuwnr=array();
		$artikelsnieuw=array();
		$aantal_artikelsterug=$_SESSION['Inlevering']['aantal_artikels'];
		$arr_artikelnr=$_SESSION['Inlevering']['artikelnr'];
		$arr_artikel=$_SESSION['Inlevering']['artikel'];
		$aantal=0;
		for ($x = 1; $x <= $aantal_artikelsterug; $x++) 
		{
			$artikelnr=$arr_artikelnr[$x];
			$artikel=$arr_artikel[$x];
			if ($artikelnr != $artikelzoek)
			{
				$aantal++;
				$artikelsnieuwnr[$aantal]=$artikelnr;
				$artikelsnieuw[$aantal]=$artikel;
			}
		}
		$_SESSION['Inlevering']['artikelnr']=$artikelsnieuwnr;
		$_SESSION['Inlevering']['artikel']=$artikelsnieuw;
		$_SESSION['Inlevering']['aantal_artikels']=$aantal;
		echo 1;
	}
?>