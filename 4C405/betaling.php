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
		function betaling_tonen()
		{
			var xhttp = new XMLHttpRequest();
			startdatum=document.getElementById('txtStartdatum').value;
			einddatum=document.getElementById('txtEinddatum').value;
			betaalmethode=encodeURIComponent(document.getElementById('selBetaalmethode').value);
			document.getElementById("divBetalingen").innerHTML = 'Even geduld, het overzicht wordt opgevraagd ...';
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divBetalingen").innerHTML = xhttp.responseText;
				}
			};
			
			xhttp.open("GET", "ajax/betaling_tonen.php?startdatum=" + startdatum + "&einddatum=" + einddatum + "&betaalmethode=" + betaalmethode, true);
			xhttp.send();
		}	

		function alles_tonen()
		{
			var today = new Date();
			var dd = String(today.getDate()).padStart(2, '0');
			var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!
			var yyyy = today.getFullYear();

			//einddatum = yyyy + '-' + mm + "-" + dd;
			einddatum = yyyy + '-12-31';
			document.getElementById('txtStartdatum').value=null;
			document.getElementById('txtEinddatum').value=einddatum;
			betaling_tonen();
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
			betaling_tonen();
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
			betaling_tonen();
		}
		
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Betalingen', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
		{
			if ($_SESSION['ConsulentRecht']>="5")
			{
				$newdate = date("Y-m-d", strtotime("-2 months"));
				echo "Van: <input id=\"txtStartdatum\" value=\"$newdate\" size=\"10\" type=\"date\";\" onkeyup=\"betaling_tonen();\">";
				echo "&nbsp&nbsp&nbsp";
				echo "Tot: <input id=\"txtEinddatum\" value=\"$datum\" size=\"10\" type=\"date\";\" onkeyup=\"betaling_tonen();\">";
				
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"betaling_tonen()\" value=\"Betalingen tonen\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"huidigjaar_tonen()\" value=\"Huidig jaar tonen\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"vorigjaar_tonen()\" value=\"Vorig jaar tonen\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"alles_tonen()\" value=\"Alles tonen\">";
				echo "<br>";
				//betaalmethoden ophalen
				echo "Betaalmethode: <select id=\"selBetaalmethode\" onChange=\"betaling_tonen();\">";
				echo "<option value=\"\"></option>";
				$query  = "select * from tbl_betaalmethode WHERE BetaalmethodeInGebruik='J' ORDER BY BetaalmethodeNr";
				$result = mysqli_query($link, $query);
				while($row = mysqli_fetch_assoc($result))
				{
					$BetaalmethodeNr=$row['BetaalmethodeNr'];
					$Betaalmethode=$row['Betaalmethode'];
					echo "<option value=\"$BetaalmethodeNr\">$Betaalmethode</option>";
				}
				echo "</select>";
				echo "<div id=\"divBetalingen\"></div>";
				echo "<script>betaling_tonen()</script>";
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