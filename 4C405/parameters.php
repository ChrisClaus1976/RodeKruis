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
				
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Parameters', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="10")
		{
			$query  = "select * from tbl_afdeling ";
			$result = mysqli_query($link, $query);
			echo "<h2><b>Afdelingsgegevens<b></h2>";
			?>
			<table id="tbl_afdeling" class="tblzonderlijnenlinks">
			<?php
			while($row = mysqli_fetch_assoc($result))
			{
				$AfdelingNaam=$row['AfdelingNaam'];
				$Logo=$row['Logo'];
				$AfdelingStraat=$row['AfdelingStraat'];
				$AfdelingPostcode=$row['AfdelingPostcode'];
				$AfdelingGemeente=$row['AfdelingGemeente'];
				$AfdelingTelefoon=$row['AfdelingTelefoon'];
				$AfdelingReknr=$row['AfdelingReknr'];
				$AfdelingBIC=$row['AfdelingBIC'];
								
				
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\" width=200><img src=\"$Logo\" width=\"150px\" border=\"0\";\"></td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Afdelingsnaam:</td><td class=\"tblzonderlijnenlinks\">$AfdelingNaam</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Straat:</td><td class=\"tblzonderlijnenlinks\">$AfdelingStraat</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Gemeente:</td><td class=\"tblzonderlijnenlinks\">$AfdelingPostcode $AfdelingGemeente</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Telefoon:</td><td class=\"tblzonderlijnenlinks\">$AfdelingTelefoon</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Rekeningnr:</td><td class=\"tblzonderlijnenlinks\">$AfdelingReknr</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">BIC:</td><td class=\"tblzonderlijnenlinks\">$AfdelingBIC</td></tr>";
			}
			echo "</table>";
			
			
			$query  = "select * from tbl_parameter";
			echo "<h2><b>Parameters<b></h2>";
			?>
			<table id="tbl_parameter" class="tblzonderlijnenlinks">

			<?php
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$PeriodeHuur=$row['PeriodeHuur'];
				$AantalAfdrukken=$row['AantalAfdrukken'];
				$GiftKortingWaarborg=$row['GiftKortingWaarborg'];
				$GiftKortingHuur=$row['GiftKortingHuur'];
				$GiftKortingVervoer=$row['GiftKortingVervoer'];
				$VrijwilligerKortingWaarborg=$row['VrijwilligerKortingWaarborg'];
				$VrijwilligerKortingHuur=$row['VrijwilligerKortingHuur'];
				$VrijwilligerKortingVervoer=$row['VrijwilligerKortingVervoer'];
				$PrijsVervoer=$row['PrijsVervoer'];
				$PrijsKmVervoer=$row['PrijsKmVervoer'];
								
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\" width=200>Standaard periode huur:</td><td class=\"tblzonderlijnenrechts\">$PeriodeHuur</td></tr>";
				/*echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Aantal afdrukken:</td><td class=\"tblzonderlijnenrechts\">$AantalAfdrukken</td></tr>";*/
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Prijs vervoer (enkel):</td><td class=\"tblzonderlijnenrechts\">".number_format($PrijsVervoer,2,",","")." €</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Prijs km vervoer (enkel):</td><td class=\"tblzonderlijnenrechts\">".number_format($PrijsKmVervoer,2,",","")." €</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\"><td colspan=2><hr></td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Korting waarborg gift:</td><td class=\"tblzonderlijnenrechts\">".number_format($GiftKortingWaarborg,2,",","")." %</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Korting huur gift:</td><td class=\"tblzonderlijnenrechts\">".number_format($GiftKortingHuur,2,",","")." %</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Korting vervoer gift:</td><td class=\"tblzonderlijnenrechts\">".number_format($GiftKortingVervoer,2,",","")." %</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\"><td colspan=2><hr></td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Korting waarborg vrijwilliger:</td><td class=\"tblzonderlijnenrechts\">".number_format($VrijwilligerKortingWaarborg,2,",","")." %</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Korting huur vrijwilliger:</td><td class=\"tblzonderlijnenrechts\">".number_format($VrijwilligerKortingHuur,2,",","")." %</td></tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Korting vervoer vrijwilliger:</td><td class=\"tblzonderlijnenrechts\">".number_format($VrijwilligerKortingVervoer,2,",","")." %</td></tr>";
				
			}
			echo "</table>";
			$htmlVoorwaarden ='<h1><b>Voorwaarden</b></h1><ul>';
			$query = "select * from tbl_voorwaarden WHERE VoorwaardeInGebruik=1 ORDER BY VoorwaardeVolgnr";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$Voorwaarde=$row['Voorwaarde'];
				$htmlVoorwaarden = $htmlVoorwaarden.'<li>'.$Voorwaarde.'<br><br></li>';
			}
			$htmlVoorwaarden = $htmlVoorwaarden.'</ul>';

			$htmlVoorwaardenvoettekst = 'Alle prijzen zijn inclusief BTW.';
			
			echo "$htmlVoorwaarden<br>$htmlVoorwaardenvoettekst";
			
			echo "<div id=\"divParameters\"></div>";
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
