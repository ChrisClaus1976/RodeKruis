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
		function beschadigdaanpassen()
		{
			var xhttp = new XMLHttpRequest();
			if (document.getElementById("chkonbeschadigd").checked)
			{
				beschadigd='N';
			}
			else
			{
				beschadigd='J';
			}
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					//document.getElementById("divUitleendienst").innerHTML = this.responseText;
					if((this.responseText).trim() == '1')
					{
						location.href = 'inleveringbon.php?bonnr=' + bonnr;
					}
				}
			};
			
			xhttp.open("GET", "ajax/inleveringBeschadigd.php?beschadigd=" + beschadigd , true);
			xhttp.send();
		}
		
		function artikelToevoegen(bonnr) 
		{
			var xhttp = new XMLHttpRequest();
			//artikel = encodeURIComponent(artikel);
			artikel=encodeURIComponent(document.getElementById('selArtikel').value);
			//alert(artikel);
			if (artikel!='')
			{
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//document.getElementById("divUitleendienst").innerHTML = this.responseText;
						if((this.responseText).trim() == '1')
						{
							location.href = 'inleveringbon.php?bonnr=' + bonnr;
						}
					}
				};
				
				xhttp.open("GET", "ajax/inleveringArtikelToevoegen.php?artikel=" + artikel , true);
				xhttp.send();
			}
		}		
		
		function artikelVerwijderen(bonnr) 
		{
			var xhttp = new XMLHttpRequest();
			//artikel = encodeURIComponent(artikel);
			artikel=encodeURIComponent(document.getElementById('selArtikelterug').value);
			//alert(artikel);
			if (artikel!='')
			{
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//document.getElementById("divUitleendienst").innerHTML = this.responseText;
						if((this.responseText).trim() == '1')
						{
							location.href = 'inleveringbon.php?bonnr=' + bonnr;
						}
					}
				};
				
				xhttp.open("GET", "ajax/inleveringArtikelVerwijderen.php?artikel=" + artikel , true);
				xhttp.send();
			}
		}	
		
		function herlaad(bonnr)
		{
			location.href = 'inleveringbon.php?bonnr=' + bonnr;
		}
		
		function artikelInleveren(bonnr) 
		{
			var xhttp = new XMLHttpRequest();
			if (document.getElementById("chkonbeschadigd").checked)
			{
				beschadigd='N';
			}
			else
			{
				beschadigd='J';
			}
			//alert(beschadigd);
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divArtikelInleveren").innerHTML = this.responseText;
				}
			};
			
			xhttp.open("GET", "ajax/inleveringArtikelInleveren.php?beschadigd=" + beschadigd, true);
			xhttp.send();
		}
		
		function opslaan(bonnr) 
		{
			var xhttp = new XMLHttpRequest();
			var antw = confirm("Zijn alle artikels ingegeven? Is deze inlevering compleet?");
			if (antw == true) 
			{
				cash=encodeURIComponent(document.getElementById('txtBetalingCash').value);
				//alert(cash);
				//alert("opslaan " + bonnr);
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						document.getElementById("divUitleendienst").innerHTML = this.responseText;
						var obj = JSON.parse(this.responseText.trim());
						output = obj.output;
						status = obj.status;
						//bon = obj.bon;
						datum = obj.datum;
						//alert(status);
						if(status == 1)
						{
							alert("De inlevering werd correct geregistreerd. Gelieve de bon af te drukken.");
							bontonen(output, datum);
							//alert("test");
							//location.href = 'bonnen.php';
							location.href = 'bon.php?bonnr=' + bonnr;
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = output;
						}
					}
				};
				
				xhttp.open("GET", "ajax/inleveringOpslaan.php?bonnr=" + bonnr + "&cash=" + cash, true);
				xhttp.send();
			}
		}
		
		function bedrag_berekenen(totaal)
		{
			//alert(totaal);
			document.getElementById("divUitleendienst").innerHTML = "";
			cash=encodeURIComponent(document.getElementById('txtBetalingCash').value);
			var xhttp = new XMLHttpRequest();
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divBedrag").innerHTML = this.responseText;
				}
			};
			xhttp.open("GET", "ajax/uitleningBedragBerekenen.php?totaal=" + totaal + "&cash=" + cash , true);
			xhttp.send();
		}
		
		function bontonen(bonnr, datum)
		{
			window.open('inleveringbonpdf.php?bonnr=' + bonnr + "&datum=" + datum);
		}
		
		function OntlenerWijzig(ontlener)
		{
			location.href = 'ontlener.php?ontlener=' + ontlener;
		}
		
		function bonterug(bonnr)
		{
			location.href = 'bon.php?bonnr=' + bonnr;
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
			if(isset($_SESSION['Inlevering']))
			{
				if(isset($_SESSION['Inlevering']['bonnr']))
				{
					//reeds op deze pagina geweest voor deze bon
					if ($_SESSION['Inlevering']['bonnr']==$bonnr)
					{
						//echo "sessie ok<br>";
					}
					else
					{
						//echo "andere bonnnr<br>";
						echo "<script>location.href = 'bonnen.php'</script>";
					}
				}
				else
				{
					$_SESSION['Inlevering']['bonnr']=$bonnr;
					$_SESSION['Inlevering']['aantal_artikels']=0;
					//echo "1<br>";
				}
			}
			else
			{
				$_SESSION['Inlevering']['bonnr']=$bonnr;
				$_SESSION['Inlevering']['aantal_artikels']=0;
				//echo "2<br>";
			}
			echo "<h2>Inlevering bon $bonnr</h2>";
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
					}
					$OntlenerTelefoon=$rowontlener['OntlenerTelefoon'];
					$OntlenerReknr=$rowontlener['OntlenerReknr'];
					$OntlenerMailadres=$rowontlener['OntlenerMailadres'];
					$OntlenerGift=$rowontlener['OntlenerGift'];
					$OntlenerActiefVrijwilliger=$rowontlener['OntlenerActiefVrijwilliger'];
				}
				echo "Datum uitlening: $BonDatumUitlening";
				if ($BonDatumInlevering!="")
				{
					echo " - Datum inlevering: $BonDatumInlevering";
				}
				
				if ($BonDatumInlevering!="")
				{
					$date1=date_create($BonDatumInlevering);
				}
				else
				{
					$date1=date_create($datum);
				}
				
				$date2=date_create($BonDatumUitlening);
				$aantaldagen=date_diff($date1,$date2);
				$aantaldag=$aantaldagen->format("%a");
				$aantalperiodes=ceil($aantaldag / $PeriodeHuur);
				if ($aantalperiodes==0)
				{
					$aantalperiodes=1;
				}
				echo " - Aantal periodes: $aantalperiodes";
				$_SESSION['Inlevering']['aantalperiodes']=$aantalperiodes;
				echo "<br><br>";
				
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
				
				$tot_waarborg=0;
				$tot_huur=0;
				$tot_verkoop=0;
				$totaal_huur=0;
				$vervoeraanrekenen=false;
				
				
				$arr_bonlijnartikelnr=array();
				$arr_bonlijnartikel=array();
				$aantal_bonlijnartikel=0;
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
					$artikel=$arr_artikel[$ArtikelNr];
					if ($arr_artikelvervoer[$ArtikelNr]=="J")
					{
						$vervoeraanrekenen=true;
					}
					if ($DatumInlevering!="")
					{
						
					}
					else
					{
						$arr_bonlijnartikelnr[$aantal_bonlijnartikel]=$ArtikelNr;
						$arr_bonlijnartikel[$aantal_bonlijnartikel]=$artikel;
						$aantal_bonlijnartikel++;
					}

					
				}
				?>
				<table id="tblartikels" class="tblmetlijnenlinks">
					<th  class="tblzonderlijnenmidden" width=250>Openstaande artikels</th>
					<th  class="tblzonderlijnenmidden" width=50> </th>
					<th  class="tblzonderlijnenmidden" width=250>Terug gebrachte artikels</th>
				<?php
				echo "<tr  class=\"tblzonderlijnenmidden\">";
				echo "<td class=\"tblzonderlijnenmidden\">";
				echo "<div id=\"divOpenstaande\">";
				
				if ($aantal_bonlijnartikel>5)
				{
					$aantal1=$aantal_bonlijnartikel+1;
					echo "<select id=\"selArtikel\" size=\"$aantal1\" style=\"width: 400px\"   >";
				}
				else
				{
					echo "<select id=\"selArtikel\" size=\"5\" style=\"width: 400px\" >";
				}
				//echo "<option value=\"\"></option>";
				$arr_artikelsterug=array();
				if (isset($_SESSION['Inlevering']['artikelnr']))
				{
					$arr_artikelsterug=$_SESSION['Inlevering']['artikelnr'];
				}
				for ($x = 0; $x < $aantal_bonlijnartikel; $x++) 
				{
					$artikelnr=$arr_bonlijnartikelnr[$x];
					$artikel=$arr_bonlijnartikel[$x];
					if ($arr_artikelverbruik[$artikelnr]!="J")
					{
						if (in_array($artikelnr,$arr_artikelsterug))
						{
							//niets doen
						}
						else
						{
							echo "<option value=\"$artikelnr\">$artikel</option>";
						}
					}
				}
				echo "</select>";
				echo "</div>";
				echo "</td>";
				echo "<td class=\"tblzonderlijnenmidden\">";
				echo "<div id=\"divKnoppen\">";
				echo "<input type=\"button\" onclick=\"artikelToevoegen('$bonnr')\" value=\"-->\">";
				echo "<br><br><input type=\"button\" onclick=\"artikelVerwijderen('$bonnr')\" value=\"<--\">";
				echo "</div>";
				echo "</td>";
				echo "<td class=\"tblzonderlijnenmidden\">";
				echo "<div id=\"divTerug\">";
				if ($aantal_bonlijnartikel>5)
				{
					$aantal1=$aantal_bonlijnartikel+1;
					echo "<select id=\"selArtikelterug\" size=\"$aantal1\" style=\"width: 400px\"  >";
				}
				else
				{
					echo "<select id=\"selArtikelterug\" size=\"5\" style=\"width: 400px\"   >";
				}

				$aantal_artikelsterug=$_SESSION['Inlevering']['aantal_artikels'];
				//echo "<script>alert($aantal_artikelsterug)</script>";
				for ($x = 1; $x <= $aantal_artikelsterug; $x++) 
				{
					$artikelnr=$_SESSION['Inlevering']['artikelnr'][$x];
					$artikel=$_SESSION['Inlevering']['artikel'][$x];
					echo "<option value=\"$artikelnr\">$artikel</option>";
				}
				echo "</select>";
				echo "</div>";
				echo "</td></table>";
				
				echo "<div id=\"divArtikelInleveren\">";
				echo "<br>De materialen werden onbeschadigd ingeleverd. ";
				//beschadigd
				$beschadigd="N";
				if (isset($_SESSION['Inlevering']['beschadigd']))
				{
					$beschadigd=$_SESSION['Inlevering']['beschadigd'];
				}
				if ($beschadigd=="J")
				{
					echo "<input type=\"checkbox\" name=\"chkonbeschadigd\" id=\"chkonbeschadigd\" onclick=\"beschadigdaanpassen()\"><br>";
				}
				else
				{
					echo "<input type=\"checkbox\" name=\"chkonbeschadigd\" id=\"chkonbeschadigd\" onclick=\"beschadigdaanpassen()\" checked><br>";
				}
				echo "<br>";
				echo "<input type=\"button\" onclick=\"artikelInleveren('$bonnr')\" value=\"Inleveren\">";
				echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"bonterug('$bonnr')\" value=\"Terug\">";
				echo "</div>";
				//if (isset($_SESSION['Inlevering']['aantal_artikels']) && $_SESSION['Inlevering']['aantal_artikels']>0)
				//{
				//	echo "<script>artikelInleveren('$bonnr')</script>";
				//}
			}	
		}
		else
		{
			echo "<script>location.href = 'bonnen.php'</script>";
		}
		
		echo "<div id=\"divBetaalmethode\"></div>";
		echo "<div id=\"divUitleendienst\"></div>";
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