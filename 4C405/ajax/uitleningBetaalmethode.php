<?php
	session_name("RKUitleendienst");
	session_start();
	
	$debug = 0;
	$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	//echo "start<br>";
	
	if (isset($_GET['betaalmethode']))
	{
		$betaalmethode=$_GET['betaalmethode'];
		$totaal=$_SESSION['Uitlening']['totaal'];
		include('../includes/db_conn.php');
		$querybetaalmethode  = "select * from tbl_betaalmethode WHERE BetaalmethodeNr=$betaalmethode";
		$resultbetaalmethode = mysqli_query($link, $querybetaalmethode);
		
		while($rowbetaalmethode = mysqli_fetch_assoc($resultbetaalmethode))
		{
			$Betaalmethode=$rowbetaalmethode['Betaalmethode'];
			$BetaalmethodeKas=$rowbetaalmethode['BetaalmethodeKas'];
			$BetaalmethodeBank=$rowbetaalmethode['BetaalmethodeBank'];
		}
		echo "Totaal te betalen: ".number_format($totaal,2,",","")." € via $Betaalmethode<br>";
		echo "<input id=\"txtTotaal\" value=\"$totaal\" size=\"10\" type=\"hidden\";\" >";
		if ($BetaalmethodeKas=="J" && $BetaalmethodeBank=="N")
		{
			echo "Cash betaald: <input id=\"txtBetalingCash\" value=\"\" size=\"10\" type=\"text\";\"  onkeyup=\"bedrag_berekenen();\">";
			echo "<div id=\"divBedrag\"></div>";
			echo "<input id=\"txtBetalingOverschrijving\" value=\"0\" size=\"10\" type=\"hidden\";\" >";
		}
		if ($BetaalmethodeKas=="N" && $BetaalmethodeBank=="J")
		{
			echo "<input id=\"txtBetalingCash\" value=\"0\" size=\"10\" type=\"hidden\";\" >";	
			echo "<input id=\"txtBetalingOverschrijving\" value=\"$totaal\" size=\"10\" type=\"hidden\";\" >";
		}
		echo "<br><br><input type=\"button\" onclick=\"uitleningOpslaan()\" value=\"Bon opslaan en afdrukken\">";
	}
	
?>

