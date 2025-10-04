<?php
	session_name('RKUitleendienst');
	session_start();
	require_once dirname(__FILE__).'/vendor/autoload.php';

	use Spipu\Html2Pdf\Html2Pdf;
	use Spipu\Html2Pdf\Exception\Html2PdfException;
	use Spipu\Html2Pdf\Exception\ExceptionFormatter;
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	
	if (isset($_SESSION['ConsulentNr']))
	{
		if(	isset($_GET['bonnr']) && $_GET['bonnr'] != '')
		{
			$bonnr=$_GET['bonnr'];
			try 
			{
				include('includes/db_conn.php');
				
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

				//artikelgroepen ophalen
				$arr_artikelgroep=array();
				$arr_artikelgroepvervoer=array();
				$query  = "select * from tbl_artikelgroep ORDER BY ArtikelGroepNr";
				$result = mysqli_query($link, $query);
				while($row = mysqli_fetch_assoc($result))
				{
					$ArtikelGroepNr=$row['ArtikelGroepNr'];
					$ArtikelGroepOmschrijving=$row['ArtikelGroepOmschrijving'];
					$ArtikelGroepVervoer=$row['ArtikelGroepVervoer'];
					$arr_artikelgroep[$ArtikelGroepNr]=$ArtikelGroepOmschrijving;
					$arr_artikelgroepvervoer[$ArtikelGroepNr]=$ArtikelGroepVervoer;
				}
				
				//artikelen ophalen
				$arr_artikel=array();
				$arr_artikelvervoer=array();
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
				}
				
				//consulenten ophalen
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
				
				
				$aantalopeningsuren=0;
				$htmlAfdelingsgegevens = "Rode Kruis afdeling $AfdelingNaam<br>$AfdelingStraat<br>$AfdelingPostcode $AfdelingGemeente<br>Tel. $AfdelingTelefoon";
				$htmlAfdelingsgegevens = '<table cellspacing="0" cellpadding="0">
										
					<tr><td height="15" border="0">Rode Kruis afdeling '.$AfdelingNaam.'</td></tr>
					<tr><td height="15" border="0">'.$AfdelingStraat.'</td></tr>
					<tr><td height="15" border="0">'.$AfdelingPostcode.' '.$AfdelingGemeente.'</td></tr>
					<tr><td height="15" border="0">Tel. '.$AfdelingTelefoon.'</td></tr>
					</table>';
				$htmlOpeningsuren ='<table cellspacing="0" cellpadding="0">
					<tr border="0">
					<th border="0" width="100" ></th>
					<th border="0" width="50" align="right" ></th>
					<th border="0" width="10" align="center" ></th>
					<th border="0" width="40" align="right" ></th>
					</tr>
				';
				$queryopeningsuren  = "select * from tbl_openingsuren WHERE InGebruik='J' ORDER BY Openingsuren";
				$resultopeningsuren = mysqli_query($link, $queryopeningsuren);
				while($rowopeningsuren = mysqli_fetch_assoc($resultopeningsuren))
				{
					$OpeningsurenDag=$rowopeningsuren['Dag'];
					$OpeningsurenVan=$rowopeningsuren['Van'];
					$OpeningsurenTot=$rowopeningsuren['Tot'];
					$aantalopeningsuren++;
					$htmlOpeningsuren = $htmlOpeningsuren.'
					<tr><td height="15" border="0">'.$OpeningsurenDag.'</td><td height="15" border="0" align="right">'.$OpeningsurenVan.'</td><td height="15" border="0" align="right">-</td><td height="15" border="0" align="right">'.$OpeningsurenTot.'</td></tr>';
				}
				$htmlOpeningsuren = $htmlOpeningsuren.'</table>';
				
				$htmlHoofding =  '<table cellspacing="0" cellpadding="2" style="width: 100%; valign: top; border: none 1px black;">
						<tr style="valign: top;">
							<td  style="text-align: center; vertical-align: top; width: 20%" rowspan="2"><br><img src='.$Logo.' width="100" border="0";></td>
							<td style="text-align: left;  width: 50%"><h2  style="margin-bottom: 0">Uitleendienst</h2></td>
							<td style="text-align: center;    width: 30%"><h4  style="margin-bottom: 0">Openingsuren</h4></td>
						</tr>
						<tr>
							
							<td style="text-align: left;   vertical-align: top;   width: 50%">'.$htmlAfdelingsgegevens.'</td>
							<td style="text-align: right;   vertical-align: top;   width: 30%">'.$htmlOpeningsuren.'</td>
						</tr>
					 </table>';
				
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
					//echo "*$BonAfgehaaldDoorPostcode*<br>";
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
					$kortingvervoer=$rowbon['BonKortingVervoer'];
					$kortingwaarborg=$rowbon['BonKortingWaarborg'];
					$kortinghuur=$rowbon['BonKortingHuur'];
					$BonKortingReden=$rowbon['BonKortingReden'];
					//$kortingwaarborg=0;
					//$kortinghuur=0;
				}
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
						$OntlenerGemeente=$rowgemeente['Gemeente'];
					}
					$OntlenerTelefoon=$rowontlener['OntlenerTelefoon'];
					$OntlenerReknr=$rowontlener['OntlenerReknr'];
					$OntlenerMailadres=$rowontlener['OntlenerMailadres'];
					$OntlenerGift=$rowontlener['OntlenerGift'];
					$OntlenerActiefVrijwilliger=$rowontlener['OntlenerActiefVrijwilliger'];
					if (is_null($OntlenerMailadres))
					{
						$OntlenerMailadres='';
					}
					if (is_null($OntlenerReknr))
					{
						$OntlenerReknr='';
					}
					
				}
				$htmlBongegevens = '<table style="width: 100%; border: none 1px black;">
					<tr>
						<td style="text-align:left; width:50%" ><h3>Huurovereenkomst</h3></td>
						<td style="text-align:right; width:50%"><h3>Bon '.$bonnr.'</h3></td>
					</tr>
					</table>
					
					<table style="width: 100%; border: none 1px black;">
					<tr height="12"><td width="100"><u>Ontlener</u></td></tr>
					<tr height="12"><td width="70">Naam:</td><td>'.$OntlenerNaam.' '.$OntlenerVoornaam.'</td></tr>
					<tr height="12"><td width="70">Adres:</td><td>'.$OntlenerStraat.' '.$OntlenerHuisnr.' '.$OntlenerBusnr.'</td></tr>
					<tr height="12"><td width="70">Plaats:</td><td width="200" height="12">'.$OntlenerPostcode.' '.$OntlenerGemeente.'</td><td width="70">Rekeningnr:</td><td width="300" height="12">'.$OntlenerReknr.'</td></tr>
					<tr height="12"><td width="70">Telefoon:</td><td width="200" height="12">'.$OntlenerTelefoon.'</td><td width="70">Mailadres:</td><td width="300" height="12">'.$OntlenerMailadres.'</td></tr>
					<tr height="12"><td width="70"> </td></tr>
					<tr height="12"><td width="100"><u>Afgehaald door</u></td></tr>
					<tr height="12"><td width="70">Naam:</td><td width="300" height="12">'.$BonAfgehaaldDoor.'</td></tr>
					<tr height="12"><td width="70">Adres:</td><td width="300" height="12">'.$BonAfgehaaldDoorAdres.'</td></tr>
					<tr height="12"><td width="70">Plaats:</td><td width="300"  height="12">'.$BonAfgehaaldDoorPostcode.' '.$BonAfgehaaldDoorGemeente.'</td></tr>
					<tr height="12"><td width="70" height="12">Telefoon:</td><td width="300" height="12">'.$BonAfgehaaldDoorTelefoon.'</td><td width="100">Datum uitlening:</td><td>'.$BonDatumUitlening.'</td></tr>
					</table>
					
					<br><br>Verklaart de volgende materialen te hebben ontvangen en akkoord te gaan met de huurvoorwaarden.<br>
					De huurtarieven zijn berekend voor '.$PeriodeHuur.' dagen.<br><br>';
				
				$htmlBonLijnen = '
					<table cellspacing="0" cellpadding="2">
					<tr border="1" height="20"><th border="1" width="250" height="20">Artikel</th>
					<th border="1" width="90" align="right" height="20">Waarborg</th>
					<th border="1" width="100" align="right" height="20">Huur / '.$PeriodeHuur.' d</th>
					<th border="1" width="90" align="right" height="20">Verkoop </th></tr>
					
				';
				$tot_waarborg=0;
				$tot_huur=0;
				$tot_verkoop=0;
				$vervoeraanrekenen=false;
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' ORDER BY LijnNr";
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$ArtikelNr=$rowbonlijn['ArtikelNr'];
					$ArtikelDatumTerug=$rowbonlijn['DatumInlevering'];
					$Waarborg=$rowbonlijn['WaarborgPrijs'];
					$Huur=$rowbonlijn['HuurPrijs'];
					$Verkoop=$rowbonlijn['VerkoopPrijs'];
					$tot_waarborg=$tot_waarborg + $Waarborg;
					$tot_huur=$tot_huur + $Huur;
					$tot_verkoop=$tot_verkoop + $Verkoop;
					$artikel=$arr_artikel[$ArtikelNr];
					if ($arr_artikelvervoer[$ArtikelNr]=="J")
					{
						$vervoeraanrekenen=true;
					}
					$htmlBonLijnen = $htmlBonLijnen.'<tr height="20"><td height="20" border="1">'.$artikel.'</td>
					<td align="right" height="20" border="1">';
					if ($Waarborg>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.number_format($Waarborg,2,",","").' €';
					}
					$htmlBonLijnen = $htmlBonLijnen.'</td><td align="right" height="20" border="1">';
					if ($Huur>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.number_format($Huur,2,",","").' €';
					}
					$htmlBonLijnen = $htmlBonLijnen.'</td><td align="right" height="20" border="1">';
					if ($Verkoop>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.number_format($Verkoop,2,",","").' €';
					}
					$htmlBonLijnen = $htmlBonLijnen.'</td></tr>';
					
				}
				
				$htmlBonLijnen = $htmlBonLijnen.'<tr height="20"><td height="20" border="0" >';
				if ($kortingwaarborg>0 || $kortinghuur>0)
				{
					
				}
				else
				{
					$htmlBonLijnen = $htmlBonLijnen.'<b>Te betalen</b>';
				}
				$htmlBonLijnen = $htmlBonLijnen.'</td>
				<td align="right" height="20" border="1"><b>'.number_format($tot_waarborg,2,",","").' €</b></td>
				<td align="right" height="20" border="1"><b>'.number_format($tot_huur,2,",","").' €</b></td>
				<td align="right" height="20" border="1"><b>'.number_format($tot_verkoop,2,",","").' €</b></td></tr>';
				
				
				if ($kortingwaarborg>0 || $kortinghuur>0)
				{
					
					$htmlBonLijnen = $htmlBonLijnen.'<tr height="20"><td height="20" border="1" align="right">Korting: </td>';
					
					if ($kortingwaarborg>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.'<td align="right" height="20" border="1">'.number_format($kortingwaarborg,2,",","").' %</td>';
					}
					else
					{
						$htmlBonLijnen = $htmlBonLijnen.'<td align="right" height="20" border="1"></td>';
					}
					if ($kortinghuur>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.'<td align="right" height="20" border="1" >'.number_format($kortinghuur,2,",","").' %</td>';
					}
					else
					{
						$htmlBonLijnen = $htmlBonLijnen.'<td align="right" height="20" border="1">. </td>';
					}
					$htmlBonLijnen = $htmlBonLijnen.'</tr>';
					$htmlBonLijnen = $htmlBonLijnen.'<tr><td  align="right" height="20" border="1"><b>Te betalen: </b></td>';
					$kortingwaarborgbedrag= $tot_waarborg * $kortingwaarborg / 100;
					$tot_waarborg = $tot_waarborg - $kortingwaarborgbedrag; 
					$kortinghuurbedrag= $tot_huur * $kortinghuur / 100;
					$tot_huur = $tot_huur - $kortinghuurbedrag; 
					$htmlBonLijnen = $htmlBonLijnen.'<td  align="right" height="20" border="1"><b>'.number_format($tot_waarborg,2,",","").' €</b></td>';
					$htmlBonLijnen = $htmlBonLijnen.'<td  align="right" height="20" border="1"><b>'.number_format($tot_huur,2,",","").' €</b></td>';
					$htmlBonLijnen = $htmlBonLijnen.'<td  align="right" height="20" border="1"><b>'.number_format($tot_verkoop,2,",","").' €</b></td>';
					$htmlBonLijnen = $htmlBonLijnen.'</tr>';
				}
				
				//vervoer aanrekenen?
				if ($vervoeraanrekenen==true)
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
					$htmlBonLijnen = $htmlBonLijnen.'<tr><td height="10" border="0"> </td></tr>';
					$htmlBonLijnen = $htmlBonLijnen.'<tr><td  align="right" height="20" border="1">Vervoerskosten:</td>';
					$htmlBonLijnen = $htmlBonLijnen.'<td  align="right" height="20" border="1">'.number_format($tot_vervoer,2,",","").' €</td>';
					if ($kortingvervoer>0)
					{
						//$htmlBonLijnen = $htmlBonLijnen.'<td  align="left" height="20" border="1">'.number_format($tot_vervoer,2,",","").'</td>';
						//echo "<td class=\"tblmetlijnenmlinks\" colspan=4>Korting op vervoer toegekend van $kortingvervoer % op ".number_format($vervoerprijs,2,",","")." €</td>";

					}
					$htmlBonLijnen = $htmlBonLijnen.'</tr>';
					
				}
				else
				{
					$tot_vervoer=0;
				}
				$htmlBonLijnen = $htmlBonLijnen.'<tr><td height="10" border="0"> </td></tr>';
				$totaal=$tot_waarborg + $tot_huur + $tot_verkoop + $tot_vervoer;
				$htmlBonLijnen = $htmlBonLijnen.'<tr><td height="20" border="1" align="right"><b>Totaal incl. BTW: </b></td>
				<td height="20" border="1" align="right"><b>'.number_format($totaal,2,",","").' €</b></td></tr></table>';
				if ($kortingwaarborg>0 || $kortinghuur>0)
				{
					
					$htmlBonLijnen = $htmlBonLijnen.'Er werd een korting toegekend. Reden: '.$BonKortingReden.'<br>';
				}
				if ($BonBetaalmethode=='')
				{
					$Betaalmethode='';
					$BetaalmethodeKas='N';
					$BetaalmethodeBank='N';
				}
				else
				{
					$querybetaalmethode  = "select * from tbl_betaalmethode WHERE BetaalmethodeNr=$BonBetaalmethode";
					$resultbetaalmethode = mysqli_query($link, $querybetaalmethode);
					
					while($rowbetaalmethode = mysqli_fetch_assoc($resultbetaalmethode))
					{
						$Betaalmethode=$rowbetaalmethode['Betaalmethode'];
						$BetaalmethodeKas=$rowbetaalmethode['BetaalmethodeKas'];
						$BetaalmethodeBank=$rowbetaalmethode['BetaalmethodeBank'];
					}
				}
				$htmlBonLijnen = $htmlBonLijnen.'Betaalmethode: '.$Betaalmethode.'<br><br>';
				

				if ($BetaalmethodeBank=="J" && $totaal>0)
				{
					$htmlBonLijnen = $htmlBonLijnen.'Gelieve <b>'.number_format($totaal,2,",","").' €</b> over te schrijven op <b>'.$AfdelingReknr.' ('.$AfdelingBIC.')</b>
					met vermelding <b>Bon '.$bonnr.'</b>.';
				}
				
				$htmlBonLijnen = $htmlBonLijnen.'<br><br>';

				$htmlHandtekeningen = '
				<table border="0" >
					<tr><td width="300">Handtekening ontlener</td><td width="300">Handtekening consulent</td></tr>
					<tr><td width="300"></td><td width="300">'.$arr_consulentnaam[$BonUitConsulentNr].' '.$arr_consulentvoornaam[$BonUitConsulentNr].'<br><br><br><br></td></tr>
					</table>
				';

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

				//BON maken 
				
				$bontest=0;
				if ($bontest==0)
				{
					ob_start();
				}
				if ($aantalopeningsuren>5)
				{	
					echo "<page backtop=\"50mm\" backbottom=\"10mm\" backleft=\"15mm\" backright=\"20mm\">";
				}
				else
				{
					echo "<page backtop=\"40mm\" backbottom=\"10mm\" backleft=\"15mm\" backright=\"20mm\">";
				}
				echo "<page_header>";
					echo "$htmlHoofding";
					echo "<hr>";
				echo "</page_header>";
				echo "<page_footer>";
					echo '<table style="width: 100%; border: none 1px black;">
					<tr>
						<td style="text-align:left; width:10%" ></td>
						<td style="text-align:left; width:40%" >Afdrukdatum: '.$datum.'</td>
						<td style="text-align:right; width:40%">(Exemplaar ontlener)</td>
						<td style="text-align:left; width:10%" ></td>
					</tr>
					</table>';
				echo "</page_footer>";
				echo "$htmlBongegevens<br>";
				echo "$htmlBonLijnen<br>";
				echo "$htmlHandtekeningen<br>";
				
				echo "</page>";

				echo "<page backtop=\"10mm\" backbottom=\"10mm\" backleft=\"15mm\" backright=\"20mm\">";
				echo "<page_footer>";
					echo '<table style="width: 100%; border: none 1px black;">
					<tr>
						<td style="text-align:left; width:10%" ></td>
						<td style="text-align:left; width:40%" >'.$htmlVoorwaardenvoettekst.'</td>
					</tr>
					</table>';
				echo "</page_footer>";
				echo "$htmlVoorwaarden";
				echo "</page>";

				if ($aantalopeningsuren>5)
				{	
					echo "<page backtop=\"50mm\" backbottom=\"10mm\" backleft=\"15mm\" backright=\"20mm\">";
				}
				else
				{
					echo "<page backtop=\"40mm\" backbottom=\"10mm\" backleft=\"15mm\" backright=\"20mm\">";
				}
				echo "<page_header>";
					echo "$htmlHoofding";
					echo "<hr>";
				echo "</page_header>";
				echo "<page_footer>";
					echo '<table style="width: 100%; border: none 1px black;">
					<tr>
						<td style="text-align:left; width:10%" ></td>
						<td style="text-align:left; width:40%" >Afdrukdatum: '.$datum.'</td>
						<td style="text-align:right; width:40%">(Exemplaar Rode Kruis)</td>
						<td style="text-align:left; width:10%" ></td>
					</tr>
					</table>';
				echo "</page_footer>";
				echo "$htmlBongegevens<br>";
				echo "$htmlBonLijnen<br>";
				echo "$htmlHandtekeningen<br>";
				
				echo "</page>";
				if ($bontest==0)
				{
					$content = ob_get_clean();

					$html2pdf = new Html2Pdf('P', 'A4', 'nl', true, 'UTF-8');
					$html2pdf->setDefaultFont('Arial');
					$html2pdf->pdf->SetTitle($bonnr);
					$html2pdf->writeHTML($content);
					$html2pdf->output('UD'.$bonnr.'.pdf','D');
				}
			} 
			catch (Html2PdfException $e) 
			{
				$html2pdf->clean();

				$formatter = new ExceptionFormatter($e);
				echo $formatter->getHtmlMessage();
			}	
					
				
		}
	}
	else
	{
		header("Location: ./");
	}
?>