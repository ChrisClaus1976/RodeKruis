<?php
	session_name('RKUitleendienst');
	session_start();
	$debug=0; 
	//$debug = 1; //op 1 zetten om te debuggen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
?>
 
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
  
	<LINK href="../css/style.css" rel="stylesheet" type="text/css">
</head>

<?php
	include('../includes/db_conn.php');
	
	//parameters
		$query  = "select * from tbl_parameter";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$PeriodeHuur=$row['PeriodeHuur'];
			$AantalAfdrukken=$row['AantalAfdrukken'];
			$GiftKortingWaarborg=$row['GiftKortingWaarborg'];
			$GiftKortingHuur=$row['GiftKortingHuur'];
			$VrijwilligerKortingWaarborg=$row['VrijwilligerKortingWaarborg'];
			$VrijwilligerKortingHuur=$row['VrijwilligerKortingHuur'];
		}
	
	//consulenten ophalen
	$arr_consulentnaam=array();
	$arr_consulentvoornaam=array();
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
	
	//artikelgroepen ophalen
	$arr_artikelgroep=array();
	$query  = "select * from tbl_artikelgroep ORDER BY ArtikelGroepNr";
	$result = mysqli_query($link, $query);
	while($row = mysqli_fetch_assoc($result))
	{
		$ArtikelGroepNr=$row['ArtikelGroepNr'];
		$ArtikelGroepOmschrijving=$row['ArtikelGroepOmschrijving'];
		$arr_artikelgroep[$ArtikelGroepNr]=$ArtikelGroepOmschrijving;
	}
	
	//artikelen ophalen
	$arr_artikel=array();
	$query  = "select * from tbl_artikel ORDER BY ArtikelNr";
	$result = mysqli_query($link, $query);
	while($row = mysqli_fetch_assoc($result))
	{
		$ArtikelNr=$row['ArtikelNr'];
		$ArtikelGroepNr=$row['ArtikelGroepNr'];
		$ArtikelVolgnr=$row['ArtikelVolgnr'];
		$artikel=$arr_artikelgroep[$ArtikelGroepNr]." ".$ArtikelVolgnr;
		$arr_artikel[$ArtikelNr]=$artikel;
	}
	//$soort='';
	$soort=$_GET['soort'];
	//echo "SOORT: $soort<br>";
	if ($soort=="alles")
	{
		$query  = "select * from tbl_bon ORDER BY BonNr DESC";
	}
	else
	{
		$query  = "select * from tbl_bon WHERE BonDatumInlevering IS NULL ORDER BY BonNr DESC";
		$query  = "select * from tbl_bon ORDER BY BonNr DESC";
	}
	$result = mysqli_query($link, $query);
	
	echo "<br>Positief saldo: ontlener heeft nog geld te goed bij inlevering.<br>Negatief saldo: ontlener moet betalen / bijbetalen bij inlevering.<br><br>";
	?>
	<table id="tblontlener" class="tblmetlijnenlinks">
		<!--<th  class="tblmetlijnenlinks" width=30></th>-->
		<!--<th  class="tblmetlijnenlinks" width=30></th>-->
		<?php
		/*if ($soort!="alles")
		{
			?>
			<th  class="tblmetlijnenlinks" width=100></th>
			<?php
		}*/
		?>
		<th  class="tblmetlijnenlinks" width=75>Bonnr</th>
		<th  class="tblmetlijnenlinks" ></th>
		<th  class="tblmetlijnenlinks" width=200>Ontlener</th> 
		<th  class="tblmetlijnenlinks" width=90>Uitleendatum</th>
		<!--<th  class="tblmetlijnenlinks" width=100>Consulent</th>-->
	<?php
	if ($soort=="alles")
	{
	
		?>
			<th  class="tblmetlijnenlinks" width=90>Inleverdatum</th>
			<!--<th  class="tblmetlijnenlinks" width=100>Consulent</th>-->
		<?php
	}
	?>
		<th  class="tblmetlijnenlinks" width=50>Periodes</th>
		<th  class="tblmetlijnenlinks" width=350 colspan=2>Artikels</th>
		
	<?php
	
	if ($debug==1)
	{
		?>
			<th  class="tblmetlijnenlinks">Periode</th>
			<th  class="tblmetlijnenlinks">Waarborg</th>
			<th  class="tblmetlijnenlinks">Huur</th>
			<th  class="tblmetlijnenlinks">HuurPeriodes</th>
			<th  class="tblmetlijnenlinks">Verkoop</th>
			<th  class="tblmetlijnenlinks">Vervoer</th>
			<th  class="tblmetlijnenlinks">Te betalen</th>
			<th  class="tblmetlijnenlinks">Betaald</th>
		<?php
	}
	?>
			<th  class="tblmetlijnenrechts">Saldo</th>
			
	<?php
	while($row = mysqli_fetch_assoc($result))
	{
		$BonNr=$row['BonNr'];
		$BonDatumUitlening=$row['BonDatumUitlening'];
		$BonDatumInlevering=$row['BonDatumInlevering'];
		if ($BonDatumInlevering=="" || $soort == "alles" )
		{
			$BonOntlenernr=$row['BonOntlenerNr'];
			$BonUitConsulentNr=$row['BonUitConsulentNr'];
			$BonInConsulentNr=$row['BonInConsulentNr'];
			$kortingwaarborg=$row['BonKortingWaarborg'];
			$kortinghuur=$row['BonKortingHuur'];
			$kortingvervoer=$row['BonKortingVervoer'];
			$vervoerkost=$row['BonVervoerkost'];
			$BonBetaalmethode=$row['BonBetaalmethode'];
			$BonWaarborg=$row['BonWaarborg'];
			$BonHuur=$row['BonHuur'];
			$BonVerkoop=$row['BonVerkoop'];
			$BonVervoerAanrekenen=$row['BonVervoerAanrekenen'];
			$PrijsVervoer=$row['PrijsVervoer'];
			$PrijsKmVervoer=$row['PrijsKmVervoer'];
			$KmAantal=$row['KmAantal'];
			$VerkoopBon=$row['VerkoopBon'];
			$bon_tonen=true;
			if ($VerkoopBon==1)
			{
				//bepalen of deze bon nog zichtbaar moet zijn
				//betalingen opzoeken
				$tot_betaald=0;
				$querybetaling  = "select * from tbl_betaling WHERE BonNr='".$BonNr."' ORDER BY Datum, BetalingNr";
				$resultbetaling = mysqli_query($link, $querybetaling);
				while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
				{
					$Datum=$rowbetaling['Datum'];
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
					$tot_betaald=$tot_betaald + $BedragIn - $BedragUit;
				}
				//terugbetalingen
				$querybetaling  = "select * from tbl_terugstorting WHERE Bonnr='".$BonNr."' AND DatumUitgevoerd IS NULL  ORDER BY Datum, TerugbetalingNr";
				$resultbetaling = mysqli_query($link, $querybetaling);
				while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
				{
					$BedragUit=$rowbetaling['BedragUit'];
					$tot_betaald=$tot_betaald - $BedragUit;
				}
				if ($tot_betaald>0)
				{
					$bon_tonen=false;
				}
			}
			if ($soort=="alles") //alle bonnen tonen
			{
				$bon_tonen=true;
			}
			if ($bon_tonen)
			{				
				//aantal lijnenbepalen
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$BonNr."' ORDER BY LijnNr";
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				$aantallijnen = mysqli_num_rows($resultbonlijn);
				
				echo "<tr class=\"tblmetlijnenlinksboven\">";
				//echo "<td class=\"tblmetlijnenmidden\" rowspan=$aantallijnen><a href=\"bonpdf.php?bonnr=$BonNr\" target=\"_blank\"><img src=\"pictures/lijst.jpg\" style=\"height:25;border:0;\"></a></td>";
				//echo "<td class=\"tblmetlijnenmidden\" rowspan=$aantallijnen><a href=\"bon.php?bonnr=$BonNr\" target=\"_blank\"><img src=\"pictures/vergrootglas.jpg\" style=\"height:20;border:0;\"></a></td>";
				/*if ($soort!="alles")
				{
					if ($BonDatumInlevering!="")
					{
						echo "<td class=\"tblmetlijnenmidden\" rowspan=$aantallijnen></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenmidden\" rowspan=$aantallijnen><input type=\"button\" onclick=\"inleveren('$BonNr')\" value=\"Inleveren\"></td>";
					}
				}*/
				//echo "</td>";
				echo "<td class=\"tblmetlijnenlinksboven\" rowspan=$aantallijnen><a href=\"bon.php?bonnr=$BonNr\">$BonNr</a><br></td>";
				//betaalmethode opzoeken
				$querybetaalmethode  = "select * from tbl_betaalmethode WHERE BetaalmethodeNr='".$BonBetaalmethode."'";
				$resultbetaalmethode = mysqli_query($link, $querybetaalmethode);
				while($rowbetaalmethode = mysqli_fetch_assoc($resultbetaalmethode))
				{
					$BetaalmethodeAfkorting=$rowbetaalmethode['BetaalmethodeAfkorting'];
				}
				echo "<td class=\"tblmetlijnenlinksboven\" rowspan=$aantallijnen>$BetaalmethodeAfkorting</td>";
				//Ontlener opzoeken
				$OntlenerNaam='';
				$OntlenerVoornaam='';
				$queryontlener  = "select * from tbl_ontlener WHERE OntlenerNr='".$BonOntlenernr."'";
				$resultontlener = mysqli_query($link, $queryontlener);
				while($rowontlener = mysqli_fetch_assoc($resultontlener))
				{
					$OntlenerNaam=$rowontlener['OntlenerNaam'];
					$OntlenerVoornaam=$rowontlener['OntlenerVoornaam'];
				}
				echo "<td class=\"tblmetlijnenlinksboven\" rowspan=$aantallijnen>$OntlenerVoornaam $OntlenerNaam</td>";
				echo "<td class=\"tblmetlijnenlinksboven\" rowspan=$aantallijnen>$BonDatumUitlening</td>";
		
				
				if ($soort=="alles")
				{
					echo "<td class=\"tblmetlijnenlinksboven\" rowspan=$aantallijnen>$BonDatumInlevering</td>";				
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
				echo "<td class=\"tblmetlijnenrechtsboven\" rowspan=$aantallijnen>$aantalperiodes</td>";
				
				$tot_waarborg=0;
				$tot_huur=0;
				$tot_verkoop=0;
				$totaal_huur=0;
				$te_betalen=0;
			
				//uitgeleende artikels tonen
				$bonlijnnr=0;
				//$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$BonNr."' ORDER BY LijnNr";
				$querybonlijn  = "select * from tbl_bonlijn
					inner join  tbl_artikel on tbl_bonlijn.ArtikelNr = tbl_artikel.ArtikelNr
					inner join tbl_artikelgroep on tbl_artikel.ArtikelGroepNr = tbl_artikelgroep.ArtikelGroepNr
					WHERE BonNr='".$BonNr."' 
					ORDER BY tbl_artikelgroep.ArtikelGroepOmschrijving, tbl_artikel.ArtikelVolgnr";
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$bonlijnnr++;
					echo "<td class=\"tblmetlijnenlinksboven\">";
					$ArtikelNr=$rowbonlijn['ArtikelNr'];
					$Waarborg=$rowbonlijn['WaarborgPrijs'];
					$Huur=$rowbonlijn['HuurPrijs'];
					$Verkoop=$rowbonlijn['VerkoopPrijs'];
					$DatumInlevering=$rowbonlijn['DatumInlevering'];
					$artikel=$arr_artikel[$ArtikelNr];
					
					//aantal periodes bepalen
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
					$aantalperiodes=ceil($aantaldag / $PeriodeHuur);
					if ($aantalperiodes==0)
					{
						$aantalperiodes=1;
					}
					//prijs bepalen
					$kortingwaarborgbedrag= $Waarborg * $kortingwaarborg / 100;
					$Waarborg = $Waarborg - $kortingwaarborgbedrag; 
					$kortinghuurbedrag= $Huur * $kortinghuur / 100;
					$Huur = $Huur - $kortinghuurbedrag; 
					$HuurPeriodes = $Huur * $aantalperiodes;
					
					$te_betalen=$te_betalen + $HuurPeriodes + $Verkoop;
					
					echo "$artikel";
					if (is_null($DatumInlevering))
					{
						echo "</td><td class=\"tblmetlijnenlinksboven\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenlinksboven\">(terug $DatumInlevering)";
					}
					echo "</td>";
					if ($debug==1)
					{
						echo "<td class=\"tblmetlijnenrechtsboven\">";
						echo  "$aantalperiodes";
						echo "</td>";
						echo "<td class=\"tblmetlijnenrechtsboven\">";
						echo  "$Waarborg";
						echo "</td>";
						echo "<td class=\"tblmetlijnenrechtsboven\">";
						echo  "$Huur";
						echo "</td>";
						echo "<td class=\"tblmetlijnenrechtsboven\">";
						echo  "$HuurPeriodes";
						echo "</td>";
						echo "<td class=\"tblmetlijnenrechtsboven\">";
						echo  "$Verkoop";
						echo "</td>";
						
						
						
					}
					if ($aantallijnen>$bonlijnnr)
					{
						echo "<tr>";
					}
				}
				
				
				
				//betalingen opzoeken
				$tot_betaald=0;
				$querybetaling  = "select * from tbl_betaling WHERE BonNr='".$BonNr."' ORDER BY Datum, BetalingNr";
				$resultbetaling = mysqli_query($link, $querybetaling);
				while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
				{
					$Datum=$rowbetaling['Datum'];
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
					$tot_betaald=$tot_betaald + $BedragIn - $BedragUit;
				}
				//terugbetalingen
				$querybetaling  = "select * from tbl_terugstorting WHERE Bonnr='".$BonNr."' AND DatumUitgevoerd IS NULL  ORDER BY Datum, TerugbetalingNr";
				$resultbetaling = mysqli_query($link, $querybetaling);
				while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
				{
					$BedragUit=$rowbetaling['BedragUit'];
					$tot_betaald=$tot_betaald - $BedragUit;
				}
				$te_betalen = $te_betalen + $vervoerkost;
				if ($debug==1)
				{
					echo "<td class=\"tblmetlijnenrechtsboven\">";
						echo  "$vervoerkost";
						echo "</td>";
					echo "<td class=\"tblmetlijnenrechtsboven\"><b>$te_betalen</b></td>";
					echo "<td class=\"tblmetlijnenrechtsboven\"><b>$tot_betaald</b></td>";
				}
				$verschil=$tot_betaald - $te_betalen;
				echo "<td class=\"tblmetlijnenrechtsboven\"><b>".number_format($verschil,2,",","")." €</b></td>";
				if ($VerkoopBon==1)
				{
					echo "<td class=\"tblzonderlijnenlinks\">Verkoop</td>";
				}
				echo "</tr>";
			}
		}
	}

	echo "</table>";
	
?>