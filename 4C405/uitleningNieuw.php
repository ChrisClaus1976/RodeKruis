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
		function zoekArtikels(artikelgroep) 
		{
			var xhttp = new XMLHttpRequest();
			artikelgroep = encodeURIComponent(artikelgroep);
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divArtikel").innerHTML = this.responseText;
				}
			};

			xhttp.open("GET", "ajax/uitleningArtikelZoeken.php?artikelgroep=" + artikelgroep , true);
			xhttp.send();
		}
		
		function selecteerArtikel(artikel) 
		{
			var xhttp = new XMLHttpRequest();
			artikel = encodeURIComponent(artikel);
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divArtikelPlus").innerHTML = this.responseText;
				}
			};

			xhttp.open("GET", "ajax/uitleningArtikelSelecteren.php?artikel=" + artikel , true);
			xhttp.send();
		}
		
		function artikelToevoegen(artikel) 
		{
			var xhttp = new XMLHttpRequest();
			artikel = encodeURIComponent(artikel);
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					//document.getElementById("divFormmelding").innerHTML = this.responseText;
					ontlener=this.responseText;
					//alert(ontlener);
					location.href = 'uitleningNieuw.php?ontlenernr=' + ontlener;
				}
			};
			
			xhttp.open("GET", "ajax/uitleningArtikelToevoegen.php?artikel=" + artikel , true);
			xhttp.send();
		}
		
		function artikelVerwijderen(artikel) 
		{
			var xhttp = new XMLHttpRequest();
			artikel = encodeURIComponent(artikel);
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					//document.getElementById("divFormmelding").innerHTML = this.responseText;
					ontlener=this.responseText;
					//alert(ontlener);
					location.href = 'uitleningNieuw.php?ontlenernr=' + ontlener;
				}
			};
			
			xhttp.open("GET", "ajax/uitleningArtikelVerwijderen.php?artikel=" + artikel , true);
			xhttp.send();
		}
		
		function Annuleren()
		{
			location.href = 'uitlening.php';
		}
		
		function afhaleropslaan()
		{
			afhaler=encodeURIComponent(document.getElementById('txtAfgehaaldNaam').value);
			afhaleradres=encodeURIComponent(document.getElementById('txtAfgehaaldAdres').value);
			afhalertelefoon=encodeURIComponent(document.getElementById('txtAfgehaaldTelefoon').value);
			var xhttp = new XMLHttpRequest();
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					if((this.responseText).trim() == '1')
					{
						//alert("De uitlening werd correct geregistreerd.");
						//location.href = 'uitlening.php';
					}
					else 
					{
						document.getElementById("divFormmelding").innerHTML = this.responseText;
					}
				}
			};
			
			xhttp.open("GET", "ajax/uitleningafhalerOpslaan.php?afhaler=" + afhaler + "&afhaleradres=" + afhaleradres +
			"&afhalertelefoon=" + afhalertelefoon, true);
			xhttp.send();
			
		}
		
		function afhalergemeenteopslaan()
		{
			afhalergemeente=encodeURIComponent(document.getElementById('selGemeente').value);
			var xhttp = new XMLHttpRequest();
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						if((this.responseText).trim() == '1')
						{
							//alert("De uitlening werd correct geregistreerd.");
							//location.href = 'uitlening.php';
						}
						else 
						{
							document.getElementById("divFormmelding").innerHTML = this.responseText;
						}
					}
				};
				
				xhttp.open("GET", "ajax/uitleningafhalerOpslaan.php?afhalergemeente=" + afhalergemeente , true);
				xhttp.send();
		}
		
		function Betaalmethode(betaalmethode)
		{
			if (betaalmethode!='')
			{
				var xhttp = new XMLHttpRequest();
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						document.getElementById("divBetaalmethode").innerHTML = this.responseText;
					}
				};
				
				xhttp.open("GET", "ajax/uitleningBetaalmethode.php?betaalmethode=" + betaalmethode , true);
				xhttp.send();
			}
			else
			{
				document.getElementById("divBetaalmethode").innerHTML = ""
			}
		}
		
		function uitleningOpslaan()
		{
			document.getElementById('txtAfgehaaldNaam').style.backgroundColor = '';
			document.getElementById('txtAfgehaaldAdres').style.backgroundColor = '';
			document.getElementById('txtAfgehaaldZoekGemeente').style.backgroundColor = '';
			document.getElementById('txtAfgehaaldTelefoon').style.backgroundColor = '';
			afhaler=encodeURIComponent(document.getElementById('txtAfgehaaldNaam').value);
			afhaleradres=encodeURIComponent(document.getElementById('txtAfgehaaldAdres').value);
			afhalergemeente=encodeURIComponent(document.getElementById('txtAfgehaaldZoekGemeente').value);
			afhalertelefoon=encodeURIComponent(document.getElementById('txtAfgehaaldTelefoon').value);
			var errors = false;
			if(document.getElementById('txtAfgehaaldNaam').value == '')
			{
				document.getElementById('txtAfgehaaldNaam').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtAfgehaaldAdres').value == '')
			{
				document.getElementById('txtAfgehaaldAdres').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtAfgehaaldZoekGemeente').value == '')
			{
				document.getElementById('txtAfgehaaldZoekGemeente').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtAfgehaaldTelefoon').value == '')
			{
				document.getElementById('txtAfgehaaldTelefoon').style.backgroundColor = 'red';
				errors = true;
			}
			if (errors==true)
			{
				alert("Gelieve de gegevens van de afhaler in te vullen.");
			}
			else
			{
				var xHTTP = new XMLHttpRequest();
				var txt;
				var antw = confirm("Zijn alle artikels ingegeven? Is deze bon compleet?");
				if (antw == true) 
				{
					cash=encodeURIComponent(document.getElementById('txtBetalingCash').value);
					overschrijving=encodeURIComponent(document.getElementById('txtBetalingOverschrijving').value);
					//cash=0;
					//overschrijving=0;
					betaalmethode=encodeURIComponent(document.getElementById('selBetaalmethode').value);
					var xhttp = new XMLHttpRequest();
					xhttp.onreadystatechange = function() 
					{
						if (this.readyState == 4 && this.status == 200) 
						{
							//document.getElementById("divFormmelding").innerHTML = xhttp.responseText;
							var obj = JSON.parse(this.responseText.trim());
							output = obj.output;
							status = obj.status;
							//alert(status);
							if(status == 1)
							{
								alert("De uitlening werd correct geregistreerd. Gelieve de bon " + output + " af te drukken.");
								bontonen(output);
								//alert("test");
								location.href = 'bonnen.php';
							}
							else 
							{
								document.getElementById("divFormmelding").innerHTML = output;
							}
						}
					};
					
					xhttp.open("GET", "ajax/uitleningOpslaan.php?betaalmethode=" + betaalmethode + "&cash=" + cash + "&overschrijving=" + overschrijving, true);
					xhttp.send();
				}
			}
		}
		
		function gemeentetonen()
		{
			var xhttp = new XMLHttpRequest();
			gemeente=encodeURIComponent(document.getElementById('txtAfgehaaldZoekGemeente').value);
			document.getElementById("divGemeente").innerHTML = '';
			if (gemeente!='')
			{
				document.getElementById("divGemeente").innerHTML = 'Even geduld, de gegevens worden opgevraagd ...';
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						document.getElementById("divGemeente").innerHTML = xhttp.responseText;
					}
				};
				
				xhttp.open("GET", "ajax/gemeente_tonen.php?gemeente=" +gemeente, true);
				xhttp.send();
			}
			else
			{
				document.getElementById("divGemeente").innerHTML = '';
			}
		}
		
		function bedrag_berekenen()
		{
			document.getElementById("divFormmelding").innerHTML = "";
			cash=encodeURIComponent(document.getElementById('txtBetalingCash').value);
			totaal=encodeURIComponent(document.getElementById('txtTotaal').value);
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
		
		function bontonen(bonnr)
		{
			window.open('bonpdf.php?bonnr=' + bonnr);
		}
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Uitlening', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_GET['ontlenernr']))
		{
			
			//var_dump($_SESSION);
			$ontlener=$_GET['ontlenernr'];
			$vrijwilliger='';
			$gift='';
			if (isset($_GET['vrijwilliger']))
			{
				$vrijwilliger=$_GET['vrijwilliger'];
			}
			if (isset($_SESSION['Uitlening']['vrijwilliger']))
			{
				$vrijwilliger=$_SESSION['Uitlening']['vrijwilliger'];
			}
			if (isset($_GET['gift']))
			{
				$gift=$_GET['gift'];
			}
			if (isset($_SESSION['Uitlening']['gift']))
			{
				$gift=$_SESSION['Uitlening']['gift'];
			}
			//echo "Vrijwilliger: $vrijwilliger - Gift: $gift<br>";
			$ConsulentNr=$_SESSION['ConsulentNr'];
			//echo "$ontlener<br>";
			$query  = "select * from tbl_ontlener WHERE OntlenerNr=$ontlener";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$OntlenerNr=$row['OntlenerNr'];
				$OntlenerNaam=$row['OntlenerNaam'];
				$OntlenerVoornaam=$row['OntlenerVoornaam'];
				$OntlenerStraat=$row['OntlenerStraat'];
				$OntlenerHuisnr=$row['OntlenerHuisnr'];
				$OntlenerBusnr=$row['OntlenerBusnr'];
				$OntlenerPostcode=$row['OntlenerPostcode'];
				$querygemeente  = "select * from tbl_gemeente WHERE Postcode ='$OntlenerPostcode' AND InGebruik='Ja'";
				$OntlenerGemeente="";
				$resultgemeente = mysqli_query($link, $querygemeente);
				while($rowgemeente= mysqli_fetch_assoc($resultgemeente))
				{
					$OntlenerGemeente=ucwords(mb_strtolower($rowgemeente['Gemeente']));
				}
				$OntlenerTelefoon=$row['OntlenerTelefoon'];
				$OntlenerReknr=$row['OntlenerReknr'];
				$OntlenerMailadres=$row['OntlenerMailadres'];
				$OntlenerGift=$row['OntlenerGift'];
				$OntlenerActiefVrijwilliger=$row['OntlenerActiefVrijwilliger'];
				echo "<b>Ontlener: </b>";
				echo "$OntlenerNaam $OntlenerVoornaam - $OntlenerStraat $OntlenerHuisnr $OntlenerBusnr - $OntlenerPostcode $OntlenerGemeente";
				echo " - Telefoon: $OntlenerTelefoon - Reknr: $OntlenerReknr - Mailadres: $OntlenerMailadres<br>";
				$kortingwaarborg=0;
				$kortinghuur=0;
				$kortingvervoer=0;
				$kortingreden='';
				$kortingnr='';
				$vervoeraanrekenen='';
				if ($gift!='' || $vrijwilliger!='')
				{
					if ($gift!='')
					{
						$query = "select * from tbl_parameter ";
						$result = mysqli_query($link, $query);
						while($row = mysqli_fetch_assoc($result))
						{
							$kortingwaarborg=$row['GiftKortingWaarborg'];
							$kortinghuur=$row['GiftKortingHuur'];
							$kortingvervoer=$row['GiftKortingVervoer'];
						}
						$kortingreden="Gift gedaan";
						$kortingnr=$gift;
					}
					if ($vrijwilliger!='')
					{
						$query = "select * from tbl_parameter ";
						$result = mysqli_query($link, $query);
						while($row = mysqli_fetch_assoc($result))
						{
							$kortingwaarborg=$row['VrijwilligerKortingWaarborg'];
							$kortinghuur=$row['VrijwilligerKortingHuur'];
							$kortingvervoer=$row['VrijwilligerKortingVervoer'];
						}
						$kortingreden="Actief vrijwilliger";
						$kortingnr=$vrijwilliger;
					}
					if ($kortingwaarborg<>0)
					{
						echo "Korting wordt toegekend (".number_format($kortinghuur,2,",","")." %) op huurprijs en (".number_format($kortingwaarborg,2,",","")." %) op waarborg. ($kortingreden)<br>";
					}
					else
					{
						echo "Korting wordt toegekend (".number_format($kortinghuur,2,",","")." %) op huurprijs ($kortingreden).<br>";
					}
				}
				?>
					<table id="tbluitleningartikels" class="tblzonderlijnenlinks">
						
				<?php
				$afhaler='';
				if (isset($_SESSION['Uitlening']['afhaler']))
				{
					$afhaler=$_SESSION['Uitlening']['afhaler'];
				}
				$afhaleradres='';
				if (isset($_SESSION['Uitlening']['afhaleradres']))
				{
					$afhaleradres=$_SESSION['Uitlening']['afhaleradres'];
				}
				$afhalergemeente='';
				if (isset($_SESSION['Uitlening']['afhalergemeente']))
				{
					$afhalergemeente=$_SESSION['Uitlening']['afhalergemeente'];
				}
				$afhalertelefoon='';
				if (isset($_SESSION['Uitlening']['afhalertelefoon']))
				{
					$afhalertelefoon=$_SESSION['Uitlening']['afhalertelefoon'];
				}
				echo "<tr><td>Afgehaald door:</td><td><input id=\"txtAfgehaaldNaam\" value=\"$afhaler\" size=\"25\" type=\"text\";\" onkeyup=\"afhaleropslaan();\" autofocus></td>";
				echo "<td><p class=\"opmerking\">Vul hier de gegevens in van diegene die de artikels komt afhalen.</p></td></tr>";
				echo "<tr><td>Adres</td><td><input id=\"txtAfgehaaldAdres\" value=\"$afhaleradres\" size=\"25\" type=\"text\";\" onkeyup=\"afhaleropslaan();\"></td></tr>";
				echo "<tr><td>Gemeente</td><td><input id=\"txtAfgehaaldZoekGemeente\" value=\"$afhalergemeente\" size=\"25\" type=\"text\";\" onkeyup=\"gemeentetonen();\"></td>";
				echo "<td><div id=\"divGemeente\">";
				if ($afhalergemeente<>'')
				{
					echo "<script>gemeentetonen()</script>";
				}
				echo "</div></td>";
				echo "</tr>";
				echo "<tr><td>Telefoon</td><td><input id=\"txtAfgehaaldTelefoon\" value=\"$afhalertelefoon\" size=\"25\" type=\"text\";\" onkeyup=\"afhaleropslaan();\"></td></tr>";
				echo "</table>";
				echo "<h2>Artikels</h2>";
				echo "<table><tr>";
				echo "<td>Artikel:</td><td>Nr:</td></tr>";
				echo "<tr><td><div id=\"divArtikelgroep\">";
				$query  = "select * from tbl_artikelgroep where ArtikelGroepInGebruik='J' order by ArtikelGroepOmschrijving";
				$query = "select DISTINCT tbl_artikelgroep.ArtikelGroepNr, tbl_artikelgroep.ArtikelGroepOmschrijving  from tbl_artikelgroep

				inner join tbl_artikel on tbl_artikelgroep.ArtikelGroepNr = tbl_artikel.ArtikelGroepNr


				where tbl_artikelgroep.ArtikelGroepInGebruik='J' and tbl_artikel.ArtikelStock>0

				order by tbl_artikelgroep.ArtikelGroepOmschrijving";
				$result = mysqli_query($link, $query);
				echo "<select id=\"selArtikelGroep\" onChange=\"zoekArtikels(this.value);\">";
				echo "<option value=\"\" selected></option>";
				while($row = mysqli_fetch_assoc($result))
				{
					$artikelgroepnr=$row['ArtikelGroepNr'];
					$artikelgroepomschrijving=$row['ArtikelGroepOmschrijving'];
					echo "<option value=\"".$artikelgroepnr."\">".$artikelgroepomschrijving."</option>";
				}
				echo "</select>";
				echo "</div></td>";
				echo "<td><div id=\"divArtikel\"></div></td>";
				echo "<td><div id=\"divArtikelPlus\"></div></td>";
				echo "</tr></table>";
				if (isset($_SESSION['Uitlening']) && isset($_SESSION['Uitlening']['ontlener']))
				{
					// er zijn al gegevens ingevuld
					//artikels tonen			
					$tot_waarborg=0;
					$tot_huur=0;
					$tot_verkoop=0;
					$artikels=$_SESSION['Uitlening']['artikels'];
					?>
					<table id="tbluitleningartikels" class="tblmetlijnenlinks">
						<th  class="tblmetlijnenlinks" width=200 text-align:left>Artikel</th>
						<th  class="tblmetlijnenrechts" width=100>Waarborg</th>
						<th  class="tblmetlijnenrechts" width=100>Huur</th>
						<th  class="tblmetlijnenrechts" width=100>Verkoop</th>
					<?php
					foreach ($artikels as $artikel)
					{
						$query  = "select * from tbl_artikel WHERE ArtikelNr='$artikel'";
						$result = mysqli_query($link, $query);
						while($row = mysqli_fetch_assoc($result))
						{
							$ArtikelNr=$row['ArtikelNr'];
							$ArtikelGroepNr=$row['ArtikelGroepNr'];
							$ArtikelVolgnr=$row['ArtikelVolgnr'];
							$querygroep  = "select * from tbl_artikelgroep WHERE ArtikelGroepNr='$ArtikelGroepNr'";
							$resultgroep = mysqli_query($link, $querygroep);
							while($rowgroep = mysqli_fetch_assoc($resultgroep))
							{
								$ArtikelGroepNr=$rowgroep['ArtikelGroepNr'];
								$ArtikelGroepOmschrijving=$rowgroep['ArtikelGroepOmschrijving'];
								$ArtikelGroepWaarborg=$rowgroep['ArtikelGroepWaarborg'];
								$ArtikelGroepHuur=$rowgroep['ArtikelGroepHuur'];
								$ArtikelGroepVerkoop=$rowgroep['ArtikelGroepVerkoop'];
								$ArtikelGroepVervoer=$rowgroep['ArtikelGroepVervoer'];
								$ArtikelGroepVerbruiksartikel=$rowgroep['ArtikelGroepVerbruiksartikel'];
							}
							
							//vervoer aanrekenen?
							if ($ArtikelGroepVervoer=="J")
							{
								$_SESSION['Uitlening']['vervoeraanrekenen']=$ArtikelGroepVervoer;
							}
							if ($ArtikelGroepVerbruiksartikel=="J")
							{
								$artikelomschr=$ArtikelGroepOmschrijving;
							}
							else
							{
								$artikelomschr=$ArtikelGroepOmschrijving." ".$ArtikelVolgnr;
							}
							
						}
						echo "<tr>";
						echo "<td class=\"tblmetlijnenlinks\">$artikelomschr</td>";
						if ($ArtikelGroepWaarborg=='')
						{
							echo "<td class=\"tblmetlijnenrechts\"></td>";
						}
						else
						{
							echo "<td class=\"tblmetlijnenrechts\">".number_format($ArtikelGroepWaarborg,2,",","")."</td>";
							$tot_waarborg=$tot_waarborg + $ArtikelGroepWaarborg;
						}
						if ($ArtikelGroepHuur=='')
						{
							echo "<td class=\"tblmetlijnenrechts\"></td>";
						}
						else
						{
							echo "<td class=\"tblmetlijnenrechts\">".number_format($ArtikelGroepHuur,2,",","")."</td>";
							$tot_huur = $tot_huur + $ArtikelGroepHuur;
						}
						if ($ArtikelGroepVerkoop=='')
						{
							echo "<td class=\"tblmetlijnenrechts\"></td>";
						}
						else
						{
							echo "<td class=\"tblmetlijnenrechts\">".number_format($ArtikelGroepVerkoop,2,",","")."</td>";
							$tot_verkoop= $tot_verkoop + $ArtikelGroepVerkoop;
						}
						echo "<td class=\"tblmetlijnenrechts\">";
						echo "<input type=\"image\" src=\"pictures/min.jpg\" height=15px onclick=\"artikelVerwijderen('$artikel')\">";
						echo "</td>";
						echo "</tr>";
					}
					echo "<tr>";
					if ($kortingwaarborg>0 || $kortinghuur>0)
					{
						echo "<td></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\"><b>Te betalen</b></td>";
					}
					echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_waarborg,2,",","")."</b></td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_huur,2,",","")."</b></td>";
					echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_verkoop,2,",","")."</b></td>";
					echo "</tr>";
					if ($kortingwaarborg>0 || $kortinghuur>0)
					{
						echo "</td><td class=\"tblmetlijnenrechts\">Korting:</td>";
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
						echo "</tr>";
						echo "<tr><td class=\"tblmetlijnenrechts\"><b>Te betalen</b></td>";
						$kortingwaarborgbedrag= $tot_waarborg * $kortingwaarborg / 100;
						$tot_waarborg = $tot_waarborg - $kortingwaarborgbedrag; 
						$kortinghuurbedrag= $tot_huur * $kortinghuur / 100;
						$tot_huur = $tot_huur - $kortinghuurbedrag; 
						echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_waarborg,2,",","")."</b></td>";
						echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_huur,2,",","")."</b></td>";
						echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($tot_verkoop,2,",","")."</b></td>";
						echo "</tr>";
					}
					//vervoer aanrekenen?
					if ($_SESSION['Uitlening']['vervoeraanrekenen']=='J')
					{
						$query = "select * from tbl_parameter ";
						$result = mysqli_query($link, $query);
						while($row = mysqli_fetch_assoc($result))
						{
							$PrijsVervoer=$row['PrijsVervoer'];
							$PrijsKmVervoer=$row['PrijsKmVervoer'];
						}
						$query = "select * from tbl_gemeente WHERE Postcode = $OntlenerPostcode ";
						$result = mysqli_query($link, $query);
						while($row = mysqli_fetch_assoc($result))
						{
							$Km=$row['Km'];
						}
						$vervoerprijs=($Km*$PrijsKmVervoer + $PrijsVervoer) * 2;
						$vervoerkorting = $vervoerprijs * $kortingvervoer / 100;
						$tot_vervoer= $vervoerprijs - $vervoerkorting;
						echo "<tr><td class=\"tblmetlijnenrechts\">Vervoerskosten</td><td class=\"tblmetlijnenrechts\"><b>".number_format($tot_vervoer,2,",","")." €</b></td>";
						if ($kortingvervoer>0)
						{
							echo "<td class=\"tblmetlijnenmlinks\" colspan=3>Korting op vervoer toegekend van $kortingvervoer % op ".number_format($vervoerprijs,2,",","")." €</td>";
						}
						echo "</tr>";
					}
					else
					{
						$tot_vervoer=0;
					}
					$_SESSION['Uitlening']['vervoer']=$tot_vervoer;
					//totaal berekenen
					$totaal=$tot_waarborg + $tot_huur + $tot_verkoop + $tot_vervoer;
					echo "<tr height=25><td class=\"tblzonderlijnenrechts\"> </td></tr>";
					echo "<tr><td class=\"tblmetlijnenrechts\"><b>Totaal incl. BTW</b></td><td class=\"tblmetlijnenrechts\"><b>".number_format($totaal,2,",","")." €</b></td></tr>";
					echo "</table>";
					$_SESSION['Uitlening']['totaal']=$totaal;
					//var_dump($artikels);
					if ($totaal>0)
					{
						echo "<br>Betaalmethode: ";
						$querybetaalmethode  = "select * from tbl_betaalmethode WHERE BetaalmethodeInGebruik='J' order by Betaalmethode";
						$resultbetaalmethode = mysqli_query($link, $querybetaalmethode);
						echo "<select id=\"selBetaalmethode\" onChange=\"Betaalmethode(this.value);\">";
						echo "<option value=\"\" selected></option>";
						while($rowbetaalmethode = mysqli_fetch_assoc($resultbetaalmethode))
						{
							$BetaalmethodeNr=$rowbetaalmethode['BetaalmethodeNr'];
							$Betaalmethode=$rowbetaalmethode['Betaalmethode'];
							echo "<option value=\"$BetaalmethodeNr\">$Betaalmethode</option>";
						}
						echo "</select>";
						echo "<div id=\"divBetaalmethode\"></div>";
						echo "<div id=\"divBetaling\"></div>";
					}
				}
				else
				{
					//er zijn nog geen gegevens ingevuld
					$_SESSION['Uitlening']=array();
					$_SESSION['Uitlening']['ontlener']=$OntlenerNr;
					$_SESSION['Uitlening']['artikels']=array();
					$_SESSION['Uitlening']['kortingwaarborg']=$kortingwaarborg;
					$_SESSION['Uitlening']['kortinghuur']=$kortinghuur;
					$_SESSION['Uitlening']['kortingvervoer']=$kortingvervoer;
					$_SESSION['Uitlening']['kortingreden']=$kortingreden;
					$_SESSION['Uitlening']['kortingnr']=$kortingnr;
					$_SESSION['Uitlening']['gift']=$gift;
					$_SESSION['Uitlening']['vrijwilliger']=$vrijwilliger;
					$_SESSION['Uitlening']['vervoeraanrekenen']=$vervoeraanrekenen;
				}
				echo "<br><br><input type=\"button\" onclick=\"Annuleren()\" value=\"Annuleren\">";
			}
		}
		else
		{
			//header("Location: ./");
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
	echo "<div id=\"divFormmelding\"></div>";
	eind_tabel();
?>