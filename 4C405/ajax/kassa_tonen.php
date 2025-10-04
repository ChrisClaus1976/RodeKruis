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
	$newdate = date("Y-m-d", strtotime("-1 months"));
	$startdatum=$newdate;
	$einddatum=$datum;
	if (isset($_GET['startdatum']))
	{
		$startdatum=$_GET['startdatum'];
	}
	if (isset($_GET['einddatum']))
	{
		$einddatum=$_GET['einddatum'];
	}
	
	//kasbedrag bepalen
	$query  = "select sum(BedragIn) as TotBedragIn from tbl_betaling WHERE Betaalmethode=1";
	$result = mysqli_query($link, $query);
	while($rowbetaling = mysqli_fetch_assoc($result))
	{
		$TotBedragIn = $rowbetaling['TotBedragIn'];
	}
	$query  = "select sum(BedragUit) as TotBedragUit from tbl_betaling WHERE Betaalmethode=1";
	$result = mysqli_query($link, $query);
	while($rowbetaling = mysqli_fetch_assoc($result))
	{
		$TotBedragUit = $rowbetaling['TotBedragUit'];
	}
	
	$kasbedrag=$TotBedragIn-$TotBedragUit;
	$vorigbedrag=$kasbedrag;
	
	
	//echo "startdatum: $startdatum - einddatum: $einddatum<br>";
	if ($startdatum=='')
	{
		$startdatum="1990-01-01";
	}
	echo "<br>";
	$query  = "select * from tbl_betaling WHERE Betaalmethode=1 AND Datum >= '$startdatum' AND Datum <= '$einddatum' ORDER BY Datum DESC, Bonnr DESC";
				$result = mysqli_query($link, $query);
				
				?>
				<table id="tbl_afdeling" class="tblmetlijnenlinks">
					<th  class="tblmetlijnenlinks" width=80>Datum</th>
					<th  class="tblmetlijnenlinks" width=50>Bonnr</th>
					<!--<th  class="tblmetlijnenlinks" width=100>Betaalmethode</th>-->
					<th  class="tblmetlijnenrechts" width=100>Bedrag in</th>
					<th  class="tblmetlijnenrechts" width=90>Waarborg in</th>
					<th  class="tblmetlijnenrechts" width=75>Huur in</th>
					<th  class="tblmetlijnenrechts" width=90>Verkoop in</th>
					<th  class="tblmetlijnenrechts" width=90>Vervoer in</th>
					<th  class="tblmetlijnenrechts" width=90>Schade in</th>
					<th  class="tblmetlijnenrechts" width=75>Gift</th>
					<th  class="tblmetlijnenrechts" width=100>Bedrag uit</th>
					<th  class="tblmetlijnenrechts" width=100>Waarborg uit</th>
					<th  class="tblmetlijnenlinks" width=200>Opmerking</th>
					
				<?php
				while($rowbetaling = mysqli_fetch_assoc($result))
				{
					$Datum=$rowbetaling['Datum'];
					$Bonnr=$rowbetaling['Bonnr'];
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
					$Opmerking=$rowbetaling['Opmerking'];
									
					
					echo "<tr class=\"tblmetlijnenlinks\">";
					echo "<td class=\"tblmetlijnenlinks\">$Datum</td>";
					if ($Bonnr != '0')
					{
						echo "<td class=\"tblmetlijnenlinks\">$Bonnr</td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenlinks\"></td>";
					}
					//$betaalmethode=$arr_betaalmethode[$Betaalmethode];
					//echo "<td class=\"tblmetlijnenlinks\">$betaalmethode</td>";
					if ($BedragIn==0 || $BedragIn=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($BedragIn,2,",","")." €</b></td>";
					}
					if ($WaarborgIn==0 || $WaarborgIn=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($WaarborgIn,2,",","")." €</td>";
					}
					if ($HuurIn==0 || $HuurIn=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($HuurIn,2,",","")." €</td>";
					}
					if ($VerkoopIn==0 || $VerkoopIn=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($VerkoopIn,2,",","")." €</td>";
					}
					if ($VervoerIn==0 || $VervoerIn=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($VervoerIn,2,",","")." €</td>";
					}
					if ($SchadeIn==0 || $SchadeIn=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($SchadeIn,2,",","")." €</td>";
					}
					if ($Gift==0 || $Gift=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($Gift,2,",","")." €</td>";
					}
					
					if ($BedragUit==0 || $BedragUit=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\"><b>".number_format($BedragUit,2,",","")." €</b></td>";
					}
					if ($WaarborgUit==0 || $WaarborgUit=='')
					{
						echo "<td class=\"tblmetlijnenrechts\"></td>";
					}
					else
					{
						echo "<td class=\"tblmetlijnenrechts\">".number_format($WaarborgUit,2,",","")." €</td>";
					}
					
					echo "<td class=\"tblmetlijnenlinks\">$Opmerking</td>";
					//saldo bepalen
					echo "<td class=\"tblmetlijnenrechts\">".number_format($vorigbedrag,2,",","")." €</td>";
					$saldo=$vorigbedrag + $BedragUit - $BedragIn;
					
					$vorigbedrag = $saldo;
					echo "</tr>";
				}
				echo "</table>";


?>