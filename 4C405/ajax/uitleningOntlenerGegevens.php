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
	if(	isset($_GET['ontlener']) && $_GET['ontlener'] != '')
	{
		$ontlener=$_GET['ontlener'];
		include('../includes/db_conn.php');
		?>
		<table id="tblontlener" class="tblzonderlijnenlinks">
			<th  class="tblzonderlijnenlinks" width=150></th>
			<th  class="tblzonderlijnenlinks" width=300></th>
		<?php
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
			$OntlenerGemeente="";
			$querygemeente  = "select * from tbl_gemeente WHERE Postcode ='$OntlenerPostcode' AND InGebruik='Ja'";
			$resultgemeente = mysqli_query($link, $querygemeente);
			while($rowgemeente= mysqli_fetch_assoc($resultgemeente))
			{
				$OntlenerGemeente=ucwords(mb_strtolower($rowgemeente['Gemeente']));
			}

			$OntlenerTelefoon=$row['OntlenerTelefoon'];
			$OntlenerReknr=$row['OntlenerReknr'];
			$OntlenerMailadres=$row['OntlenerMailadres'];
			$OntlenerWanbetaler=$row['OntlenerWanbetaler'];
			$OntlenerOpmerking=$row['OntlenerOpmerking'];
			$querygift  = "select * from tbl_gift WHERE GiftStraat=\"$OntlenerStraat\" AND GiftHuisnr=\"$OntlenerHuisnr\" ORDER BY GiftAchternaam, GiftVoornaam";
			//echo "$querygift<br>";
			$lijstgemaakt=false;
			$resultgift = mysqli_query($link, $querygift);
			$aantalrecord = mysqli_num_rows($resultgift);
			if ($aantalrecord>0)
			{
				//echo "Aantal: $aantalrecord<br>";
				while($rowgift = mysqli_fetch_assoc($resultgift))
				{
					$GiftContactnr=$rowgift['GiftContactnr'];
					$GiftVoornaam=$rowgift['GiftVoornaam'];
					$GiftAchternaam=$rowgift['GiftAchternaam'];
					$GiftStraat=$rowgift['GiftStraat'];
					$GiftHuisnr=$rowgift['GiftHuisnr'];
					$GiftBusnr=$rowgift['GiftBusnr'];
					$GiftPostcode=$rowgift['GiftPostcode'];
					$GiftGemeente=$rowgift['GiftGemeente'];
					$GiftBedrag=$rowgift['GiftBedrag'];
					$GiftDatum=$rowgift['GiftDatum'];
					$GiftOpmerking=$rowgift['GiftOpmerking'];
					$GiftVervalDatum=date('Y-m-d', strtotime('+1 year', strtotime($GiftDatum)) );
					if ($datum <= $GiftVervalDatum)
					{
						if ($lijstgemaakt==false)
						{
							$aant=$aantalrecord+1;
							$selectiegift = "<select id=\"selGift\" onChange=\"gift_selecteren('$OntlenerNr');\" size=\"$aant\" multiple >";
							$selectiegift = $selectiegift."<option value=\"\"></option>";
							$lijstgemaakt=true;
						}
						$selectiegift = $selectiegift."<option value=\"$GiftContactnr\">$GiftAchternaam $GiftVoornaam - $GiftStraat $GiftHuisnr $GiftBusnr - $GiftPostcode $GiftGemeente - $GiftDatum</option>";
						
					}
				}
				if ($lijstgemaakt==true)
				{
					$selectiegift = $selectiegift."</select>";
				}
			}
			
			$queryvrijwilliger  = "select * from tbl_vrijwilliger WHERE Straat=\"$OntlenerStraat\" AND Huisnr=\"$OntlenerHuisnr\" AND Actief='J' ORDER BY Naam, Voornaam";
			//echo "$queryvrijwilliger<br>";
			$resultvrijwilliger = mysqli_query($link, $queryvrijwilliger);
			$aantalrecordvrijwilliger = mysqli_num_rows($resultvrijwilliger);
			if ($aantalrecordvrijwilliger>0)
			{
				$aant=$aantalrecordvrijwilliger+1;
				$selectievrijwilliger = "<select id=\"selVrijwilliger\" onChange=\"vrijwilliger_selecteren('$OntlenerNr');\" size=\"$aant\" multiple >";
				$selectievrijwilliger = $selectievrijwilliger."<option value=\"\"></option>";
				while($rowvrijwilliger = mysqli_fetch_assoc($resultvrijwilliger))
				{
					$RkNr=$rowvrijwilliger['RkNr'];
					$Naam=$rowvrijwilliger['Naam'];
					$Voornaam=$rowvrijwilliger['Voornaam'];
					$Straat=$rowvrijwilliger['Straat'];
					$Huisnr=$rowvrijwilliger['Huisnr'];
					$Busnr=$rowvrijwilliger['Busnr'];
					$Postcode=$rowvrijwilliger['Postcode'];
					$Gemeente=$rowvrijwilliger['Gemeente'];
					$Actief=$rowvrijwilliger['Actief'];
					if ($Actief=="J")
					{
						$selectievrijwilliger = $selectievrijwilliger."<option value=\"$RkNr\">$Naam $Voornaam - $Straat $Huisnr $Busnr - $Postcode $Gemeente</option>";
					}
				}
				$selectievrijwilliger = $selectievrijwilliger."</select>";
			}
			
			//echo "$OntlenerNaam $OntlenerVoornaam - $OntlenerStraat $OntlenerHuisnr $OntlenerBusnr - $OntlenerPostcode $OntlenerGemeente<br>";
			echo "<tr  class=\"tblzonderlijnenlinks\">";
			echo "<td class=\"tblzonderlijnenlinks\">Naam:</td><td class=\"tblzonderlijnenlinks\"><input id=\"txtNaam\" value=\"$OntlenerNaam\" size=\"50\" type=\"text\";\" disabled></td>";
			echo "<td class=\"tblzonderlijnenlinks\"><div id=\"divGift\"></div><div id=\"divVrijwilliger\"></div>";
			echo "<input id=\"txtGiftcontact\" size=\"10\" type=\"hidden\";\">";
			echo "<input id=\"txtVrijwilliger\" size=\"10\" type=\"hidden\";\"></td>";
			echo "</tr>";
			echo "<tr class=\"tblzonderlijnenlinks\">";
			echo "<td class=\"tblzonderlijnenlinks\">Voornaam:</td><td class=\"tblzonderlijnenlinks\"><input id=\"txtVoornaam\" value=\"$OntlenerVoornaam\" size=\"50\" type=\"text\";\" disabled></td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td class=\"tblzonderlijnenlinks\">Straat:</td><td class=\"tblzonderlijnenlinks\"><input id=\"txtStraat\" value=\"$OntlenerStraat\" size=\"25\" type=\"text\";\"  disabled>";
			echo "<input id=\"txtHuisnr\" value=\"$OntlenerHuisnr\" size=\"5\" type=\"text\";\"  disabled>";
			echo "<input id=\"txtBusnr\" value=\"$OntlenerBusnr\" size=\"5\" type=\"text\";\"  disabled>";
			echo "</td>";
			if ($lijstgemaakt==true || $aantalrecordvrijwilliger>0)
			{
				echo "<td class=\"tblzonderlijnenlinks\">";
				if ($lijstgemaakt==true)
				{
					echo "Er zijn giften gevonden op dit adres.<br>Gelieve 1 te selecteren:<br>$selectiegift<br>";
				}
				if ($aantalrecordvrijwilliger>0)
				{
					echo "Er zijn vrijwilligers gevonden op dit adres.<br>Gelieve 1 te selecteren:<br>$selectievrijwilliger<br>";
				}
				echo "</td>";
			}
			echo "</tr>";
			echo "<tr class=\"tblzonderlijnenlinks\">";
			echo "<td class=\"tblzonderlijnenlinks\">Gemeente:</td><td class=\"tblzonderlijnenlinks\"><input id=\"txtPostcode\" value=\"$OntlenerPostcode\" size=\"5\" type=\"text\";\"  disabled>";
			echo "<input id=\"txtGemeente\" value=\"$OntlenerGemeente\" size=\"37\" type=\"text\";\"  disabled></td>";
			echo "</tr>";
			echo "<tr class=\"tblzonderlijnenlinks\">";
			echo "<td class=\"tblzonderlijnenlinks\">Telefoon:</td><td class=\"tblzonderlijnenlinks\"><input id=\"txtTelefoon\" value=\"$OntlenerTelefoon\" size=\"50\" type=\"text\";\" disabled></td>";
			echo "</tr>";
			echo "<tr>";
			echo "<td class=\"tblzonderlijnenlinks\">Rekeningnr:</td><td class=\"tblzonderlijnenlinks\"><input id=\"txtReknr\" value=\"$OntlenerReknr\" size=\"50\" type=\"text\";\" disabled>";
			if ($OntlenerReknr=="geen")
			{
				echo "</td><td class=\"tblzonderlijnenlinks\"><p class=\"texterror\">Indien rekeningnummer gekend, gelieve de gegevens van de ontlener aan te passen.</p></td>";
			}
			else
			{
				echo "</td>";
			}
			echo "</tr>";
			echo "<tr class=\"tblzonderlijnenlinks\">";
			echo "<td class=\"tblzonderlijnenlinks\">Mailadres:</td><td class=\"tblzonderlijnenlinks\"><input id=\"txtMailadres\" value=\"$OntlenerMailadres\" size=\"50\" type=\"text\";\" disabled>";
			if ($OntlenerMailadres=="geen")
			{
				echo "</td><td class=\"tblzonderlijnenlinks\"><p class=\"texterror\">Indien mailadres gekend, gelieve de gegevens van de ontlener aan te passen.</p>";
			}
			else
			{
				echo "</td>";
			}
			echo "</tr>";
			if ($OntlenerWanbetaler=="J")
			{
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"><p class=\"texterror\">Ontlener moet cash betalen.</p></td>";
				echo "</tr>";
			}
			if ($OntlenerOpmerking=='')
			{
			}
			else
			{
				echo "<tr class=\"tblzonderlijnenlinks\">";
				echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"><p class=\"textopmerking\">$OntlenerOpmerking</p></td>";
				echo "</tr>";
			}
			echo "<tr class=\"tblzonderlijnenlinks\">";
			echo "<td class=\"tblzonderlijnenlinks\"></td><td class=\"tblzonderlijnenlinks\"><input type=\"button\" onclick=\"OntlenerAanpassen($OntlenerNr)\" value=\"Gegevens ontlener aanpassen\"></td>";
			echo "</tr>";
			
		}
		echo "</table>";
		echo "<br>";
		if ($lijstgemaakt==true || $aantalrecordvrijwilliger>0)
		{
			//niets
		}
		else
		{
			echo "<input type=\"button\" onclick=\"NieuweUitlening($OntlenerNr)\" value=\"Nieuwe uitlening\">";
		}
	}

?>