<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('includes/db_conn.php');
	include('includes/opmaak.php');
	
	
	$debug = 0;
	$debug = 1; //op 1 zetten om te debuggen
	
	$test = 0;
	//$test = 1; //op 1 zetten om te testen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');

?>

<html>
<head>
	<meta charset="UTF-8">
	<script type="text/javascript">			
				
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Giften', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="10")
		{
			echo "<h2>Giften inlezen uit Olga</h2>";
				
			require_once __DIR__ . '/vendor/shuchkin/simplexlsx/src/SimpleXLSX.php';	
			$bestand="olga.xlsx";	
			//upload maken van bestand
			
			$consultnr = $_SESSION['ConsulentNr'];
			$datum=date('Y-m-d');
			$tijd=date('H:i:s', time());
			$ipadres=$_SERVER['REMOTE_ADDR'];
			$querylog = "INSERT into tbl_log 
						(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding, LogWaarde) 
						values ('$datum', \"$tijd\", \"$consultnr\", \"Inlezen giften Olga\", \"$bestand\", \"$ipadres\")";
			if (mysqli_query($link, $querylog))
			{
				//echo "insert in LOG=OK.<br>";
			}
			else
			{
				echo "Error schrijven in log.".mysqli_error($link)."<br>";
				if ($debug==1)
				{
					echo $querylog."<br>";
				}
			}			
			if ( $xlsx = SimpleXLSX::parse($bestand)) 
			{
				//tabblad "Sponsors historiek" is nodig
				if ($debug==1)
				{
					echo '<pre>'.print_r( $xlsx->sheetNames(), true ).'</pre>';
					echo '<h2>'.$xlsx->sheetName( 17 ).'</h2>';
				}
				$dim = $xlsx->dimension( 17 );
				$num_cols = $dim[0];
				$num_rows = $dim[1];
				if ($debug==1)
				{
					echo "kolom: $num_cols - rij: $num_rows<br>";
					
				}

				$aantalnieuw=0;
				$aantalaangepast=0;
				$aantalzelfde=0;
				foreach ( $xlsx->rows( 17 ) as $rij ) //tabblad  inlezen
				{
					if ($debug==1)
					{
						print_r($rij);
						echo "<br>";
					}
					
					$contactnr=$rij[2];
					$voornaam=$rij[4];
					$naam=$rij[5];
					$straat=$rij[6];
					$huisnr=$rij[7];
					$busnr=$rij[8];
					$postcode=$rij[9];
					$gemeente=$rij[10];
					$datumgift=$rij[11];
					$rijnr=$rij[18];
					
					if ($debug==1)
					{
						echo "$contactnr - $voornaam - $naam - $straat $huisnr $busnr $postcode $gemeente - $datumgift - $rijnr<br>";
					}
					
					if (is_numeric($rijnr) and $datumgift!="")
					{
						//datum >= 01/01/2020 ??
						if ($datumgift >= "2020-01-01")
						{
							//echo "$contactnr $voornaam $naam $straat $huisnr $busnr $postcode $gemeente $datumgift<br>";
							//controleren of giftcontact bestaat
							$query  = "select * from tbl_gift WHERE GiftContactnr='$contactnr'";
							$result = mysqli_query($link, $query);
							$aantalrecord = mysqli_num_rows($result);
							if ($aantalrecord==0)
							{
								//echo "aanmaken<br>";
								$querygift = "INSERT into tbl_gift 
											(GiftContactnr, GiftVoornaam, GiftAchternaam, GiftStraat, GiftHuisnr, GiftBusnr, GiftPostcode, GiftGemeente, GiftDatum) 
											values (\"$contactnr\", \"$voornaam\", \"$naam\", \"$straat\", \"$huisnr\", \"$busnr\", \"$postcode\", \"$gemeente\", '$datumgift')";
								if ($test==1)
								{
									echo "Nieuwe gift: $contactnr $voornaam $naam $straat $huisnr $busnr $postcode $gemeente $datumgift<br>";
									$aantalnieuw++;
								}
								else
								{
									if (mysqli_query($link, $querygift))
									{
										//echo "insert in LOG=OK.<br>";
										echo "Nieuwe gift: $contactnr $voornaam $naam $straat $huisnr $busnr $postcode $gemeente $datumgift<br>";
										$aantalnieuw++;
									}
									else
									{
										echo "Error schrijven.".mysqli_error($link)."<br>";
										echo $querygift."<br>";
									}	
								}
							}
							else
							{
								while($row = mysqli_fetch_assoc($result))
								{
									$GiftDatum = $row['GiftDatum'];
									$datum_gift = date_create($datumgift);
									$datum_gift = date_format($datum_gift,'Y-m-d');
									//echo "datum xls: $datum_gift - datum db: $GiftDatum<br>";
									if ($GiftDatum != $datum_gift)
									{
										//echo "contact bestaat<br>";
										$querygift = "UPDATE tbl_gift SET 
											GiftVoornaam = \"$voornaam\",
											GiftAchternaam = \"$naam\", 
											GiftStraat = \"$straat\", 
											GiftHuisnr = \"$huisnr\", 
											GiftBusnr = \"$busnr\", 
											GiftPostcode = \"$postcode\", 
											GiftGemeente = \"$gemeente\", 
											GiftDatum = '$datumgift'
											
											WHERE GiftContactnr='".$contactnr."'";
										if ($test==1)
										{
											echo "Aangepast: Giftgegevens werden aangepast voor $contactnr ($voornaam $naam) - $datumgift<br>";
											$aantalaangepast++;
										}
										else
										{
											if (mysqli_query($link, $querygift))
											{
												echo "Aangepast: Giftgegevens werden aangepast voor $contactnr ($voornaam $naam) - $datumgift<br>";
												$aantalaangepast++;
											}
											else
											{
												echo "Error schrijven.".mysqli_error($link)."<br>";
												echo $querygift."<br>";
											}
										}
									}
									else
									{
										//echo "Zelfde datum<br>";
										$aantalzelfde++;
									}
								}
							}
						}
					}
				}
				echo "Alles ingelezen en verwerkt.<br>";
				echo "Nieuw: $aantalnieuw<br>Aangepast: $aantalaangepast<br>Zelfde datum: $aantalzelfde<br>";
			}
		}
		else
		{
			header("Location: ./");
		}
	}
	else
	{
		header("Location: ./");
	}
	if ($debug==1)
	{
		var_dump($_SESSION);
	}
	eind_tabel();

?>
