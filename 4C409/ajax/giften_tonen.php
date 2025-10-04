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
	if (isset($_SESSION['ConsulentNr']))
	{
		include('../includes/db_conn.php');
		if (isset($_GET['zoeknaam']))
		{
			$zoeknaam=$_GET['zoeknaam'];
		}
		else
		{
			$zoeknaam='';
		}
		
		$query  = "select * from tbl_gift WHERE GiftAchternaam like '%$zoeknaam%' ORDER BY GiftAchternaam, GiftVoornaam";
		
		//echo "$query<br>";
		$result = mysqli_query($link, $query);
		echo "<br>";
		?>
		<table id="tblgift" class="tblmetlijnenlinks">
			<th  class="tblmetlijnenlinks" width=100>Contactnr</th>
			<th  class="tblmetlijnenlinks" width=200>Naam</th>
			<th  class="tblmetlijnenlinks" width=200>Voornaam</th>
			<th  class="tblmetlijnenlinks" width=250>Straat</th>
			<th  class="tblmetlijnenlinks" width=10>Huisnr</th>
			<th  class="tblmetlijnenlinks" width=10>Busnr</th>
			<th  class="tblmetlijnenlinks" width=10>Postcode</th>
			<th  class="tblmetlijnenlinks" width=100>Gemeente</th>
			<th  class="tblmetlijnenlinks" width=50>Bedrag</th>
			<th  class="tblmetlijnenlinks" width=75>Datum</th>
			<th  class="tblmetlijnenlinks" width=200>Opmerking</th>
		<?php
		while($row = mysqli_fetch_assoc($result))
		{
			$GiftContactnr=$row['GiftContactnr'];
			$GiftVoornaam=$row['GiftVoornaam'];
			$GiftAchternaam=$row['GiftAchternaam'];
			$GiftStraat=$row['GiftStraat'];
			$GiftHuisnr=$row['GiftHuisnr'];
			$GiftBusnr=$row['GiftBusnr'];
			$GiftPostcode=$row['GiftPostcode'];
			$GiftGemeente=$row['GiftGemeente'];
			$GiftBedrag=$row['GiftBedrag'];
			$GiftDatum=$row['GiftDatum'];
			$GiftOpmerking=$row['GiftOpmerking'];
			$GiftVervalDatum=date('Y-m-d', strtotime('+1 year', strtotime($GiftDatum)) );
					
			
			echo "<tr class=\"tblmetlijnenlinks\">";
			echo "<td class=\"tblmetlijnenlinks\">$GiftContactnr<br></td>";
			echo "<td class=\"tblmetlijnenlinks\">$GiftAchternaam</td>";
			echo "<td class=\"tblmetlijnenlinks\">$GiftVoornaam</td>";
			echo "<td class=\"tblmetlijnenlinks\">$GiftStraat</td>";
			echo "<td class=\"tblmetlijnenlinks\">$GiftHuisnr</td>";
			echo "<td class=\"tblmetlijnenlinks\">$GiftBusnr</td>";
			echo "<td class=\"tblmetlijnenlinks\">$GiftPostcode</td>";
			
			echo "<td class=\"tblmetlijnenlinks\">$GiftGemeente</td>";
			echo "<td class=\"tblmetlijnenlinks\">$GiftBedrag</td>";
			if ($datum <= $GiftVervalDatum)
			{
				echo "<td class=\"tblmetlijnenlinks\">$GiftDatum</td>";
			}
			else
			{
				echo "<td class=\"tblmetlijnenlinkserror\">$GiftDatum</td>";
			}
			echo "<td class=\"tblmetlijnenlinks\">$GiftOpmerking</td>";
			echo "</tr>";
		}
		echo "</table>";

	}

?>