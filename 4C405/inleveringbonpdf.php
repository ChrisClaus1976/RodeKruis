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
		if(	isset($_GET['bonnr']) && $_GET['bonnr'] != '' && $_GET['datum'] != '' && $_GET['datum'] != '')
		{
			$bonnr=$_GET['bonnr'];
			$datuminlevering=$_GET['datum'];
			$datumnaam=$datuminlevering;
			$datumnaam=str_replace("-","",$datumnaam);
			try 
			{
				include('includes/db_conn.php');
				
				//parameters
				$query  = "select * from tbl_parameter";
				$result = mysqli_query($link, $query);
				while($row = mysqli_fetch_assoc($result))
				{
					$PeriodeHuur=$row['PeriodeHuur'];
					//$AantalAfdrukken=$row['AantalAfdrukken'];
					//$GiftKortingWaarborg=$row['GiftKortingWaarborg'];
					//$GiftKortingHuur=$row['GiftKortingHuur'];
					//$GiftKortingVervoer=$row['GiftKortingVervoer'];
					//$VrijwilligerKortingWaarborg=$row['VrijwilligerKortingWaarborg'];
					//$VrijwilligerKortingHuur=$row['VrijwilligerKortingHuur'];
					//$VrijwilligerKortingVervoer=$row['VrijwilligerKortingVervoer'];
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
				$query  = "select * from tbl_consulent ORDER BY ConsulentNr";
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
					<tr><td height="15" border="0">'.$OpeningsurenDag.'</td><td height="15" border="0" align="right">'.$OpeningsurenVan.'</td><td height="15" border="0" align="right">-</td><td height="15" border="0" align="right">'.$OpeningsurenTot.'</td></tr>
					';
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
				$tot_vervoerbetaald;
				$querybon  = "select * from tbl_bon WHERE BonNr=$bonnr ";
				$resultbon = mysqli_query($link, $querybon);
				while($rowbon = mysqli_fetch_assoc($resultbon))
				{
					$BonDatumUitlening=$rowbon['BonDatumUitlening'];
					$BonDatumInlevering=$rowbon['BonDatumInlevering'];
					$BonOntlenerNr=$rowbon['BonOntlenerNr'];
					$BonUitConsulentNr=$rowbon['BonUitConsulentNr'];
					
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
					$BonVervoerkost=$rowbon['BonVervoerkost'];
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
				}
				
				$htmlBonLijnen = '
					<table cellspacing="0" cellpadding="2">
					<tr border="1" height="20"><th border="1" width="250" height="20">Artikel</th>
					<th border="1" width="100" align="right" height="20">Waarborg bij ontlening</th>
					<th border="1" width="100" align="right" height="20">Huur per periode</th>
					<th border="1" width="100" align="right" height="20">Totaal huur</th></tr>
					
				';
				$tot_waarborg=0;
				//$tot_waarborgmetkorting=0;
				$tot_waarborgbetaald=0;
				$tot_huur=0;
				//$tot_huurmetkorting=0;
				$tot_huurbetaald=0;
				$tot_verkoop=0;
				$tot_huurbon=0;
				$vervoeraanrekenen=false;
				$beschadigdinlevering=false;
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' AND DatumInlevering='".$datuminlevering."' ORDER BY LijnNr";
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$ArtikelNr=$rowbonlijn['ArtikelNr'];
					$ArtikelDatumTerug=$rowbonlijn['DatumInlevering'];
					$WaarborgPrijs=$rowbonlijn['WaarborgPrijs'];
					$HuurPrijs=$rowbonlijn['HuurPrijs'];
					$WaarborgBetaald=$rowbonlijn['WaarborgBetaald'];
					$HuurBetaald=$rowbonlijn['HuurBetaald'];
					$tot_waarborg = $tot_waarborg + $WaarborgPrijs;
					$tot_huur = $tot_huur + $HuurPrijs;
					$tot_waarborgbetaald = $tot_waarborgbetaald + $WaarborgBetaald;
					$tot_huurbetaald = $tot_huurbetaald + $HuurBetaald;
					$beschadigd=$rowbonlijn['BeschadigdInlevering'];
					$aantalperiodes=$rowbonlijn['AantalPeriodes'];
					$BonInConsulentNr=$rowbonlijn['ConsulentTerug'];
					$artikel=$arr_artikel[$ArtikelNr];
					if ($arr_artikelvervoer[$ArtikelNr]=="J")
					{
						$vervoeraanrekenen=true;
					}
					if ($beschadigd=="J")
					{
						$beschadigdinlevering=true;
					}
					$htmlBonLijnen = $htmlBonLijnen.'<tr height="20"><td height="20" border="1">'.$artikel.'</td>
					<td align="right" height="20" border="1">';
					if ($WaarborgPrijs>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.number_format($WaarborgPrijs,2,",","").' €';
					}
					$htmlBonLijnen = $htmlBonLijnen.'</td><td align="right" height="20" border="1">';
					if ($HuurPrijs>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.number_format($HuurPrijs,2,",","").' €';
					}
					$htmlBonLijnen = $htmlBonLijnen.'</td><td align="right" height="20" border="1">';
					$huurtotaal=$HuurPrijs*$aantalperiodes;
					$tot_huurbon = $tot_huurbon + $huurtotaal;
					$htmlBonLijnen = $htmlBonLijnen.number_format($huurtotaal,2,",","").' €';
					$htmlBonLijnen = $htmlBonLijnen.'</td></tr>';
					
				}
				
				
				
				if ($kortingwaarborg>0 || $kortinghuur>0)
				{
					$htmlBonLijnen = $htmlBonLijnen.'<tr height="20"><td align="right" height="20" border="0"></td><td align="right" height="20" border="1"><b>'.number_format($tot_waarborg,2,",","").' €</b></td><td align="right" height="20" border="0"></td><td align="right" height="20" border="1"><b>'.number_format($tot_huurbon,2,",","").' €</b></td></tr>';
					$htmlBonLijnen = $htmlBonLijnen.'<tr height="20"><td height="20" border="1" align="right">Korting: </td>';
					
					if ($kortingwaarborg>0)
					{
						$htmlBonLijnen = $htmlBonLijnen.'<td align="right" height="20" border="1">'.number_format($kortingwaarborg,2,",","").' %</td>';
					}
					else
					{
						$htmlBonLijnen = $htmlBonLijnen.'<td align="right" height="20" border="1"></td>';
					}
					$htmlBonLijnen = $htmlBonLijnen.'<td align="right" height="20" border="0"></td>';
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
					$kortingwaarborgbedrag = $tot_waarborg * $kortingwaarborg / 100;
					$kortingwaarborgbedrag = round($kortingwaarborgbedrag,2);
					$tot_waarborg = $tot_waarborg - $kortingwaarborgbedrag; 
					$kortinghuurbedrag = $tot_huurbon * $kortinghuur / 100;
					$kortinghuurbedrag = round($kortinghuurbedrag,2);
					$tot_huurbon = $tot_huurbon - $kortinghuurbedrag; 
					$htmlBonLijnen = $htmlBonLijnen.'<td  align="right" height="20" border="1"><b>'.number_format($tot_waarborg,2,",","").' €</b></td>';
					$htmlBonLijnen = $htmlBonLijnen.'<td  align="right" height="20" border="0"></td>';
					$htmlBonLijnen = $htmlBonLijnen.'<td  align="right" height="20" border="1"><b>'.number_format($tot_huurbon,2,",","").' €</b></td>';
					$htmlBonLijnen = $htmlBonLijnen.'</tr>';
				}
				else
				{
					$kortingwaarborgbedrag=0;
					$kortinghuurbedrag=0;
					//$tot_huur = $tot_huurbon;
					$htmlBonLijnen = $htmlBonLijnen.'<tr height="20"><td height="20" border="0"></td><td align="right" height="20" border="0"></td><td align="right" height="20" border="1"><b>TOTAAL</b></td><td align="right" height="20" border="1"><b>';
					$htmlBonLijnen = $htmlBonLijnen.number_format($tot_huurbon,2,",","").' €';
					$htmlBonLijnen = $htmlBonLijnen.'</b></td></tr>';
					
				}
				
				
				

				$htmlBongegevens = '<table style="width: 100%; border: none 1px black;">
					<tr>
						<td style="text-align:left; width:50%" ><h3>Inlevering ('.$datuminlevering.')</h3></td>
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
					<tr height="12"><td width="70" height="12">Telefoon:</td><td width="200" height="12">'.$BonAfgehaaldDoorTelefoon.'</td><td width="200">Datum uitlening:</td><td>'.$BonDatumUitlening.'</td></tr>
					<tr height="12"><td width="70" height="12"></td><td width="200" height="12"></td><td width="200">Aantal periodes ('.$PeriodeHuur.' dagen):</td><td>'.$aantalperiodes.'</td></tr>
					</table>
					
					<br>Verklaart de volgende materialen te hebben ingeleverd.<br>';
				
				
				
				//openstaande uitleningen
				$aantal_open_uitleningen=0;
				$htmlBonLijnenOpen = '
					<table cellspacing="0" cellpadding="2">
					<tr border="1" height="20"><th border="1" width="250" height="20">Artikel</th></tr>';
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' ORDER BY LijnNr";
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$ArtikelNr=$rowbonlijn['ArtikelNr'];
					$ArtikelDatumTerug=$rowbonlijn['DatumInlevering'];
					$WaarborgBon=$rowbonlijn['WaarborgBon'];
					$HuurBon=$rowbonlijn['HuurBon'];
					$VerkoopBon=$rowbonlijn['VerkoopBon'];
					if ($ArtikelDatumTerug<=$datuminlevering)
					{
						//niets doen
					}
					else
					{
						if ($VerkoopBon>0 && $WaarborgBon==0 && $HuurBon==0)
						{
							//niets doen
						}
						else
						{
							$artikel=$arr_artikel[$ArtikelNr];
						
							$htmlBonLijnenOpen = $htmlBonLijnenOpen.'<tr height="20"><td height="20" border="1">'.$artikel.'</td></tr>';
							$aantal_open_uitleningen++;
						}
					}
					
				}
				$htmlBonLijnenOpen = $htmlBonLijnenOpen.'</table>';
				
				
				//betalingen : controle vervoerskost betaald?
				$tot_vervoerbetaald=0;
				$querybetaling  = "select * from tbl_betaling WHERE BonNr='".$bonnr."' ORDER BY Datum, BetalingNr";
				$resultbetaling = mysqli_query($link, $querybetaling);
				while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
				{
					$VervoerIn=$rowbetaling['VervoerIn'];
					$tot_vervoerbetaald = $tot_vervoerbetaald + $VervoerIn;
				}
				
	
				//$totaal=$tot_waarborg + $tot_huurbon + $tot_verkoop + $BonVervoerkost;
				
				$htmlBonLijnen = $htmlBonLijnen.'</table>';
				if ($beschadigdinlevering==true)
				{
					$htmlBonLijnen = $htmlBonLijnen.'Sommige artikelen werden beschadigd ingeleverd. Er wordt geen geld terug gegeven.<br>Een offerte wordt opgevraagd om de herstelling uit te voeren.';
				}
				
				if ($kortingwaarborg>0 || $kortinghuur>0)
				{
					
					$htmlBonLijnen = $htmlBonLijnen.'Er werd een korting toegekend. Reden: '.$BonKortingReden.'<br>';
				}
							
				$huurperiode=$PeriodeHuur-1;
				$tot_betaald=$tot_waarborgbetaald + $tot_huurbetaald + $tot_vervoerbetaald;
				
				$tot_schade=0;
				$tot_korting=0;
				$totaal_tebetalen= $tot_huurbon + $BonVervoerkost + $tot_schade - $tot_korting;
				
				$nog_te_betalen = $totaal_tebetalen - $tot_betaald;
				
				$htmlAfrekening='<table cellspacing="0" cellpadding="2">
					<tr border="0" height="20"><td  height="20" colspan="3"><b><u>Reeds betaald</u></b></td>
					<td height="20" colspan="2"><b><u>Afrekening bij inlevering</u></b></td>
					</tr>
					<tr border="0" height="20"><td width="100" >Waarborg:</td><td width="75" align="right">'.number_format($tot_waarborgbetaald,2,",","").' €</td><td width="150"></td><td  width="100">Te betalen huur:</td><td td width="75" align="right">'.number_format($tot_huurbon,2,",","").' €</td></tr>
					<tr border="0" height="20"><td>Huur:</td><td align="right">'.number_format($tot_huurbetaald,2,",","").' €</td><td></td><td>Vervoer (+):</td><td align="right">'.number_format($BonVervoerkost,2,",","").' €</td></tr>
					<tr border="0" height="20"><td>Vervoer:</td><td align="right">'.number_format($tot_vervoerbetaald,2,",","").' €</td><td></td><td>Schade (+):</td><td align="right">'.number_format($tot_schade,2,",","").' €</td></tr>
					<tr border="0" height="20"><td></td><td><hr></td><td></td><td>Korting (-):</td><td align="right">'.number_format($tot_korting,2,",","").' €</td></tr>
					<tr border="0" height="20"><td></td><td align="right">'.number_format($tot_betaald,2,",","").' €</td><td></td><td></td><td><hr></td></tr>
					<tr border="0" height="20"><td></td><td align="right"></td><td></td><td>Totaal:</td><td align="right">'.number_format($totaal_tebetalen,2,",","").' €</td></tr>
					<tr border="0" height="20"><td></td><td align="right"></td><td></td><td>Totaal betaald:</td><td align="right">'.number_format($tot_betaald,2,",","").' €</td></tr>
					<tr border="0" height="20"><td></td><td align="right"></td><td></td><td></td><td><hr></td></tr>
					<tr border="0" height="20"><td></td><td align="right"></td><td></td>';
				if ($nog_te_betalen<0)	
				{
					$htmlAfrekening= $htmlAfrekening.'<td>Te ontvangen:</td><td align="right">'.number_format(abs($nog_te_betalen),2,",","").' €</td>';
					$htmlAfrekening= $htmlAfrekening.'</tr></table>';
					if ($BonBetaalmethode=="2" && $nog_te_betalen<0)
					{
						$htmlAfrekening = $htmlAfrekening.'<br>Het bedrag van <b>'.number_format(abs($nog_te_betalen),2,",","").' €</b> wordt overgescheven op uw rekeningnummer.<br><br>';
					}
				}
				else
				{
					$htmlAfrekening= $htmlAfrekening.'<td>Nog te betalen:</td><td align="right">'.number_format($nog_te_betalen,2,",","").' €</td>';
					$htmlAfrekening= $htmlAfrekening.'</tr></table><br>';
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
					//$htmlBonLijnen = $htmlBonLijnen.'Betaalmethode: '.$Betaalmethode.'<br><br>';
					

					if ($BetaalmethodeBank=="J" && $nog_te_betalen>0)
					{
						$htmlAfrekening = $htmlAfrekening.'Gelieve <b>'.number_format($nog_te_betalen,2,",","").' €</b> over te schrijven op <b>'.$AfdelingReknr.' ('.$AfdelingBIC.')</b>
						met vermelding <b>Bon '.$bonnr.'</b>.<br><br>';
					}
				}
				
				$htmlHandtekeningen = '
				<table border="0" >
					<tr><td width="350">Handtekening ontlener</td><td width="350">Handtekening consulent</td></tr>
					<tr><td width="350"></td><td width="350">'.$arr_consulentnaam[$BonInConsulentNr].' '.$arr_consulentvoornaam[$BonInConsulentNr].'</td></tr>
					</table>
				'; 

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
				if ($aantal_open_uitleningen>0)
				{
					echo "Volgende materialen zijn nog uitgeleend:<br>";
					echo "$htmlBonLijnenOpen<br>";
				}
				echo "$htmlAfrekening<br><br><br>";
				echo "$htmlHandtekeningen<br>";
				
				echo "</page>";
				echo "<page></page>";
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
				if ($aantal_open_uitleningen>0)
				{
					echo "Volgende materialen zijn nog uitgeleend:<br>";
					echo "$htmlBonLijnenOpen<br>";
				}
				echo "$htmlAfrekening<br><br><br>";
				echo "$htmlHandtekeningen<br>";
				
				echo "</page>";
				if ($bontest==0)
				{
					$content = ob_get_clean();

					$html2pdf = new Html2Pdf('P', 'A4', 'nl', true, 'UTF-8');
					$html2pdf->setDefaultFont('Arial');
					$html2pdf->pdf->SetTitle($bonnr);
					$html2pdf->writeHTML($content);
					$html2pdf->output('UD'.$bonnr.'-'.$datumnaam.'.pdf','D');
					//$html2pdf->output('UD'.$bonnr.'-'.$datumnaam.'.pdf');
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