<?php
	session_name("RKUitleendienst");
	session_start();
	error_reporting(E_ALL);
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
		//echo "start<br>";
	}
	if (isset($_GET['beschadigd']))
	{
		$beschadigd=$_GET['beschadigd'];
		$aantal_artikels=$_SESSION['Inlevering']['aantal_artikels'];
		//echo "$beschadigd<br>";
		if ($aantal_artikels>0)
		{
			if ($beschadigd=='N')
			{
				echo "De materialen werden onbeschadigd ingeleverd.<br>";
			}
			else
			{
				echo "De materialen werden beschadigd ingeleverd, de waarborg wordt ingehouden en een bestek voor herstelling wordt opgemaakt.<br>";
			}
			$bonnr=$_SESSION['Inlevering']['bonnr'];
			$_SESSION['Inlevering']['beschadigd']=$beschadigd;
			
			//parameters
			$query  = "select * from tbl_parameter";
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
			}
			
			//betaalmethoden ophalen
			$arr_betaalmethode=array();
			$query  = "select * from tbl_betaalmethode ORDER BY BetaalmethodeNr";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$BetaalmethodeNr=$row['BetaalmethodeNr'];
				$Betaalmethode=$row['Betaalmethode'];
				$arr_betaalmethode[$BetaalmethodeNr]=$Betaalmethode;
			}
			
			//bongegevens
			//openstaande schulden?
			$openstaandeschulden="N";
			//ingeleverde artikels
			$ingeleverdeartikels=false;
			$querybon  = "select * from tbl_bon WHERE BonNr=$bonnr";
			if ($debug==1)
			{
				echo "Querybon: $querybon<br>";
			}
			$resultbon = mysqli_query($link, $querybon);
			while($rowbon = mysqli_fetch_assoc($resultbon))
			{
				$BonVervoerAanrekenen=$rowbon['BonVervoerAanrekenen'];
				$BonVervoerkost=$rowbon['BonVervoerkost'];
				$BonBetaalmethode=$rowbon['BonBetaalmethode'];
				$BonDatumUitlening=$rowbon['BonDatumUitlening'];
				$BonVerkoop=$rowbon['BonVerkoop'];
				
				//betaling opzoeken en kijken of er vervoerskosten betaald zijn.
				$TotVervoerIn=0;
				$querybetaling  = "select sum(VervoerIn) as TotVervoerIn, sum(BedragIn) as TotBedragIn, sum(VerkoopIn) as TotVerkoopIn  from tbl_betaling WHERE Bonnr=$bonnr ";
				if ($debug==1)
				{
					echo "DEBUG: Querybetaling: $querybetaling<br>";
				}
				$resultbetaling = mysqli_query($link, $querybetaling);
				while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
				{
					$TotVervoerIn = $rowbetaling['TotVervoerIn'];
					$TotBedragIn = $rowbetaling['TotBedragIn'];
					$TotVerkoopIn = $rowbetaling['TotVerkoopIn'];
				}
				if ($TotVervoerIn < $BonVervoerkost)
				{
					$openstaandeschulden="J";
				}
			}

			$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."'";
			if ($debug==1)
			{
				echo "DEBUG: Querybonlijn: $querybonlijn<br>";
			}
			$resultbonlijn = mysqli_query($link, $querybonlijn);
			while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
			{
				$waarborgbon=$rowbonlijn['WaarborgBon'];
				$huurbon=$rowbonlijn['HuurBon'];
				$verkoopbon=$rowbonlijn['VerkoopBon'];
				$waarborgbetaald=$rowbonlijn['WaarborgBetaald'];
				$huurbetaald=$rowbonlijn['HuurBetaald'];
				$verkoopbetaald=$rowbonlijn['VerkoopBetaald'];
				if ($waarborgbetaald<$waarborgbon || $huurbetaald<$huurbon || $verkoopbetaald<$verkoopbon)
				{
					$openstaandeschulden="J";
				}
				$DatumInlevering=$rowbonlijn['DatumInlevering']; //alle bonlijnen overlopen om te kijken of er reeds ingeleverde artikels zijn.
				if ($DatumInlevering!='')
				{
					$ingeleverdeartikels=true;
				}
			}
			if ($debug==1)
			{
				echo "DEBUG: Openstaande schulden: ";
				if ($openstaandeschulden=="J")
				{
					echo "ja<br>";
				}
				else
				{
					echo "nee<br>";
				}
			}

			$tot_waarborg=0;
			$tot_huur=0;
			$tot_verkoop=0;
			$tot_waarborgbetaald=0;
			$tot_huurbetaald=0;
			$tot_verkoopbetaald=0;
			$totaal_huur=0;
			
			//overzicht ingeleverde artikelen
			?>
			<table id="tblartikels" class="tblmetlijnenlinks">
				<th  class="tblmetlijnenlinks" width=250>Artikel</th>
				<th  class="tblmetlijnenmidden" width=100>Waarborg bij ontlening</th>
				<th  class="tblmetlijnenmidden" width=75>Huur per periode</th>
				<!--<th  class="tblmetlijnenrechts" width=75>Verkoop</th> -->
				<th  class="tblmetlijnenmidden" width=75>Aantal periodes</th>
				<th  class="tblmetlijnenmidden" width=75>Totaal huur</th>
			<?php
			$aantalperiodes=$_SESSION['Inlevering']['aantalperiodes'];
			$arr_artikelnr=$_SESSION['Inlevering']['artikelnr'];
			$arr_artikel=$_SESSION['Inlevering']['artikel'];
			$aantal=0;
			for ($x = 1; $x <= $aantal_artikels; $x++) 
			{
				$artikelnr=$arr_artikelnr[$x];
				$artikel=$arr_artikel[$x];
				//echo "$artikelnr - $artikel<br>";
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' AND ArtikelNr=$artikelnr";
				if ($debug==1)
				{
					echo "DEBUG: Querybonlijn: $querybonlijn<br>";
				}
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$WaarborgBon=$rowbonlijn['WaarborgBon'];
					$HuurBon=$rowbonlijn['HuurBon'];
					$WaarborgBetaald=$rowbonlijn['WaarborgBetaald'];
					$HuurBetaald=$rowbonlijn['HuurBetaald'];
					$tot_waarborg=$tot_waarborg + $WaarborgBon;
					$tot_waarborgbetaald=$tot_waarborgbetaald + $WaarborgBetaald;
					$tot_huur=$tot_huur + $HuurBon;
					$tot_huurbetaald=$tot_huurbetaald + $HuurBetaald;
				}
				echo "<tr  class=\"tblmetlijnenlinks\">";
				echo "<td class=\"tblmetlijnenlinks\">$artikel</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($WaarborgBon>0)
				{
					echo number_format($WaarborgBon,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($HuurBon>0)
				{
					echo number_format($HuurBon,2,",","");
				}
				echo "</td>";

				//periodes berekenen
				$date1=date_create($datum);
				$date2=date_create($BonDatumUitlening);
				$aantaldagen=date_diff($date1,$date2);
				$aantaldag=$aantaldagen->format("%a");
				$aantalperiodes=ceil($aantaldag / ($PeriodeHuur));
				if ($aantalperiodes==0)
				{
					$aantalperiodes=1;
				}
				echo "<td class=\"tblmetlijnenrechts\">$aantalperiodes</td>";
				
				$huurprijs=$aantalperiodes*$HuurBon;
				$totaal_huur = $totaal_huur + $huurprijs;
				echo "<td class=\"tblmetlijnenrechts\">".number_format($huurprijs,2,",","")."</td>";
				echo "</tr>";
			}
			echo "<tr  class=\"tblmetlijnenlinks\">";
			echo "<td class=\"tblmetlijnenlinks\"></td>";
			echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_waarborg,2,",","")."</b></td>";
			echo "<td class=\"tblmetlijnenrechts\"></td>";
			echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblmetlijnenrechts\"><b>".number_format($totaal_huur,2,",","")."</b></td>";
			
			echo "</tr>";
			echo "</table>";
			if ($debug==1)
			{
				echo "DEBUG: Totaal waarborg: $tot_waarborg - Totaal waarborg betaald: $tot_waarborgbetaald<br>";
				echo "DEBUG: Totaal huur: $tot_huur - Totaal huur betaald: $tot_huurbetaald<br>";
				echo "DEBUG: Totaal huur volledige periode: $totaal_huur<br>";
				//echo "DEBUG: Totaal verkoop: $tot_verkoop - Totaal verkoop betaald: $tot_verkoopbetaald<br>";
			}
			//vervoer?
			if ($BonVervoerAanrekenen=="J")
			{
				//$vervoeraanrekenen=true;
				if ($TotVervoerIn==$BonVervoerkost)
				{
					$vervoer_betaald=true;
				}
				else
				{
					$vervoer_betaald=false;
					$verschil=$BonVervoerkost-$TotVervoerIn;
					echo "<p class=\"texterror\">Niet alle vervoerskosten werden betaald.<br>Totaal vervoer: ".number_format($BonVervoerkost,2,",","")." €. Reeds betaald: ".number_format($TotVervoerIn,2,",","")." €. Nog te betalen voor vervoer: <b>".number_format($verschil,2,",","")." €</b>.</p>";
				}
			}
			else
			{
				//$vervoeraanrekenen=false;
				$tot_vervoer=0;
				$vervoer_betaald=true;
			}
			if ($debug==1)
			{
				echo "DEBUG: Vervoer aanrekenen: $BonVervoerAanrekenen<br>";
				echo "DEBUG: Totaal vervoerkost: $BonVervoerkost - betaalde vervoerskost: $TotVervoerIn<br>";
				echo "DEBUG: Totaal verkoopkost: $BonVerkoop - betaalde verkoopkost: $TotVerkoopIn<br>";
			}
			
			$_SESSION['Inlevering']['tot_vervoer']=$BonVervoerkost;
			$_SESSION['Inlevering']['tot_vervoerin']=$TotVervoerIn;
			$_SESSION['Inlevering']['vervoer_betaald']=$vervoer_betaald;
			//verkoop?
			if ($BonVerkoop>0)
			{
				//verkoop betaald?
				if ($TotVerkoopIn==$BonVerkoop)
				{
					$verkoop_betaald=true;
				}
				else
				{
					$verkoop_betaald=false;
					$verschil=$BonVerkoop-$TotVerkoopIn;
					echo "<p class=\"texterror\">Niet alle verkoopsartikelen werden betaald.<br>Totaal verkoop: ".number_format($BonVerkoop,2,",","")." €. Reeds betaald: ".number_format($TotVerkoopIn,2,",","")." €. Nog te betalen voor verkoop: <b>".number_format($verschil,2,",","")." €</b>.</p>";
				}
			}
			else
			{
				$verkoop_betaald=true;
			}
			$_SESSION['Inlevering']['tot_verkoop']=$BonVerkoop;
			$_SESSION['Inlevering']['tot_verkoopin']=$TotVerkoopIn;
			$_SESSION['Inlevering']['verkoop_betaald']=$verkoop_betaald;
			$ingeleverdeartikels=false;
			if ($ingeleverdeartikels==true)
			{
				echo "er zijn reeds ingeleverde artikels<br>Moet nog verder uitgewerkt worden<br>";
			}
			else
			{
				if ($debug==1)
				{
					echo "DEBUG: er zijn geen vooraf ingeleverde artikels<br>";
				}
				//waarborg en huur voldaan?
				if ($tot_waarborgbetaald>=$tot_waarborg && $tot_huurbetaald>=$tot_huur)
				{
					//waarborg en huur zijn voldaan
					echo "Waarborg en huur zijn voldaan via ".$arr_betaalmethode[$BonBetaalmethode].".<br>";
				}
				else
				{
					echo "<p class=\"texterror\">Waarborg en huur zijn niet voldaan.</p>";
				}
				?>
				<table id="tbl_saldo" class="tblzonderlijnenlinks">
					
				<?php
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\"><b><u>Afrekening bij inlevering</u></b></td>";
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Te betalen huur: </td><td class=\"tblzonderlijnenrechts\">".number_format($totaal_huur,2,",","")." €</td>";
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Te betalen verkoop: </td>";
				if ($BonVerkoop>0)
				{
					echo "<td class=\"tblzonderlijnenrechts\">".number_format($BonVerkoop,2,",","")." €</td>";
					if ($verkoop_betaald==true)
					{
						echo "<td class=\"tblzonderlijnenlinks\"></td>"; //Is voldaan
					}
					else
					{
						echo "<td class=\"tblzonderlijnenlinks\">NIET voldaan (".number_format($TotVerkoopIn,2,",","")." € betaald).</td>";
					}
				}
				
				echo "<td class=\"tblzonderlijnenlinks\"></td>";
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Te betalen vervoer: </td>";
				if ($BonVervoerkost>0)
				{
					echo "<td class=\"tblzonderlijnenrechts\">".number_format($BonVervoerkost,2,",","")." €</td>";
					if ($vervoer_betaald==true)
					{
						echo "<td class=\"tblzonderlijnenlinks\"></td>"; //Is voldaan
					}
					else
					{
						echo "<td class=\"tblzonderlijnenlinks\">NIET voldaan (".number_format($TotVervoerIn,2,",","")." € betaald).</td>";
					}
				}
				echo "</tr>";
				$totaaltebetalen=$totaal_huur + $BonVerkoop + $BonVervoerkost;
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\" colspan=2><hr></td>";
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Totaal te betalen: </td><td class=\"tblzonderlijnenrechts\">".number_format($totaaltebetalen,2,",","")." €</td>";
				echo "</tr>";
				if ($beschadigd=="J")
				{
					$totaalbetaald= $tot_huurbetaald + $TotVerkoopIn + $TotVervoerIn;
				}
				else
				{
					$totaalbetaald=$tot_waarborgbetaald + $tot_huurbetaald + $TotVerkoopIn + $TotVervoerIn;
				}
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Reeds betaald: </td><td class=\"tblzonderlijnenrechts\">".number_format($totaalbetaald,2,",","")." €</td>";
				if ($beschadigd=="J")
				{
					echo "<td class=\"tblzonderlijnenlinks\">De waarborg wordt ingehouden om de kosten van de herstelling te vergoeden</td>";
				}
				
				echo "</tr>";
				$verschil=$totaalbetaald - $totaaltebetalen;
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\" colspan=2><hr></td>";
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">SALDO: </td><td class=\"tblzonderlijnenrechts\">".number_format(abs($verschil),2,",","")." €</td>";
				$_SESSION['Inlevering']['verschil']=$verschil;
				$_SESSION['Inlevering']['betaalmethode']=$BonBetaalmethode;
				if ($verschil<0)
				{
					echo "<td class=\"tblzonderlijnenlinks\"> bij te betalen door de ontlener</td>";
					if ($BonBetaalmethode==1)
					{
						echo "</tr><td class=\"tblzonderlijnenlinks\" colspan=2>";
						$totaal=abs($verschil);
						echo "Cash betaald: <input id=\"txtBetalingCash\" value=\"\" size=\"10\" type=\"text\";\"  onkeyup=\"bedrag_berekenen('$totaal');\">";
						echo "</tr><td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\" colspan=2>";
						echo "<div id=\"divBedrag\"></div>";	
					}
					else
					{
						echo "<input id=\"txtBetalingCash\" value=\"0\" size=\"10\" type=\"hidden\";\">";
					}
				}
				else
				{
					echo "<td class=\"tblzonderlijnenlinks\">";
					if ($verschil>0)
					{
						echo "te ontvangen door de ontlener (".$arr_betaalmethode[$BonBetaalmethode].")";
						
					}
					echo "<input id=\"txtBetalingCash\" value=\"0\" size=\"10\" type=\"hidden\";\">";
					echo "</td>";
				}
				echo "</tr>";
				echo "</table>";
				
			}
			echo "<br><input type=\"button\" onclick=\"opslaan('$bonnr')\" value=\"Inlevering opslaan\">";
			echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"herlaad('$bonnr')\" value=\"Annuleren\">";
		}
		else
		{
			//echo "Geen artikels terug<br>";
		}
	}
?>