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
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
		{
			//alle ontleners tonen, ook de verwijderde
			$query  = "select * from tbl_ontlener WHERE OntlenerNaam like '%$zoeknaam%' ORDER BY OntlenerNaam, OntlenerVoornaam, OntlenerPostcode, OntlenerStraat, OntlenerHuisnr";
		}
		else
		{
			$query  = "select * from tbl_ontlener WHERE OntlenerNaam like '%$zoeknaam%' AND isnull(OntlenerInGebruik) ORDER BY OntlenerNaam, OntlenerVoornaam, OntlenerPostcode, OntlenerStraat, OntlenerHuisnr";
		}
		if ($debug==1)
		{
			echo "$query<br>";
		}
		$result = mysqli_query($link, $query);
		echo "<br>";
		?>
		<table id="tblontlener" class="tblmetlijnenlinks">
			<?php
				if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
				{
				?>
				<th  class="tblmetlijnenlinks" width=50>Nr</th>
				<?php
				}
				?>
				
			<th  class="tblmetlijnenlinks" width=200>Naam</th>
			<th  class="tblmetlijnenlinks" width=100>Voornaam</th>
			<th  class="tblmetlijnenlinks" width=200>Straat</th>
			<th  class="tblmetlijnenlinks" width=10>Huisnr</th>
			<th  class="tblmetlijnenlinks" width=10>Busnr</th>
			<th  class="tblmetlijnenlinks" width=10>Postcode</th>
			<th  class="tblmetlijnenlinks" width=150>Gemeente</th>
			<th  class="tblmetlijnenlinks" width=100>Telefoon</th>
			<th  class="tblmetlijnenlinks" width=200>Rekeningnummer</th>
			<th  class="tblmetlijnenlinks" width=200>Mailadres</th>
		<?php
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
			$OntlenerInGebruik=$row['OntlenerInGebruik'];
			
			echo "<tr class=\"tblmetlijnenlinks\">";
			if ($OntlenerInGebruik=="N")
			{
				if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
				{
					echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerNr</span></td>";
				}
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerNaam</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerVoornaam</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerStraat</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerHuisnr</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerBusnr</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerPostcode</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerGemeente</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerTelefoon</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerReknr</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$OntlenerMailadres</span></td>";
				echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">Niet actief</span></td>";
				/*echo "<td class=\"tblmetlijnenlinks\">";
				echo "<input type=\"image\" src=\"pictures\Welzichtbaar.png\" height=15px onclick=\"OntlenerActivate('$OntlenerNr')\" >";
				echo "</td>";*/
			}
			else
			{
				if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
				{
					echo "<td class=\"tblmetlijnenlinks\">$OntlenerNr</td>";
				}
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerNaam</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerVoornaam</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerStraat</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerHuisnr</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerBusnr</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerPostcode</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerGemeente</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerTelefoon</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerReknr</td>";
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerMailadres</td>";
				
				echo "<td class=\"tblmetlijnenlinks\">";
				echo "<input type=\"image\" src=\"pictures\aanpassen.jpg\" height=15px onclick=\"OntlenerWijzig('$OntlenerNr')\" >";
				echo "&nbsp&nbsp&nbsp<input type=\"image\" src=\"pictures\Nietzichtbaar.png\" height=15px onclick=\"OntlenerDelete('$OntlenerNr')\" >";
				echo "</td>";
			}
			echo "</tr>";
		}
		echo "</table>";
	}
?>