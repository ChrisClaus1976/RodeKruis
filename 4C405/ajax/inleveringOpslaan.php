<?php
	session_name("RKUitleendienst");
	session_start();
	error_reporting(E_ALL);
	//includen van php-bestanden
	include('../includes/db_conn.php');
	include('../includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	if ($debug==1)
	{
		echo "DEBUG: start opslaan inlevering<br>";
	}
	if (isset($_GET['bonnr']))
	{
		$strOutput=$_GET['bonnr'];
		$strStatus="1";
		$cash=$_GET['cash'];
		//komma vervangen door punt
		$cash=str_replace(",",".",$cash);
		$cash=str_replace("€","",$cash);
		$cash=str_replace(" ","",$cash);
		if ($debug==1)
		{
			echo "DEBUG: Cash: $cash<br>";
		}
		//numeric
		if (is_numeric($cash))
		{
			if ($debug==1)
			{
				echo "DEBUG: isnumeric cash<br>";
			}
			$aantal_artikels=$_SESSION['Inlevering']['aantal_artikels'];
			$bonnr=$_SESSION['Inlevering']['bonnr'];
			$verschil=$_SESSION['Inlevering']['verschil'];
			$betaalmethode=$_SESSION['Inlevering']['betaalmethode'];
			$beschadigd=$_SESSION['Inlevering']['beschadigd'];
			$aantalperiodes=$_SESSION['Inlevering']['aantalperiodes'];
			$arr_artikelnr=$_SESSION['Inlevering']['artikelnr'];
			$arr_artikel=$_SESSION['Inlevering']['artikel'];
			$consultnr=$_SESSION['ConsulentNr'];
			$verschil=abs($verschil);
			if ($cash >= $verschil && $betaalmethode==1)
			{ 
				$strOutput="<h2>Het ingegeven bedrag is te weinig</h2>";
				$strStatus="0";
				echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
			}
			else
			{
				//openstaande schulden?
				$openstaandeschulden="N";
				$querybon  = "select * from tbl_bon WHERE BonNr=$bonnr ";
				if ($debug==1)
				{
					echo "DEBUG: Querybon: $querybon<br>";
				}
				$resultbon = mysqli_query($link, $querybon);
				while($rowbon = mysqli_fetch_assoc($resultbon))
				{
					$BonVervoerAanrekenen=$rowbon['BonVervoerAanrekenen'];
					$BonBetaalmethode=$rowbon['BonBetaalmethode'];
					$VerkoopBon=$rowbon['VerkoopBon']; //is deze bon enkel verkoop artikelen?
					if ($BonVervoerAanrekenen=="J")
					{
						if ($debug==1)
						{
							echo "DEBUG: Vervoerkosten werden aangerekend<br>";
						}
						$BonVervoerkost=$rowbon['BonVervoerkost'];
						//betaling opzoeken en kijken of er vervoerskosten bestaald zijn.
						$TotVervoerIn=0;
						$querybetaling  = "select sum(VervoerIn) as TotVervoerIn, sum(BedragIn) as TotBedragIn  from tbl_betaling WHERE Bonnr=$bonnr ";
						if ($debug==1)
						{
							echo "DEBUG: Querybetaling: $querybetaling<br>";
						}
						$resultbetaling = mysqli_query($link, $querybetaling);
						while($rowbetaling = mysqli_fetch_assoc($resultbetaling))
						{
							$TotVervoerIn = $rowbetaling['TotVervoerIn'];
							$TotBedragIn = $rowbetaling['TotBedragIn'];
						}
						if ($TotVervoerIn < $BonVervoerkost)
						{
							$openstaandeschulden="J";
							if ($debug==1)
							{
								echo "DEBUG: Vervoerkosten werden niet betaald<br>";
							}
						}
						else
						{
							if ($debug==1)
							{
								echo "DEBUG: Vervoerkosten werden wel betaald<br>";
							}
						}
					}
					else
					{
						if ($debug==1)
						{
							echo "DEBUG: Vervoerkosten werden niet aangerekend<br>";
						}
					}
				}
				
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."'";
				if ($debug==1)
				{
					echo "DEBUG: Querybonlijn: $querybonlijn<br>";
				}
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$waarborgbon=$rowbonlijn['WaarborgBon'];
					$huurbon=$rowbonlijn['HuurBon'];
					$verkoopbon=$rowbonlijn['VerkoopBon'];
					$waarborgbetaald=$rowbonlijn['WaarborgBetaald'];
					$huurbetaald=$rowbonlijn['HuurBetaald'];
					$verkoopbetaald=$rowbonlijn['VerkoopBetaald'];
					if ($waarborgbetaald<$waarborgbon || $huurbetaald<$huurbon || $verkoopbetaald<$verkoopbon)
					{
						$openstaandeschulden="J";
						if ($debug==1)
						{
							echo "DEBUG: Er zijn nog ooenstaande schulden<br>";
						}
					}
				}
				if ($debug==1)
				{
					echo "DEBUG: Openstaande schulden: ";
					if ($openstaandeschulden=="J")
					{
						echo "ja<br>";
					}
					else
					{
						echo "nee<br>";
					}
				}
				
				//artikel per artikel dat ingeleverd wordt overlopen
				$totaalwaarborgterug=0;
				$totaalhuurbetaald=0;
				$totaalhuurbon=0;
				for ($x = 1; $x <= $aantal_artikels; $x++) 
				{
					$artikelnr=$arr_artikelnr[$x];
					$artikel=$arr_artikel[$x];
					if ($debug==1)
					{
						echo "DEBUG: Artikelnr: $artikelnr - Artikel: $artikel wordt opgezocht en aangepast.<br>";
					}
					
					//gegevens ophalen
					$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' AND ArtikelNr=$artikelnr";
					if ($debug==1)
					{
						echo "DEBUG: Querybonlijn: $querybonlijn<br>";
					}
					$resultbonlijn = mysqli_query($link, $querybonlijn);
					while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
					{
						$WaarborgBon=$rowbonlijn['WaarborgBon'];
						$HuurBon=$rowbonlijn['HuurBon'];
						$WaarborgBetaald=$rowbonlijn['WaarborgBetaald'];
						$HuurBetaald=$rowbonlijn['HuurBetaald'];
					}
					$totaalhuur=$HuurBon*$aantalperiodes;
					if ($beschadigd=="N" && $openstaandeschulden=="N")
					{
						$waarborgterug=$WaarborgBetaald;
					}
					else
					{
						$waarborgterug=0;
					}
					
					$totaalwaarborgterug=$totaalwaarborgterug + $waarborgterug;
					$totaalhuurbon=$totaalhuurbon+$totaalhuur;
					$totaalhuurbetaald=$totaalhuurbetaald+$HuurBetaald;
					if ($debug==1)
					{
						echo "DEBUG: WaarborgBon: $WaarborgBon - HuurBon: $HuurBon - HuurBetaald: $HuurBetaald - WaarborgBetaald: $WaarborgBetaald - WaarborgTerug: $waarborgterug - Totaal waarborg terug: $totaalwaarborgterug
						- Totaal huur bon: $totaalhuurbon - Totaal huur betaald: $totaalhuurbetaald<br>";
					}
					
					$querybonlijn = "UPDATE tbl_bonlijn SET 
						DatumInlevering='$datum', 
						BeschadigdInlevering='$beschadigd', 
						AantalPeriodes=$aantalperiodes,
						WaarborgTerug=$waarborgterug,
						HuurBonTotaal=$totaalhuur,
						OpenstaandBijInlevering='$openstaandeschulden',
						ConsulentTerug='$consultnr'
						WHERE BonNr='".$bonnr."' AND ArtikelNr=$artikelnr";
					if ($debug==1)
					{
						echo "DEBUG: Querybonlijn: $querybonlijn<br>";
					}
					if (mysqli_query($link, $querybonlijn))
					{
						if ($debug==1)
						{
							echo "DEBUG: Bonlijn aangepast<br>";
						}
					}
					else
					{
						$strOutput= $strOutput."Er is een fout opgetreden (Error 10003)<br>";
						//$strOutput= $strOutput."Error description: ".mysqli_error($link);
						$strStatus="0";
					}
					//vooraad opzoeken
					$queryartikel  = "select * from tbl_artikel WHERE ArtikelNr=$artikelnr";
					$resultartikel = mysqli_query($link, $queryartikel);
					while($rowartikel = mysqli_fetch_assoc($resultartikel))
					{
						$ArtikelStock=$rowartikel['ArtikelStock'];
					}
					$ArtikelStock=$ArtikelStock + 1;
					$queryartikel = "UPDATE tbl_artikel SET 
						ArtikelStock = $ArtikelStock
						
						WHERE ArtikelNr='".$artikelnr."'";
					if ($debug ==1)
					{
						echo "DEBUG: $queryartikel<br>";
					}
					if (mysqli_query($link, $queryartikel))
					{
						if ($debug == 1)
						{
							echo "DEBUG: Artikel voorraad aangepast<br>";
						}
					}
					//artikel beschadigd
					if ($beschadigd=="J")
					{
						$queryartikel = "UPDATE tbl_artikel SET 
							ArtikelInGebruik = \"D\"
							
							WHERE ArtikelNr='".$artikelnr."'";
						if ($debug ==1)
						{
							echo "DEBUG: $queryartikel<br>";
						}
						if (mysqli_query($link, $queryartikel))
						{
							if ($debug == 1)
							{
								echo "DEBUG: Artikel status aangepast naar defect<br>";
							}
						}	
					}
				}	
				
				//zijn alle artikels terug --> bon afsluiten
				$nogopenlijnen=false;
				$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."'";
				if ($debug==1)
				{
					echo "DEBUG: Zijn alle artikels terug? - Querybonlijn: $querybonlijn<br>";
				}
				$resultbonlijn = mysqli_query($link, $querybonlijn);
				while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
				{
					$ArtikelNr = $rowbonlijn['ArtikelNr'];
					//verbruiksartikel
					$queryartikel  = "select * from tbl_artikel	WHERE ArtikelNr='".$ArtikelNr."'";
					$resultartikel = mysqli_query($link, $queryartikel);
					while($rowartikel = mysqli_fetch_assoc($resultartikel))
					{
						$ArtikelGroepNr=$rowartikel['ArtikelGroepNr'];
					}
					$queryartikelgroep  = "select * from tbl_artikelgroep	WHERE ArtikelGroepNr='".$ArtikelGroepNr."'";
					$resultartikelgroep = mysqli_query($link, $queryartikelgroep);
					while($rowartikelgroep = mysqli_fetch_assoc($resultartikelgroep))
					{
						$ArtikelGroepVerbruiksartikel=$rowartikelgroep['ArtikelGroepVerbruiksartikel'];
					}
					if ($ArtikelGroepVerbruiksartikel=="N")
					{
						$DatumInlevering=$rowbonlijn['DatumInlevering'];
						if ($DatumInlevering=="")
						{
							//$artnr = $rowbonlijn['ArtikelNr'];
							//echo "VerkoopBon = $VerkoopBon ($artnr)<br>";
							if ($VerkoopBon==0)
							{
								$nogopenlijnen=true;
								if ($debug==1)
								{
									echo "DEBUG: Nog open lijnen<br>";
								}
							}
						}
					}
				}
				
				if ($nogopenlijnen==false)
				{
					//bon afsluiten
					$querybonlijn = "UPDATE tbl_bon SET 
						BonDatumInlevering='$datum', 
						BonInConsulentNr='$consultnr'
						WHERE BonNr='".$bonnr."'";
					if ($debug==1)
					{
						echo "DEBUG: Querybonlijn: $querybonlijn<br>";
					}
					if (mysqli_query($link, $querybonlijn))
					{
						if ($debug==1)
						{
							echo "DEBUG: Bon afgesloten<br>";
						}
					}
					else
					{
						$strOutput= $strOutput."Er is een fout opgetreden (Error 10002)<br>";
						//$strOutput= $strOutput."Error description: ".mysqli_error($link);
						$strStatus="0";
					}
				}
				

				//betaling cash --> betaling ingeven, anders teruggave ingeven
				$bedragterug=$totaalwaarborgterug-$totaalhuurbon+$totaalhuurbetaald;
				$huurverschil=$totaalhuurbon-$totaalhuurbetaald;
				if ($debug==1)
				{
					echo "DEBUG: Waarborg terug: $totaalwaarborgterug - Huur betaald: $totaalhuurbetaald - Huur te betalen: $totaalhuurbon<br>";
					echo "DEBUG: Bedrag terug: $bedragterug<br>";
				}
				if ($BonBetaalmethode==1)
				{
					//betaling ingeven
					if ($bedragterug==0)
					{
						//niets doen
					}
					else
					{
						if ($bedragterug<0)
						{
							//bijbetaling
							$bedragin=abs($bedragterug);
							$querybetaling = "INSERT into tbl_betaling
									(BonNr, Datum, Betaalmethode, BedragIn, WaarborgUit, HuurIn, Consulent, Opmerking)
									values 
									('$bonnr', '$datum', '$BonBetaalmethode', '$bedragin', '$totaalwaarborgterug', '$huurverschil', '$consultnr', \"Inlevering en bijbetaling\")";

							if ($debug==1)
							{
								echo "DEBUG: Querybetaling: $querybetaling<br>";
							}
						}
						else
						{
							//teruggave
							$querybetaling = "INSERT into tbl_betaling
									(BonNr, Datum, Betaalmethode, BedragUit, WaarborgUit, HuurIn, Consulent, Opmerking)
									values 
									('$bonnr', '$datum', '$BonBetaalmethode', '$bedragterug', '$totaalwaarborgterug', '$huurverschil', '$consultnr', \"Inlevering\")";

							if ($debug==1)
							{
								echo "DEBUG: Querybetaling: $querybetaling<br>";
							}
						}
						if (mysqli_query($link, $querybetaling))
						{
							if ($debug==1)
							{
								echo "DEBUG: Betaling geregistreerd<br>";
							}
						}
						else
						{
							$strOutput= $strOutput."Er is een fout opgetreden (Error 10001)<br>";
							//$strOutput= $strOutput."Error description: ".mysqli_error($link);
							$strStatus="0";
						}
					}
				}
				else
				{
					//terugbetaling ingeven
					if ($bedragterug <= 0)
					{
						//geen terugbetaling
					}
					else
					{
						$querybetaling = "INSERT into tbl_terugstorting
								(Bonnr, Datum, BedragUit, WaarborgUit, HuurIn, Consulent, Opmerking)
								values 
								('$bonnr', '$datum', '$bedragterug', '$totaalwaarborgterug', '$huurverschil', '$consultnr', \"Inlevering\")";

						if ($debug==1)
						{
							echo "DEBUG: Querybetaling: $querybetaling<br>";
						}
						if (mysqli_query($link, $querybetaling))
						{
							if ($debug==1)
							{
								echo "DEBUG: Betaling geregistreerd<br>";
							}
						}
						else
						{
							$strOutput= $strOutput."Er is een fout opgetreden (Error 10001)<br>";
							//$strOutput= $strOutput."Error description: ".mysqli_error($link);
							$strStatus="0";
						}
					}
				}
				
				echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus, 'datum'=>$datum));
			}
		}
		else
		{
			//echo "<h2>Het ingegeven bedrag is ongeldig</h2>";
			$strOutput="<h2>Het ingegeven bedrag is ongeldig</h2>";
			$strStatus="0";
			echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus, 'datum'=>$datum));	
		}
	}
?>