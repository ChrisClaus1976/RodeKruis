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
		function betalingOK(BetalingNr, BonTotaal, Bonnr)
		{
			var xhttp = new XMLHttpRequest();
			let bedrag = prompt("Bedrag betaald: ", BonTotaal);
			if (bedrag != null) 
			{
				document.getElementById("divBon").innerHTML = "Betaling wordt verwerkt ...";
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//document.getElementById("divBon").innerHTML = xhttp.responseText;
						var obj = JSON.parse(this.responseText.trim());
						output = obj.output;
						status = obj.status;
						//alert(status);
						if(status == 1)
						{
							//document.getElementById("divBon").innerHTML = "*" + output + "*";
							
							location.href = 'bon.php?bonnr=' + Bonnr;
						}
						else 
						{
							document.getElementById("divBon").innerHTML = output;
						}
					}
				};
				//alert(BetalingNr + ' - ' + bedrag);
				xhttp.open("GET", "ajax/bon_betaling_bewaar.php?betaalnr=" + BetalingNr + "&bedrag=" + bedrag, true);
				xhttp.send();
			}
		}

		function extrabetaling(Bonnr)
		{		
			var xhttp = new XMLHttpRequest();
			document.getElementById("divOntlener").innerHTML = "";
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divExtraBetaling").innerHTML = xhttp.responseText;
				}
			};
			xhttp.open("GET", "ajax/bon_extrabetaling.php?bonnr=" + Bonnr, true);
			xhttp.send();

		}
		
		function extrabetalingannuleren(Bonnr)
		{
			location.href = 'bon.php?bonnr=' + Bonnr;
		}
		
		function extrabetalingregistreren(Bonnr)
		{
			var xhttp = new XMLHttpRequest();
			document.getElementById("divBon").innerHTML = '';
			datum=encodeURIComponent(document.getElementById('txtDatum').value);
			bedrag=encodeURIComponent(document.getElementById('txtBedrag').value);
			waarborg=encodeURIComponent(document.getElementById("txtWaarborg").value);
			huur=encodeURIComponent(document.getElementById("txtHuur").value);
			verkoop=encodeURIComponent(document.getElementById("txtVerkoop").value);
			verhuur=encodeURIComponent(document.getElementById("txtVervoer").value);
			opmerking=encodeURIComponent(document.getElementById('txtOpmerking').value);
			betaalmethode=encodeURIComponent(document.getElementById('selBetaalmethode').value);
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					//document.getElementById("divBon").innerHTML = xhttp.responseText;
					var obj = JSON.parse(this.responseText.trim());
					output = obj.output;
					status = obj.status;
					if(status == 1)
					{
						alert("Betaling geregistreerd");
						location.href = 'bon.php?bonnr=' + Bonnr;
					}
					else 
					{
						document.getElementById("divBon").innerHTML = output;
					}
				}
			};
			xhttp.open("GET", "ajax/bon_extrabetalingregisteren.php?bonnr=" + Bonnr + "&bedrag= " + bedrag + "&datum=" + datum + "&waarborg=" + waarborg + "&huur=" + huur +
			"&verkoop=" + verkoop + "&vervoer=" + vervoer + "&opmerking=" + opmerking + "&betaalmethode=" + betaalmethode, true);
			xhttp.send();
		}
		
		function bedrag_berekenen(openwaarborg, openhuur, openverkoop, openvervoer)
		{
			document.getElementById("divBon").innerHTML = "";
			document.getElementById("txtWaarborg").value = "";
			document.getElementById("txtHuur").value = "";
			document.getElementById("txtVerkoop").value = "";
			document.getElementById("txtVervoer").value = "";
			bedrag=encodeURIComponent(document.getElementById('txtBedrag').value);
			if (bedrag != '')
			{
				var xhttp = new XMLHttpRequest();
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//document.getElementById("divBon").innerHTML = xhttp.responseText;
						var obj = JSON.parse(this.responseText.trim());
						output = obj.output;
						status = obj.status;
						waarborg = obj.waarborg;
						huur = obj.huur;
						verkoop = obj.verkoop;
						vervoer = obj.vervoer;
						//alert(status + " - " + waarborg);
						if (status == 1)
						{
							document.getElementById("txtWaarborg").value = waarborg;
							document.getElementById("txtHuur").value = huur;
							document.getElementById("txtVerkoop").value = verkoop;
							document.getElementById("txtVervoer").value = vervoer;
						}
						else 
						{
							document.getElementById("divBon").innerHTML = output;
						}
					}
				};
				xhttp.open("GET", "ajax/bon_extrabetalingberekenen.php?bedrag=" + bedrag + "&openwaarborg=" + openwaarborg + "&openhuur=" + openhuur +
				"&openverkoop=" + openverkoop + "&openvervoer=" + openvervoer, true);
				xhttp.send();
			}
		}
		
		function BonOpmerkingToevoegen(bonnr, consulentnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			let antw = prompt("Geef de opmerking in.");
			//alert(antw);
			if (antw != "" && antw != null) 
			{	
				antw=encodeURIComponent(antw);
				var xhttp = new XMLHttpRequest();
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//alert(this.responseText);
						if ((this.responseText).trim() == '1')
						{
							alert("De opmerking werd toegevoegd.");
							location.href = 'bon.php?bonnr=' + bonnr;
						}
						else 
						{
							document.getElementById("divBon").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/bon_opmerking.php?bonnr=" + bonnr + "&consulentnr=" + consulentnr +"&opmerking=" + antw, true);
				xhttp.send();
			}
		}	
		
		function inleveren(bonnr)
		{
			location.href = 'inleveringbon.php?bonnr=' + bonnr;
		}	
		
		
		function OntlenerWijzig(ontlener)
		{
			location.href = 'ontlener.php?ontlener=' + ontlener;
		}
		
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
<?php	
	hoofding($debug, $link, 'Bonnen', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if(	isset($_GET['bonnr']) && $_GET['bonnr'] != '')
		{
			$bonnr=$_GET['bonnr'];
			echo "<h2>Bon $bonnr</h2>";
			echo "<a href=\"bonpdf.php?bonnr=$bonnr\" target=\"_blank\"><img src=\"pictures/lijst.jpg\" style=\"height:35;border:0;\"></a>";
			
	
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
			
			//afdelingsgegevens
			$query  = "select * from tbl_afdeling ";
			$result = mysqli_query($link, $query);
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
			
			//artikelgroepen ophalen
			$arr_artikelgroep=array();
			$arr_artikelgroepvervoer=array();
			$arr_artikelgroepverbruik=array();
			$query  = "select * from tbl_artikelgroep ORDER BY ArtikelGroepNr";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$ArtikelGroepNr=$row['ArtikelGroepNr'];
				$ArtikelGroepOmschrijving=$row['ArtikelGroepOmschrijving'];
				$ArtikelGroepVervoer=$row['ArtikelGroepVervoer'];
				$ArtikelGroepVerbruik=$row['ArtikelGroepVerbruiksartikel'];
				$arr_artikelgroep[$ArtikelGroepNr]=$ArtikelGroepOmschrijving;
				$arr_artikelgroepvervoer[$ArtikelGroepNr]=$ArtikelGroepVervoer;
				$arr_artikelgroepverbruik[$ArtikelGroepNr]=$ArtikelGroepVerbruik;
			}
			
			//artikelen ophalen
			$arr_artikel=array();
			$arr_artikelvervoer=array();
			$arr_artikelverbruik=array();
			$query  = "select * from tbl_artikel ORDER BY ArtikelNr";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$ArtikelNr=$row['ArtikelNr'];
				$ArtikelGroepNr=$row['ArtikelGroepNr'];
				$ArtikelVolgnr=$row['ArtikelVolgnr'];
				$artikel=$arr_artikelgroep[$ArtikelGroepNr]." ".$ArtikelVolgnr;
				$arr_artikel[$ArtikelNr]=$artikel;
				if ($arr_artikelgroepvervoer[$ArtikelGroepNr] == "J")
				{
					$arr_artikelvervoer[$ArtikelNr]="J";
				}
				else
				{
					$arr_artikelvervoer[$ArtikelNr]="N";
				}
				if ($arr_artikelgroepverbruik[$ArtikelGroepNr] == "J")
				{
					$arr_artikelverbruik[$ArtikelNr]="J";
				}
				else
				{
					$arr_artikelverbruik[$ArtikelNr]="N";
				}
			}
			//var_dump($arr_artikel);
			//var_dump($arr_artikelvervoer);
			
			//consulten ophalen
			$query  = "select * from tbl_consulent";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$ConsulentNr=$row['ConsulentNr'];
				$ConsulentNaam=$row['ConsulentNaam'];
				$ConsulentVoornaam=$row['ConsulentVoornaam'];
				$arr_consulentnaam[$ConsulentNr]=$ConsulentNaam;
				$arr_consulentvoornaam[$ConsulentNr]=$ConsulentVoornaam;
			}
			
			//bongegevens
			$querybon  = "select * from tbl_bon WHERE BonNr=$bonnr ";
			$resultbon = mysqli_query($link, $querybon);
			while($rowbon = mysqli_fetch_assoc($resultbon))
			{
				$BonDatumUitlening=$rowbon['BonDatumUitlening'];
				$BonDatumInlevering=$rowbon['BonDatumInlevering'];
				$BonOntlenerNr=$rowbon['BonOntlenerNr'];
				$BonUitConsulentNr=$rowbon['BonUitConsulentNr'];
				$BonInConsulentNr=$rowbon['BonInConsulentNr'];
				$BonAfgehaaldDoor=$rowbon['BonAfgehaaldDoor'];
				$BonAfgehaaldDoorAdres=$rowbon['BonAfgehaaldDoorAdres'];
				$BonAfgehaaldDoorPostcode=$rowbon['BonAfgehaaldDoorPostcode'];
				
				if ($BonAfgehaaldDoorPostcode=='')
				{
					
					$BonAfgehaaldDoorGemeente='';
				}
				else
				{
					$BonAfgehaaldDoorPostcode=trim($BonAfgehaaldDoorPostcode);
					$querygemeente  = "select * from tbl_gemeente WHERE Postcode=".$BonAfgehaaldDoorPostcode;
					//echo "$querygemeente<br>";
					$resultgemeente = mysqli_query($link, $querygemeente);
					while($rowgemeente = mysqli_fetch_assoc($resultgemeente))
					{
						$BonAfgehaaldDoorGemeente=$rowgemeente['Gemeente'];
					}
				}
				$BonAfgehaaldDoorTelefoon=$rowbon['BonAfgehaaldDoorTelefoon'];
				$BonBetaalmethode=$rowbon['BonBetaalmethode'];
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
				$tot_aangerekend= $BonWaarborg + $BonHuur + $BonVerkoop + $vervoerkost;
				//ontlenergegevens
				$queryontlener  = "select * from tbl_ontlener WHERE OntlenerNr=$BonOntlenerNr";
				$resultontlener = mysqli_query($link, $queryontlener);
				while($rowontlener = mysqli_fetch_assoc($resultontlener))
				{
					$OntlenerNr=$rowontlener['OntlenerNr'];
					$OntlenerNaam=$rowontlener['OntlenerNaam'];
					$OntlenerVoornaam=$rowontlener['OntlenerVoornaam'];
					$OntlenerStraat=$rowontlener['OntlenerStraat'];
					$OntlenerHuisnr=$rowontlener['OntlenerHuisnr'];
					$OntlenerBusnr=$rowontlener['OntlenerBusnr'];
					$OntlenerPostcode=$rowontlener['OntlenerPostcode'];
					$querygemeente  = "select * from tbl_gemeente WHERE Postcode ='$OntlenerPostcode' AND InGebruik='Ja'";
					$OntlenerGemeente="";
					$resultgemeente = mysqli_query($link, $querygemeente);
					while($rowgemeente= mysqli_fetch_assoc($resultgemeente))
					{
						$OntlenerGemeente=ucwords(mb_strtolower($rowgemeente['Gemeente']));
						$OntlenerGemeente=$rowgemeente['Gemeente'];
					}
					$OntlenerTelefoon=$rowontlener['OntlenerTelefoon'];
					$OntlenerReknr=$rowontlener['OntlenerReknr'];
					$OntlenerMailadres=$rowontlener['OntlenerMailadres'];
					$OntlenerGift=$rowontlener['OntlenerGift'];
					$OntlenerActiefVrijwilliger=$rowontlener['OntlenerActiefVrijwilliger'];
				}
				$VerkoopBon=$rowbon['VerkoopBon'];
				if ($BonDatumInlevering!="")
				{
				}
				else
				{
					if ($VerkoopBon==0)
					{
						echo "<input type=\"button\" onclick=\"inleveren('$bonnr')\" style=\"cursor:pointer\" value=\"Artikelen inleveren\">";
					}
				}
				
				echo "<br><br>";
				echo "Datum uitlening: $BonDatumUitlening ($arr_consulentvoornaam[$BonUitConsulentNr] $arr_consulentnaam[$BonUitConsulentNr])";
				if ($BonDatumInlevering!="")
				{
					echo " - Datum inlevering: $BonDatumInlevering ($arr_consulentvoornaam[$BonInConsulentNr] $arr_consulentnaam[$BonInConsulentNr])";
				}
				echo "<br><br>";
				echo "<div id=\"divOntlener\">";
				?>
				<table id="tblontlener" class="tblzonderlijnenlinks">
					
				<?php
				
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\" width=300>$OntlenerNaam $OntlenerVoornaam</td>";
				echo "<td class=\"tblzonderlijnenlinks\">Telefoon: $OntlenerTelefoon</td>";
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">$OntlenerStraat $OntlenerHuisnr $OntlenerBusnr</td>";
				echo "<td class=\"tblzonderlijnenlinks\">Rekeningnr: $OntlenerReknr</td>";
				echo "</tr>";
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">$OntlenerPostcode $OntlenerGemeente</td>";
				echo "<td class=\"tblzonderlijnenlinks\">Mailadres: $OntlenerMailadres</td>";
				echo "<td class=\"tblzonderlijnenlinks\"><input type=\"image\" src=\"pictures\aanpassen.jpg\" height=15px onclick=\"OntlenerWijzig('$OntlenerNr')\" >";
				echo "</td>";
				echo "</tr>";

				echo "</table><br>";
				echo "</div>";
				$tot_waarborg=0;
				$tot_huur=0;
				$tot_verkoop=0;
				$totaal_huur=0;
				$vervoeraanrekenen=false;
				$beschadigde_artikels=false;
				?>
				<table id="tblartikels" class="tblmetlijnenlinks">
					<th  class="tblmetlijnenlinks" width=300>Artikel</th>
					<th  class="tblmetlijnenrechts" width=100>Waarborg</th>
					<th  class="tblmetlijnenrechts" width=75>Huur</th>
					<th  class="tblmetlijnenrechts" width=75>Verkoop</th>
					<td  class="tblzonderlijnenrechts" width=25></td>
					<th  class="tblmetlijnenrechts" width=75>Periodes</th>
					<th  class="tblmetlijnenrechts" width=100>Totaal huur</th>
					<th  class="tblmetlijnenrechts" width=100>Betaalde huur</th>
				<?php
				
					
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' ORDER BY LijnNr";
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$ArtikelNr=$rowbonlijn['ArtikelNr'];
					$ArtikelDatumTerug=$rowbonlijn['DatumInlevering'];
					$Waarborg=$rowbonlijn['WaarborgPrijs'];
					$Huur=$rowbonlijn['HuurPrijs'];
					$HuurBetaald=$rowbonlijn['HuurBetaald'];
					$Verkoop=$rowbonlijn['VerkoopPrijs'];
					$DatumInlevering=$rowbonlijn['DatumInlevering'];
					$BeschadigdInlevering=$rowbonlijn['BeschadigdInlevering'];
					$ConsulentTerug=$rowbonlijn['ConsulentTerug'];
					$tot_waarborg=$tot_waarborg + $Waarborg;
					$tot_huur=$tot_huur + $Huur;
					$tot_verkoop=$tot_verkoop + $Verkoop;
					$artikel=$arr_artikel[$ArtikelNr];
					if ($arr_artikelvervoer[$ArtikelNr]=="J")
					{
						$vervoeraanrekenen=true;
					}
					echo "<tr  class=\"tblmetlijnenlinks\">";
					echo "<td class=\"tblmetlijnenlinks\">$artikel</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($Waarborg>0)
					{
						echo number_format($Waarborg,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($Huur>0)
					{
						echo number_format($Huur,2,",","");
					}
					echo "</td>";
					
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($Verkoop>0)
					{
						echo number_format($Verkoop,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblzonderlijnenrechts\"></td>";
					//periodes berekenen
					if ($arr_artikelverbruik[$ArtikelNr]=="N")
					{
						if ($DatumInlevering!="")
						{
							$date1=date_create($DatumInlevering);
						}
						else
						{
							$date1=date_create($datum);
						}
						$date2=date_create($BonDatumUitlening);
						$aantaldagen=date_diff($date1,$date2);
						$aantaldag=$aantaldagen->format("%a");
						$aantalperiodes=ceil($aantaldag / ($PeriodeHuur));
						if ($aantalperiodes==0)
						{
							$aantalperiodes=1;
						}
						echo "<td class=\"tblmetlijnenrechts\">$aantalperiodes</td>";
						
						$huurprijs=$aantalperiodes*$Huur;
						$totaal_huur = $totaal_huur + $huurprijs;
						echo "<td class=\"tblmetlijnenrechts\">".number_format($huurprijs,2,",","")."</td>";
						echo "<td class=\"tblmetlijnenrechts\">".number_format($HuurBetaald,2,",","")."</td>";
						
						if ($DatumInlevering!="")
						{
							echo "<td class=\"tblzonderlijnenlinks\">Ingeleverd: <a href=\"inleveringbonpdf.php?bonnr=$bonnr&datum=$DatumInlevering\" target=\"_blank\">$DatumInlevering</a> ($arr_consulentvoornaam[$ConsulentTerug] $arr_consulentnaam[$ConsulentTerug])";
							if ($BeschadigdInlevering=="J")
							{
								echo " <span style=\"color:red\">Beschadigd</span>";
								$beschadigde_artikels=true;
							}
							echo "</td>";
						}
					}
					
					
					echo "</tr>";
				
					
				}
				echo "<tr  class=\"tblmetlijnenlinks\">";
				echo "<td class=\"tblmetlijnenlinks\"></td>";
				echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_waarborg,2,",","")."</b></td>";
				echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_huur,2,",","")."</b></td>";
				echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_verkoop,2,",","")."</b></td>";
				echo "<td class=\"tblzonderlijnenrechts\"></td>";
				echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblmetlijnenrechts\"><b>".number_format($totaal_huur,2,",","")."</b></td>";
				if ($kortingwaarborg>0 || $kortinghuur>0)
				{
					echo "<tr  class=\"tblmetlijnenlinks\">";
					echo "<td class=\"tblmetlijnenlinks\">Korting:</td>";
					
					if ($kortingwaarborg>0)
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($kortingwaarborg,2,",","")." %</td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					if ($kortinghuur>0)
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($kortinghuur,2,",","")." %</td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					echo "<td class=\"tblmetlijnenrechts\"></td><td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"></td><td class=\"tblmetlijnenrechts\">".number_format($kortinghuur,2,",","")." %</td>";
					echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\" rowspan=2>Er werd een korting toegekend.<br> Reden: $BonKortingReden</td>";
					
					echo "</tr>";
					echo "<tr  class=\"tblmetlijnenlinks\">";
					echo "<td class=\"tblmetlijnenlinks\">Te betalen:</td>";
					$kortingwaarborgbedrag= $tot_waarborg * $kortingwaarborg / 100;
					$tot_waarborg = $tot_waarborg - $kortingwaarborgbedrag; 
					$kortinghuurbedrag= $tot_huur * $kortinghuur / 100;
					$tot_huur = $tot_huur - $kortinghuurbedrag; 
					$kortingtotaalhuurbedrag = $totaal_huur * $kortinghuur / 100;
					$totaal_huur = $totaal_huur - $kortingtotaalhuurbedrag; 
					echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_waarborg,2,",","")."</b></td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_huur,2,",","")."</b></td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_verkoop,2,",","")."</b></td>";
					echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"></td><td class=\"tblmetlijnenrechts\"><b>".number_format($totaal_huur,2,",","")."</b></td>";
					echo "</tr>";
					echo "<tr  class=\"tblzonderlijnenlinks\">";
					echo "<td class=\"tblzonderlijnenlinks\"></td>";
					echo "</tr>";
					
					
				}
				//vervoer aanrekenen?
				if ($vervoeraanrekenen==true)
				{
					$vervoerprijs=($KmAantal*$PrijsKmVervoer + $PrijsVervoer) * 2;
					$vervoerkorting = $vervoerprijs * $kortingvervoer / 100;
					$tot_vervoer= $vervoerprijs - $vervoerkorting;
					echo "<tr  class=\"tblzonderlijnenlinks\">";
					echo "<td class=\"tblzonderlijnenlinks\"></td>";
					echo "</tr>";
					echo "<tr><td class=\"tblmetlijnenlinks\">Vervoerskosten</td><td class=\"tblmetlijnenrechts\"><b>".number_format($tot_vervoer,2,",","")."</b></td>";
					echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"></td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_vervoer,2,",","")."</b></td>";
					if ($kortingvervoer>0)
					{
						echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblmetlijnenmlinks\">Korting op vervoer toegekend van $kortingvervoer % op ".number_format($vervoerprijs,2,",","")." €</td>";

					}
					echo "</tr>";
					echo "<tr  class=\"tblzonderlijnenlinks\">";
					echo "<td class=\"tblzonderlijnenlinks\"></td>";
					echo "</tr>";
				}
				else
				{
					$tot_vervoer=0;
				}
				$totaal=$tot_waarborg + $tot_huur + $tot_verkoop + $tot_vervoer;
				echo "<tr  class=\"tblmetlijnenlinks\">";
				echo "<td class=\"tblmetlijnenlinks\">Totaal incl. BTW:</td>";
				echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($totaal,2,",","")." €</b></td>";
				echo "<td class=\"tblzonderlijnenlinks\" colspan=\"2\">$arr_betaalmethode[$BonBetaalmethode]</td>";
				echo "<td class=\"tblzonderlijnenlinks\"></td>";
				
				echo "</tr>";
				echo "</table>";
				//echo "vervoer: $vervoeraanrekenen<br>";

				
				//Betalingen
				echo "<h3>Betalingen</h3>";
				?>
				<table id="tblontlener" class="tblmetlijnenlinks">
					<th  class="tblmetlijnenlinks" width=100>Datum</th>
					<th  class="tblmetlijnenlinks" width=100>Betaalmethode</th>
					<th  class="tblmetlijnenrechts" width=80>Bedrag In</th>
					<th  class="tblmetlijnenrechts" width=100>Waarborg in</th>
					<th  class="tblmetlijnenrechts" width=80>Huur in</th>
					<th  class="tblmetlijnenrechts" width=80>Verkoop in</th>
					<th  class="tblmetlijnenrechts" width=80>Vervoer in</th>
					<th  class="tblmetlijnenrechts" width=80>Schade</th>
					<th  class="tblmetlijnenrechts" width=80>Gift</th>
					
					<th  class="tblmetlijnenrechts" width=80>Bedrag uit</th>
					<th  class="tblmetlijnenrechts" width=100>Waarborg uit</th>
					<th  class="tblmetlijnenrechts" width=80>Te weinig</th>
					<th  class="tblmetlijnenrechts" width=200>Opmerking</th>
				<?php
				
				$tot_betaald=0;
				$tot_terug=0;
				
				$tot_WaarborgIn=0;
				$tot_WaarborgUit=0;
				$tot_HuurIn=0;
				$tot_VerkoopIn=0;
				$tot_VervoerIn=0;
				$tot_Schade=0;
				$tot_Gift=0;
				$tot_Teweinig=0;
				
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
					$Opmerking=$rowbetaling['Opmerking'];
					
					$tot_betaald=$tot_betaald + $BedragIn;
					$tot_terug=$tot_terug + $BedragUit;
					
					$tot_WaarborgIn=$tot_WaarborgIn + $WaarborgIn;
					$tot_WaarborgUit=$tot_WaarborgUit + $WaarborgUit;
					$tot_HuurIn=$tot_HuurIn + $HuurIn;
					$tot_VerkoopIn=$tot_VerkoopIn + $VerkoopIn;
					$tot_VervoerIn=$tot_VervoerIn + $VervoerIn;
					$tot_Schade=$tot_Schade + $SchadeIn;
					$tot_Gift=$tot_Gift + $Gift;
					$tot_Teweinig=$tot_Teweinig + $TeWeinig;
					
					echo "<tr  class=\"tblmetlijnenlinks\">";
					echo "<td class=\"tblmetlijnenlinks\">$Datum</td>";			
					echo "<td class=\"tblmetlijnenlinks\">$arr_betaalmethode[$Betaalmethode]</td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>";
					if ($BedragIn>0)
					{
						echo number_format($BedragIn,2,",","");
					}
					echo "</b></td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($WaarborgIn<>0)
					{
						echo number_format($WaarborgIn,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($HuurIn<>0)
					{
						echo number_format($HuurIn,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($VerkoopIn<>0)
					{
						echo number_format($VerkoopIn,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($VervoerIn<>0)
					{
						echo number_format($VervoerIn,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($SchadeIn<>0)
					{
						echo number_format($SchadeIn,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($Gift<>0)
					{
						echo number_format($Gift,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>";
					if ($BedragUit<>0)
					{
						echo number_format($BedragUit,2,",","");
					}
					echo "</b></td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($WaarborgUit<>0)
					{
						echo number_format($WaarborgUit,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($TeWeinig<>0)
					{
						echo number_format($TeWeinig,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\">$Opmerking</td>";

					echo "</tr>";
				}
				
				//terugbetalingen die klaar staan
				$querybetaling  = "select * from tbl_terugstorting WHERE Bonnr='".$bonnr."' AND DatumUitgevoerd IS NULL ORDER BY Datum";
				//echo "$querybetaling<br>";
				$resultbetaling = mysqli_query($link, $querybetaling);
				while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
				{
					$Datum=$rowbetaling['Datum'];
					$BedragUit=$rowbetaling['BedragUit'];
					$WaarborgUit=$rowbetaling['WaarborgUit'];
					$HuurIn=$rowbetaling['HuurIn'];
					$Opmerking=$rowbetaling['Opmerking'];
					
					$tot_terug=$tot_terug + $BedragUit;
					
					$tot_WaarborgUit=$tot_WaarborgUit + $WaarborgUit;
					$tot_HuurIn=$tot_HuurIn + $HuurIn;
					
					echo "<tr  class=\"tblmetlijnenlinks\">";
					echo "<td class=\"tblmetlijnenlinks\">$Datum</td>";			
					echo "<td class=\"tblmetlijnenlinks\"></td>";
					echo "<td class=\"tblmetlijnenrechts\"></td>";
					echo "<td class=\"tblmetlijnenrechts\"></td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($HuurIn<>0)
					{
						echo number_format($HuurIn,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\"></td>";
					echo "<td class=\"tblmetlijnenrechts\"></td>";
					echo "<td class=\"tblmetlijnenrechts\"></td>";
					echo "<td class=\"tblmetlijnenrechts\"></td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>";
					if ($BedragUit<>0)
					{
						echo number_format($BedragUit,2,",","");
					}
					echo "</b></td>";
					echo "<td class=\"tblmetlijnenrechts\">";
					if ($WaarborgUit<>0)
					{
						echo number_format($WaarborgUit,2,",","");
					}
					echo "</td>";
					echo "<td class=\"tblmetlijnenrechts\"></td>";
					echo "<td class=\"tblmetlijnenrechts\">Geplande terugbetaling</td>";

					echo "</tr>";
				}
				echo "<tr  class=\"tblmetlijnenlinks\">";
				//TOTALEN
				echo "<td class=\"tblmetlijnenrechts\" colspan=2>TOTAAL</td>";
				echo "<td class=\"tblmetlijnenrechts\"><b>";
				if ($tot_betaald>0)
				{
					echo number_format($tot_betaald,2,",","");
				}
				echo "</b></td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_WaarborgIn>0)
				{
					echo number_format($tot_WaarborgIn,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_HuurIn>0)
				{
					echo number_format($tot_HuurIn,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_VerkoopIn>0)
				{
					echo number_format($tot_VerkoopIn,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_VervoerIn>0)
				{
					echo number_format($tot_VervoerIn,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_Schade>0)
				{
					echo number_format($tot_Schade,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_Gift>0)
				{
					echo number_format($tot_Gift,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\"><b>";
				if ($tot_terug>0)
				{
					echo number_format($tot_terug,2,",","");
				}
				echo "</b></td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_WaarborgUit>0)
				{
					echo number_format($tot_WaarborgUit,2,",","");
				}
				echo "</td>";
				echo "<td class=\"tblmetlijnenrechts\">";
				if ($tot_Teweinig>0)
				{
					echo number_format($tot_Teweinig,2,",","");
				}
				echo "</td>";
				echo "</table>";
				
				//SALDO
				echo "<br><br>";
				echo "<div id=\"divExtraBetaling\">";
				?>
				<table id="tbl_saldo" class="tblzonderlijnenlinks">
					
				<?php
				
				/*echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Totaal bon: </td><td class=\"tblzonderlijnenrechts\">".number_format($tot_aangerekend,2,",","")." €</td>";
				echo "</tr>";*/
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				$tebetalen=$totaal_huur + $vervoerkost + $tot_verkoop;
				echo "<td class=\"tblzonderlijnenlinks\">Te betalen op dit moment: </td><td class=\"tblzonderlijnenrechts\">".number_format($tebetalen,2,",","")." €</td>";
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Totaal betaald door ontlener: </td><td class=\"tblzonderlijnenrechts\">".number_format($tot_betaald,2,",","")." €</td>";
				if ($tot_betaald < $tot_aangerekend)
				{
					echo "<td class=\"tblzonderlijnenlinks\">Niet alle rekeningen zijn betaald</td>";
				}
				echo "</tr>";
				
				$saldotebetalen=$tot_betaald-$tebetalen;
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Saldo:  </td><td class=\"tblzonderlijnenrechts\"><b>".number_format($saldotebetalen,2,",","")." €</b></td>";
				/*if ($saldotebetalen<0)
				{
					echo "<td class=\"tblzonderlijnenlinks\">te betalen door ontlener</td>";
				}
				else
				{
					if ($saldotebetalen>0)
					{
						echo "<td class=\"tblzonderlijnenlinks\">terug te betalen aan ontlener</td>";
					}
				}*/
				echo "</tr>";
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">Reeds terug betaald:  </td><td class=\"tblzonderlijnenrechts\">".number_format($tot_terug,2,",","")." €</td>";
				echo "</tr>";
				
				$saldo=$saldotebetalen -$tot_terug;
				echo "<tr  class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\">SALDO:  </td><td class=\"tblzonderlijnenrechts\"><b>".number_format($saldo,2,",","")." €</b></td>";
				if ($saldo<0)
				{
					echo "<td class=\"tblzonderlijnenlinks\">nog te betalen door ontlener</td>";
				}
				else
				{
					if ($saldo>0)
					{
						echo "<td class=\"tblzonderlijnenlinks\">nog terug te betalen aan ontlener";
						if ($beschadigde_artikels==true)
						{
							echo ".  <span style=\"color:red\">LET op: er zijn beschadigde artikelen ingeleverd.</span>";
						}
						echo "</td>";
					}
				}
				echo "</tr>";
				echo "</table>";
				if ($_SESSION['ConsulentRecht']>="7")
				{
					echo "<input type=\"button\" onclick=\"extrabetaling('$bonnr')\" value=\"Betaling ingeven\">";
				}
				echo "</div>";
				echo "<div id=\"divBonOpmerking\">";
				$queryopmerking  = "select * from tbl_bonopmerking WHERE Bonnr='".$bonnr."' ORDER BY Datum";
				$resultopmerking = mysqli_query($link, $queryopmerking);
				$aantalrecords = mysqli_num_rows($resultopmerking);
				if ($aantalrecords>0)
				{
					echo "<h3>Opmerkingen</h3>";
					?>
					<table id="tblontlener" class="tblmetlijnenlinks">
						<th  class="tblmetlijnenlinks" width=100>Datum</th>
						<th  class="tblmetlijnenlinks" width=200>Consulent</th>
						<th  class="tblmetlijnenlinks" width=400>Opmerking</th>
					<?php
					
				
					
					while($rowopmerking = mysqli_fetch_assoc($resultopmerking))
					{
						$Datum=$rowopmerking['Datum'];
						$ConsulentNr=$rowopmerking['Consulent'];
						$Opmerking=$rowopmerking['Opmerking'];
						echo "<tr  class=\"tblmetlijnenlinks\">";
						echo "<td class=\"tblmetlijnenlinks\">$Datum</td><td class=\"tblmetlijnenlinks\">$arr_consulentvoornaam[$ConsulentNr] $arr_consulentnaam[$ConsulentNr]</td><td class=\"tblmetlijnenlinks\">$Opmerking</td>";
						echo "</tr>";
					}
					echo "</table>";
					
					
				}
				$consulentnr=$_SESSION['ConsulentNr'];
				echo "<br><input type=\"button\" onclick=\"BonOpmerkingToevoegen('$bonnr', '$consulentnr')\" style=\"cursor:pointer\" value=\"Opmerking toevoegen\">";
				echo "</div>";
				echo "<div id=\"divBon\"></div>";
			}
		}
	}
	else
	{
		header("Location: ./");
	}
		eind_tabel();
?>
			
			