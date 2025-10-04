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
		
	function toon_tabel($result, $arr_consulentnaam, $arr_consulentvoornaam)
	{
		?>
		<table id="tbl_afdeling" class="tblmetlijnenlinks">
			<th  class="tblmetlijnenlinks" width=20></th>
			<th  class="tblmetlijnenlinks" width=80>Datum</th>
			<th  class="tblmetlijnenlinks" width=50>Bonnr</th>
			<th  class="tblmetlijnenlinks" width=100>Consulent</th>
			<th  class="tblmetlijnenrechts" width=100>Bedrag uit</th>
			<th  class="tblmetlijnenlinks" width=110>Datum betaling</th>
		
		<?php
		while($rowterugstorting = mysqli_fetch_assoc($result))
		{
			$Datum=$rowterugstorting['Datum'];
			$Bonnr=$rowterugstorting['Bonnr'];
			$BedragUit=$rowterugstorting['BedragUit'];
			$Consulent=$rowterugstorting['Consulent'];
			$DatumUitgevoerd=$rowterugstorting['DatumUitgevoerd'];
						
			
			echo "<tr class=\"tblmetlijnenlinks\">";
			echo "<td class=\"tblmetlijnenlinks\"><a href=\"bon.php?bonnr=$Bonnr\"><img src=\"pictures/vergrootglas.jpg\" style=\"height:20;border:0;\"></a></td>";
			echo "<td class=\"tblmetlijnenlinks\">$Datum</td>";
			if ($Bonnr != '0')
			{
				echo "<td class=\"tblmetlijnenlinks\">$Bonnr</td>";
				
			}
			else
			{
				echo "<td class=\"tblmetlijnenlinks\"></td>";
			}
			
			if ($Consulent==0 || $Consulent=='')
			{
				echo "<td class=\"tblmetlijnenrechts\"></td>";
			}
			else
			{
				echo "<td class=\"tblmetlijnenrechts\">$arr_consulentvoornaam[$Consulent] $arr_consulentnaam[$Consulent]</td>";
			}
			if ($BedragUit==0 || $BedragUit=='')
			{
				echo "<td class=\"tblmetlijnenrechts\"></td>";
			}
			else
			{
				echo "<td class=\"tblmetlijnenrechts\">".number_format($BedragUit,2,",","")." €</td>";
			}
			
			if ($DatumUitgevoerd==0 || $DatumUitgevoerd=='')
			{
				echo "<td class=\"tblmetlijnenrechts\"></td>";
			}
			else
			{
				echo "<td class=\"tblmetlijnenrechts\">$DatumUitgevoerd</td>";
			}
			
			echo "</tr>";
		}
		echo "</table>";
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
	
	echo "<h2>Openstaande terugstortingen</h2>";
	$query  = "select * from tbl_terugstorting WHERE DatumUitgevoerd IS NULL ORDER BY Datum DESC, Bonnr DESC";
	$result = mysqli_query($link, $query);
	
	
	toon_tabel($result, $arr_consulentnaam, $arr_consulentvoornaam);
	
	echo "<h2>Betaalde terugstortingen</h2>";
	$query  = "select * from tbl_terugstorting WHERE DatumUitgevoerd <> '' ORDER BY Datum DESC, Bonnr DESC";
	$result = mysqli_query($link, $query);
	
	
	toon_tabel($result, $arr_consulentnaam, $arr_consulentvoornaam);
	
	


?>