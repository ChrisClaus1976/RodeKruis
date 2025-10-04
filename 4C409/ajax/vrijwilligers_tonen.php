<?php
	session_name('RKUitleendienst');
	session_start();
	$debug=0; 
	//$debug = 1; //op 1 zetten om te debuggen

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
		echo "<h3>Actieve vrijwilligers</h3>";
		$query  = "select * from tbl_vrijwilliger WHERE Naam like '%$zoeknaam%' AND Actief='J' ORDER BY Naam, Voornaam";
		
		//echo "$query<br>";
		$result = mysqli_query($link, $query);
		?>
		<table id="tblgift" class="tblmetlijnenlinks">
			<th  class="tblmetlijnenlinks" width=100>RK nr</th>
			<th  class="tblmetlijnenlinks" width=200>Naam</th>
			<th  class="tblmetlijnenlinks" width=200>Voornaam</th>
			<th  class="tblmetlijnenlinks" width=150>Straat</th>
			<th  class="tblmetlijnenlinks" width=10>Huisnr</th>
			<th  class="tblmetlijnenlinks" width=10>Busnr</th>
			<th  class="tblmetlijnenlinks" width=10>Postcode</th>
			<th  class="tblmetlijnenlinks" width=150>Gemeente</th>
			<th  class="tblmetlijnenlinks" width=50>Actief</th>
		<?php
		while($row = mysqli_fetch_assoc($result))
		{
			$RkNr=$row['RkNr'];
			$Naam=$row['Naam'];
			$Voornaam=$row['Voornaam'];
			$Straat=$row['Straat'];
			$Huisnr=$row['Huisnr'];
			$Busnr=$row['Busnr'];
			$Postcode=$row['Postcode'];
			$Gemeente=$row['Gemeente'];
			$Actief=$row['Actief'];

			echo "<tr class=\"tblmetlijnenlinks\">";
			echo "<td class=\"tblmetlijnenlinks\">$RkNr<br></td>";
			echo "<td class=\"tblmetlijnenlinks\">$Naam</td>";
			echo "<td class=\"tblmetlijnenlinks\">$Voornaam</td>";
			echo "<td class=\"tblmetlijnenlinks\">$Straat</td>";
			echo "<td class=\"tblmetlijnenlinks\">$Huisnr</td>";
			echo "<td class=\"tblmetlijnenlinks\">$Busnr</td>";
			echo "<td class=\"tblmetlijnenlinks\">$Postcode</td>";
			echo "<td class=\"tblmetlijnenlinks\">$Gemeente</td>";
			echo "<td class=\"tblmetlijnenlinks\">$Actief</td>";
			echo "</tr>";
		}
		echo "</table>";

		echo "<h3>Niet actieve vrijwilligers</h3>";
		$query  = "select * from tbl_vrijwilliger WHERE Naam like '%$zoeknaam%' AND Actief<>'J' ORDER BY Naam, Voornaam";
		
		//echo "$query<br>";
		$result = mysqli_query($link, $query);
		?>
		<table id="tblgift" class="tblmetlijnenlinks">
			<th  class="tblmetlijnenlinks" width=100>RK nr</th>
			<th  class="tblmetlijnenlinks" width=200>Naam</th>
			<th  class="tblmetlijnenlinks" width=200>Voornaam</th>
			<th  class="tblmetlijnenlinks" width=150>Straat</th>
			<th  class="tblmetlijnenlinks" width=10>Huisnr</th>
			<th  class="tblmetlijnenlinks" width=10>Busnr</th>
			<th  class="tblmetlijnenlinks" width=10>Postcode</th>
			<th  class="tblmetlijnenlinks" width=150>Gemeente</th>
			<th  class="tblmetlijnenlinks" width=50>Actief</th>
		<?php
		while($row = mysqli_fetch_assoc($result))
		{
			$RkNr=$row['RkNr'];
			$Naam=$row['Naam'];
			$Voornaam=$row['Voornaam'];
			$Straat=$row['Straat'];
			$Huisnr=$row['Huisnr'];
			$Busnr=$row['Busnr'];
			$Postcode=$row['Postcode'];
			$Gemeente=$row['Gemeente'];
			$Actief=$row['Actief'];
			echo "<tr class=\"tblmetlijnenlinks\">";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$RkNr</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Naam</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Voornaam</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Straat</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Huisnr</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Busnr</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Postcode</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Gemeente</span></td>";
			echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$Actief</span></td>";
			
		}
		echo "</table>";
	}

?>