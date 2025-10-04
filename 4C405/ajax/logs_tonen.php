<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('../includes/db_conn.php');
	include('../includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
		
	function toon_tabel($link, $result, $arr_consulentnaam, $arr_consulentvoornaam)
	{
		?>
		<table id="tbl_afdeling" class="tblmetlijnenlinks">
			<th  class="tblmetlijnenlinks" width=80>Datum</th>
			<th  class="tblmetlijnenlinks" width=50>Tijd</th>
			<th  class="tblmetlijnenlinks" width=150>Consulent</th>
			<th  class="tblmetlijnenlinks" width=300>Actie</th>
			<th  class="tblmetlijnenlinks" width=110>Melding</th>
			<th  class="tblmetlijnenlinks" width=110>Waarde</th>
		
		<?php
		$aantalrecords = mysqli_num_rows($result);
		//echo "Aantal: $aantalrecords<br>";
		if ($aantalrecords > 0)
		{
			while($row = mysqli_fetch_assoc($result))
			{
				$LogDatum=$row['LogDatum'];
				$LogTijd=$row['LogTijd'];
				$Consulent=$row['LogConsulent'];
				$LogActie=$row['LogActie'];
				$LogMelding=$row['LogMelding'];
				$LogWaarde=$row['LogWaarde'];
				
				
				
				echo "<tr class=\"tblmetlijnenlinks\">";
				
				echo "<td class=\"tblmetlijnenlinks\">$LogDatum</td>";
				echo "<td class=\"tblmetlijnenlinks\">$LogTijd</td>";
				if ($Consulent==0)
				{
					echo "<td class=\"tblmetlijnenlinks\"></td>";
				}
				else
				{
					echo "<td class=\"tblmetlijnenlinks\">$arr_consulentvoornaam[$Consulent] $arr_consulentnaam[$Consulent]</td>";
				}
				echo "<td class=\"tblmetlijnenlinks\">$LogActie</td>";
				echo "<td class=\"tblmetlijnenlinks\">$LogMelding</td>";
				echo "<td class=\"tblmetlijnenlinks\">$LogWaarde</td>";
				
				echo "</tr>";
			}
		}
		echo "</table>";
		exit();
	}
	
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
	
	echo "<h2>Log</h2>";
	$query  = "select * from tbl_log  ORDER BY LogDatum DESC, LogTijd DESC";
	$result = mysqli_query($link, $query);
	
	
	toon_tabel($link, $result, $arr_consulentnaam, $arr_consulentvoornaam);
	
	


?>