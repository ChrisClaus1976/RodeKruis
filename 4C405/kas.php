<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('includes/db_conn.php');
	include('includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');

?>

<html>
<head>
	<meta charset="UTF-8">
	<script type="text/javascript">			
		function kassa_tonen()
		{
			var xhttp = new XMLHttpRequest();
			startdatum=document.getElementById('txtStartdatum').value;
			einddatum=document.getElementById('txtEinddatum').value;
			document.getElementById("divKassa").innerHTML = 'Even geduld, het overzicht wordt opgevraagd ...';
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divKassa").innerHTML = xhttp.responseText;
				}
			};
			
			xhttp.open("GET", "ajax/kassa_tonen.php?startdatum=" + startdatum + "&einddatum=" + einddatum, true);
			xhttp.send();
		}		
		
		function excel_export()
		{
			//alert("1");
			var xhttp = new XMLHttpRequest();
			startdatum=document.getElementById('txtStartdatum').value;
			einddatum=document.getElementById('txtEinddatum').value;
						
			location.href = "excel/kasverslag.php?startdatum=" + startdatum + "&einddatum=" + einddatum;
		}	
		
		function alles_tonen()
		{
			var today = new Date();
			var dd = String(today.getDate()).padStart(2, '0');
			var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
			var yyyy = today.getFullYear();

			//today = dd + '/' + mm + '/' + yyyy;
			einddatum = yyyy + '-12-31';
			document.getElementById('txtStartdatum').value=null;
			document.getElementById('txtEinddatum').value=einddatum;
			kassa_tonen();
		}
		
		function huidigjaar_tonen()
		{
			var today = new Date();
			var dd = String(today.getDate()).padStart(2, '0');
			var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
			var yyyy = today.getFullYear();

			//today = dd + '/' + mm + '/' + yyyy;
			startdatum = yyyy + '-01-01';
			einddatum = yyyy + '-12-31';
			//document.getElementById("divBetaling").innerHTML = startdatum;
			document.getElementById('txtStartdatum').value=startdatum;
			document.getElementById('txtEinddatum').value=einddatum;
			kassa_tonen();
		}
		
		function vorigjaar_tonen()
		{
			var today = new Date();
			var dd = String(today.getDate()).padStart(2, '0');
			var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
			var yyyy = today.getFullYear();
			vorig_yyyy = yyyy -1;
			//today = dd + '/' + mm + '/' + yyyy;
			startdatum = vorig_yyyy + '-01-01';
			einddatum = vorig_yyyy + '-12-31';
			
			//document.getElementById("divBetaling").innerHTML = startdatum;
			document.getElementById('txtStartdatum').value=startdatum;
			document.getElementById('txtEinddatum').value=einddatum;
			kassa_tonen();
		}
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Kas', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
		{
			//kasbedrag bepalen
			$query  = "select sum(BedragIn) as TotBedragIn from tbl_betaling WHERE Betaalmethode=1";
			$result = mysqli_query($link, $query);
			while($rowbetaling = mysqli_fetch_assoc($result))
			{
				$TotBedragIn = $rowbetaling['TotBedragIn'];
			}
			$query  = "select sum(BedragUit) as TotBedragUit from tbl_betaling WHERE Betaalmethode=1";
			$result = mysqli_query($link, $query);
			while($rowbetaling = mysqli_fetch_assoc($result))
			{
				$TotBedragUit = $rowbetaling['TotBedragUit'];
			}
			
			$kasbedrag=$TotBedragIn-$TotBedragUit;
			//echo "Bedrag in: $TotBedragIn - Bedrag uit: $TotBedragUit<br>";
			echo "<br><br>Bedrag in kassa: ".number_format($kasbedrag,2,",","")." €<br><br><br>";
			
			
			if ($_SESSION['ConsulentRecht']>="6")
			{
				$newdate = date("Y-m-d", strtotime("-2 months"));
				echo "Van: <input id=\"txtStartdatum\" value=\"$newdate\" size=\"10\" type=\"date\";\" onkeyup=\"kassa_tonen();\">";
				echo "&nbsp&nbsp&nbspTot: <input id=\"txtEinddatum\" value=\"$datum\" size=\"10\" type=\"date\";\" onkeyup=\"kassa_tonen();\">";
				
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"kassa_tonen()\" value=\"Kassa tonen\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"huidigjaar_tonen()\" value=\"Huidig jaar tonen\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"vorigjaar_tonen()\" value=\"Vorig jaar tonen\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"alles_tonen()\" value=\"Alles tonen\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"excel_export()\" value=\"Export excel\">";
				echo "<br>";
				echo "<div id=\"divKassa\"></div>";
				echo "<script>kassa_tonen()</script>";
			}
						
			echo "<div id=\"divBetaling\"></div>";
		}
		else
		{
			header("Location: ./");
		}
	}
	else
	{
		header("Location: ./");
	}
	if ($debug==1)
	{
		var_dump($_SESSION);
	}
	eind_tabel();

?>