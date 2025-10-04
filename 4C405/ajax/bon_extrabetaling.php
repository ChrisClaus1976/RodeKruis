<?php
	session_name("RKUitleendienst");
	session_start();
	error_reporting(E_ALL); 
	ini_set('display_errors', '1'); 
	//includen van php-bestanden
	include('../includes/db_conn.php');
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	if (isset($_GET['bonnr']))
	{
		$bonnr=$_GET['bonnr'];
		//bongegevens
		$querybon  = "select * from tbl_bon WHERE BonNr=$bonnr ";
		$resultbon = mysqli_query($link, $querybon);
		while($rowbon = mysqli_fetch_assoc($resultbon))
		{
			$kortingwaarborg=$rowbon['BonKortingWaarborg'];
			$kortingvervoer=$rowbon['BonKortingVervoer'];
			$kortinghuur=$rowbon['BonKortingHuur'];
			$vervoerkost=$rowbon['BonVervoerkost'];
			$BonKortingReden=$rowbon['BonKortingReden'];
			$BonWaarborg=$rowbon['BonWaarborg'];
			$BonHuur=$rowbon['BonHuur'];
			$BonVerkoop=$rowbon['BonVerkoop'];
			$BonVervoerAanrekenen=$rowbon['BonVervoerAanrekenen'];
			$PrijsVervoer=$rowbon['PrijsVervoer'];
			$PrijsKmVervoer=$rowbon['PrijsKmVervoer'];
			$KmAantal=$rowbon['KmAantal'];
			if ($BonVervoerAanrekenen=="J")
			{
				$tot_vervoer=$vervoerkost;
			}
			else
			{
				$tot_vervoer=0;
			}
			
		}

		//betalingen opzoeken
		$TotWaarborgIn=0;
		$TotHuurIn=0;
		$TotVerkoopIn=0;
		$TotVervoerIn=0;
		$TotSchadeIn=0;
		$TotGift=0;
		$TotWaarborgUit=0;
		$querybetaling  = "select * from tbl_betaling WHERE BonNr='".$bonnr."' ORDER BY Datum, BetalingNr";
		$resultbetaling = mysqli_query($link, $querybetaling);
		while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
		{
			$Datum=$rowbetaling['Datum'];
			$BetalingNr=$rowbetaling['BetalingNr'];
			$Betaalmethode=$rowbetaling['Betaalmethode'];
			$BedragIn=$rowbetaling['BedragIn'];
			$BedragUit=$rowbetaling['BedragUit'];
			$WaarborgIn=$rowbetaling['WaarborgIn'];
			$WaarborgUit=$rowbetaling['WaarborgUit'];
			$HuurIn=$rowbetaling['HuurIn'];
			$VerkoopIn=$rowbetaling['VerkoopIn'];
			$VervoerIn=$rowbetaling['VervoerIn'];
			$SchadeIn=$rowbetaling['SchadeIn'];
			$Gift=$rowbetaling['Gift'];
			$TeWeinig=$rowbetaling['TeWeinig'];
			
			$TotWaarborgIn = $TotWaarborgIn + $WaarborgIn;
			$TotHuurIn = $TotHuurIn + $HuurIn;
			$TotVerkoopIn = $TotVerkoopIn + $VerkoopIn;
			$TotVervoerIn = $TotVervoerIn + $VervoerIn;
			$TotSchadeIn = $TotSchadeIn + $SchadeIn;
			$TotGift = $TotGift + $Gift;
			$TotWaarborgUit= $TotWaarborgUit + $WaarborgUit;
		}
		//Te betalen berekenen
		$tot_waarborg=0;
		$tot_huur=0;
		$tot_verkoop=0;
		$totaal_huur=0;
					
		$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' ORDER BY LijnNr";
		$resultbonlijn = mysqli_query($link, $querybonlijn);
		while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
		{
			$ArtikelNr=$rowbonlijn['ArtikelNr'];
			$ArtikelDatumTerug=$rowbonlijn['DatumInlevering'];
			$Waarborg=$rowbonlijn['WaarborgPrijs'];
			$Huur=$rowbonlijn['HuurPrijs'];
			$Verkoop=$rowbonlijn['VerkoopPrijs'];
			$DatumInlevering=$rowbonlijn['DatumInlevering'];
			$tot_waarborg=$tot_waarborg + $Waarborg;
			$tot_huur=$tot_huur + $Huur;
			$tot_verkoop=$tot_verkoop + $Verkoop;
		}
		
		if ($kortingwaarborg>0 || $kortinghuur>0)
		{
			$kortingwaarborgbedrag= $tot_waarborg * $kortingwaarborg / 100;
			$tot_waarborg = $tot_waarborg - $kortingwaarborgbedrag; 
			$kortinghuurbedrag= $tot_huur * $kortinghuur / 100;
			$tot_huur = $tot_huur - $kortinghuurbedrag; 
			$kortingtotaalhuurbedrag = $totaal_huur * $kortinghuur / 100;
			$totaal_huur = $totaal_huur - $kortingtotaalhuurbedrag; 
		}
		//echo "tot_waarborg: $tot_waarborg<br>tot_huur: $tot_huur<br>tot_verkoop: $tot_verkoop<br>tot_vervoer: $tot_vervoer<br>";
		//echo "betaald:<br>waarborg: $TotWaarborgIn<br>huur: $TotHuurIn<br>verkoop: $TotVerkoopIn<br>vervoer: $TotVervoerIn<br>";
		$openwaarborg=$tot_waarborg-$TotWaarborgIn;
		$openhuur=$tot_huur-$TotHuurIn;
		$openverkoop=$tot_verkoop-$TotVerkoopIn;
		$openvervoer=$tot_vervoer-$TotVervoerIn;
		echo "<h3>Betaling:</h3>";
		?>
			<table id="tbl_betaling" class="tblzonderlijnenlinks">

			<?php
		echo "<tr  class=\"tblzonderlijnenlinks\">";
		echo "<td  class=\"tblzonderlijnenlinks\" width=175>Datum:</td><td  class=\"tblzonderlijnenlinks\"><input id=\"txtDatum\" value=\"$datum\" size=\"50\" type=\"date\";\"></td>";
		echo "</tr>";
		echo "<tr  class=\"tblzonderlijnenlinks\">";
		echo "<td  class=\"tblzonderlijnenlinks\">Bedrag:</td><td  class=\"tblzonderlijnenlinks\"><input id=\"txtBedrag\" value=\"\" size=\"20\" type=\"text\";\" autofocus  onkeyup=\"bedrag_berekenen('$openwaarborg', '$openhuur', '$openverkoop', '$openvervoer');\"></td>";
		echo "<td colspan=2>Geef totaal betaald bedrag in</td>";
		echo "</tr>";
		
		echo "<tr  class=\"tblzonderlijnenlinks\">";
		echo "<td  class=\"tblzonderlijnenlinks\"></td>";
		?>
			
				<th  class="tblmetlijnenlinks" width=100></th>
				<th  class="tblmetlijnenrechts" width=100>Openstaand</th>
				<th  class="tblmetlijnenrechts" width=100>Betaald bedrag</th>
			<?php
			
			echo "<tr  class=\"tblmetlijnenlinks\">";
			echo "<td  class=\"tblzonderlijnenlinks\"></td>";
			echo "<td class=\"tblmetlijnenlinks\">Waarborg</td><td class=\"tblmetlijnenrechts\">".number_format($openwaarborg,2,",","")." €</td><td class=\"tblmetlijnenlinks\">";
			if ($openwaarborg==0)
			{
				echo "<input id=\"txtWaarborg\" value=\"\" size=\"10\" type=\"textklein\";\" readonly>";
			}
			else
			{
				echo "<input id=\"txtWaarborg\" value=\"\" size=\"10\" type=\"textklein\";\">";
			}
			echo "</td>";	
			echo "</tr>";
			echo "<tr  class=\"tblmetlijnenlinks\">";
			echo "<td  class=\"tblzonderlijnenlinks\"></td>";
			echo "<td class=\"tblmetlijnenlinks\">Huur</td><td class=\"tblmetlijnenrechts\">".number_format($openhuur,2,",","")." €</td><td class=\"tblmetlijnenlinks\">";
			if ($openhuur==0)
			{
				echo "<input id=\"txtHuur\" value=\"\" size=\"10\" type=\"textklein\";\" readonly>";
			}
			else
			{
				echo "<input id=\"txtHuur\" value=\"\" size=\"10\" type=\"textklein\";\">";
			}
			echo "</td>";	
			echo "</tr>";
			echo "<tr  class=\"tblmetlijnenlinks\">";
			echo "<td  class=\"tblzonderlijnenlinks\"></td>";
			echo "<td class=\"tblmetlijnenlinks\">Verkoop</td><td class=\"tblmetlijnenrechts\">".number_format($openverkoop,2,",","")." €</td><td class=\"tblmetlijnenlinks\">";
			if ($openverkoop==0)
			{
				echo "<input id=\"txtVerkoop\" value=\"\" size=\"10\" type=\"textklein\";\" readonly>";
			}
			else
			{
				echo "<input id=\"txtVerkoop\" value=\"\" size=\"10\" type=\"textklein\";\">";
			}
			echo "</td>";	
			echo "</tr>";
			echo "<tr  class=\"tblmetlijnenlinks\">";
			echo "<td  class=\"tblzonderlijnenlinks\"></td>";
			echo "<td class=\"tblmetlijnenlinks\">Vervoer</td><td class=\"tblmetlijnenrechts\">".number_format($openvervoer,2,",","")." €</td><td class=\"tblmetlijnenlinks\">";
			if ($openvervoer==0)
			{
				echo "<input id=\"txtVervoer\" value=\"\" size=\"10\" type=\"textklein\";\" readonly>";
			}
			else
			{
				echo "<input id=\"txtVervoer\" value=\"\" size=\"10\" type=\"textklein\";\">";
			}
			echo "</td>";	
			echo "</tr>";
			
		echo "</tr>";
		echo "<tr  class=\"tblzonderlijnenlinks\">";
		echo "<td class=\"tblzonderlijnenlinks\">Opmerking:</td><td class=\"tblzonderlijnenlinks\" colspan=3><input id=\"txtOpmerking\" value=\"Betaling\" size=\"50\" type=\"text\";\"></td>";
		echo "</tr>";
		//betaalmethoden ophalen
		echo "<tr  class=\"tblzonderlijnenlinks\">";
		echo "<td>Betaalmethode</td><td><div class=\"custom-select\" style=\"width:200px;\"><select id=\"selBetaalmethode\" >"; //onChange=\"betaling_tonen1();\"
		echo "<option value=\"\"></option>";
		$query  = "select * from tbl_betaalmethode WHERE BetaalmethodeInGebruik='J' ORDER BY BetaalmethodeNr";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$BetaalmethodeNr=$row['BetaalmethodeNr'];
			$Betaalmethode=$row['Betaalmethode'];
			if ($Betaalmethode=="overschrijving")
			{
				echo "<option value=\"$BetaalmethodeNr\" selected>$Betaalmethode</option>";
			}
			else
			{
				echo "<option value=\"$BetaalmethodeNr\">$Betaalmethode</option>";
			}
		}
		echo "</select></div></td></tr>";
		echo "</table>";
		echo "<input type=\"button\" onclick=\"extrabetalingregistreren('$bonnr')\" value=\"Registreren\">";
		echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"extrabetalingannuleren('$bonnr')\" value=\"Annuleren\">";
	}
?>
