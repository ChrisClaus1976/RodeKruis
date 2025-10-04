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
		//var_dump($result);
		
		?>
		<table id="tbl_afdeling" class="tblmetlijnenlinks">
			<th  class="tblmetlijnenlinks" width=20></th>
			<th  class="tblmetlijnenlinks" width=80>Datum</th>
			<th  class="tblmetlijnenlinks" width=50>Bonnr</th>
			<th  class="tblmetlijnenlinks" width=250>Ontlener</th>
			<th  class="tblmetlijnenrechts" width=100>Bedrag uit</th>
			<th  class="tblmetlijnenlinks" width=110>Datum betaling</th>
		
		<?php
		$aantalrecords = mysqli_num_rows($result);
		echo "Aantal: $aantalrecords<br>";
		if ($aantalrecords > 0)
		{
			while($rowterugstorting = mysqli_fetch_assoc($result))
			{
				$Datum=$rowterugstorting['Datum'];
				$Bonnr=$rowterugstorting['Bonnr'];
				$BedragUit=$rowterugstorting['BedragUit'];
				$Consulent=$rowterugstorting['Consulent'];
				$DatumUitgevoerd=$rowterugstorting['DatumUitgevoerd'];
				//bongegevens
				$querybon  = "select * from tbl_bon WHERE BonNr =  $Bonnr";
				$resultbon = mysqli_query($link, $querybon);
				while($rowbon = mysqli_fetch_assoc($resultbon))
				{			
					$BonOntlenerNr=$rowbon['BonOntlenerNr'];
				}
				//gegevens ontlener
				$queryontlener  = "select * from tbl_ontlener WHERE OntlenerNr =  $BonOntlenerNr";
				$resultontlener = mysqli_query($link, $queryontlener);
				while($rowontlener = mysqli_fetch_assoc($resultontlener))
				{			
					$OntlenerNaam=$rowontlener['OntlenerNaam'];
					$OntlenerVoornaam=$rowontlener['OntlenerVoornaam'];
				}
				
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
				
				/*if ($Consulent==0 || $Consulent=='')
				{
					echo "<td class=\"tblmetlijnenrechts\"></td>";
				}
				else
				{
					echo "<td class=\"tblmetlijnenrechts\">$arr_consulentvoornaam[$Consulent] $arr_consulentnaam[$Consulent]</td>";
				}*/
				echo "<td class=\"tblmetlijnenlinks\">$OntlenerVoornaam $OntlenerNaam</td>";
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
	
	
	toon_tabel($link, $result, $arr_consulentnaam, $arr_consulentvoornaam);
	
	echo "<h2>Betaalde terugstortingen</h2>";
	//$query  = "select * from tbl_terugstorting WHERE DatumUitgevoerd <> '' ORDER BY Datum DESC, Bonnr DESC";
	$query  = "select * from tbl_terugstorting WHERE NOT isnull(DatumUitgevoerd) ORDER BY Datum DESC, Bonnr DESC";
	//echo "$query<br>";
	$result = mysqli_query($link, $query);
	
	
	toon_tabel($link, $result, $arr_consulentnaam, $arr_consulentvoornaam);
	
	


?>