<?php
	session_name('RKUitleendienst');
	session_start();
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen

	if(	isset($_GET['ontlener']) && $_GET['ontlener'] != '')
	{
		$ontlener=$_GET['ontlener'];
		include('../includes/db_conn.php');
		$naam = $_GET['naam'];
		$voornaam = $_GET['voornaam'];
		$straat = $_GET['straat'];
		$huisnr = $_GET['huisnr'];
		$busnr = $_GET['busnr'];
		$postcode = $_GET['postcode'];
		//$gemeente = $_GET['gemeente'];
		$telefoon = $_GET['telefoon'];
		$reknr = $_GET['reknr'];
		$mail = $_GET['mail'];
		if ($debug==1)
		{
			echo "ontlener: $ontlener<br>naam: $naam<br>voornaam: $voornaam<br>straat: $straat<br>huisnr: $huisnr<br>busnr: $busnr<br>postcode: $postcode<br>telefoon: $telefoon<br>rekeningnr: $reknr<br>mail: $mail<br>";
		}
		if ($ontlener=='nieuw')
		{
			$aantalrecords=0;
		}
		else
		{
			$query  = "select * from tbl_ontlener WHERE OntlenerNr=$ontlener";
			$result = mysqli_query($link, $query);
			if ($debug==1)
			{
				echo "$query<br>";
			}
			$aantalrecords = mysqli_num_rows($result);
		}
		if ($debug==1)
		{
			echo "Aantal gevonden ontleners: $aantalrecords<br>";
		}
		if ($aantalrecords == 0)
		{
			$OntlenerNaam="";
			$OntlenerVoornaam="";
			$OntlenerStraat="";
			$OntlenerHuisnr="";
			$OntlenerBusnr="";
			$OntlenerPostcode="";
		}
		else
		{
			while($row = mysqli_fetch_assoc($result))
			{
				$OntlenerNr=$row['OntlenerNr'];
				$OntlenerNaam=$row['OntlenerNaam'];
				$OntlenerVoornaam=$row['OntlenerVoornaam'];
				$OntlenerStraat=$row['OntlenerStraat'];
				$OntlenerHuisnr=$row['OntlenerHuisnr'];
				$OntlenerBusnr=$row['OntlenerBusnr'];
				$OntlenerPostcode=$row['OntlenerPostcode'];
				$OntlenerTelefoon=$row['OntlenerTelefoon'];
				$OntlenerReknr=$row['OntlenerReknr'];
				$OntlenerMailadres=$row['OntlenerMailadres'];
				$OntlenerGift=$row['OntlenerGift'];
				$OntlenerGiftDatum=$row['OntlenerGiftDatum'];
				$OntlenerActiefVrijwilliger=$row['OntlenerActiefVrijwilliger'];
				$OntlenerInGebruik=$row['OntlenerInGebruik'];
				$OntlenerWanbetaler=$row['OntlenerWanbetaler'];
				$OntlenerOpmerking=$row['OntlenerOpmerking'];
			}
		}
		//als naam, voornaam, straat, huisnr, busnr, postcode, gemeente wijzigen, nieuwe ontlener aanmaken
	
		if ($OntlenerNaam!=$naam || $OntlenerVoornaam!=$voornaam || $OntlenerStraat!=$straat || $OntlenerHuisnr!=$huisnr || $OntlenerBusnr!=$busnr || $OntlenerPostcode!=$postcode)
		{
			//gegevens zijn gewijzigd
			if ($debug==1)
			{
				echo "gegevens zijn gewijzigd<br>";
			}
			//opzoeken of er bonnen zijn op de oude naam, zoja, nieuwe ontlener aanmaken
			$query  = "select * from tbl_bon WHERE BonOntlenerNr='$ontlener'";
			$result = mysqli_query($link, $query);
			$aantalrecord = mysqli_num_rows($result);
			if ($aantalrecord==0 && $ontlener!='nieuw')
			{
				//er bestaat geen bon op de oude ontlener --> gegevens updaten
				$query = "UPDATE tbl_ontlener SET 
					OntlenerNaam = \"$naam\",
					OntlenerVoornaam = \"$voornaam\",
					OntlenerStraat = \"$straat\",
					OntlenerHuisnr = \"$huisnr\",
					OntlenerBusnr = \"$busnr\",
					OntlenerPostcode = \"$postcode\",
					OntlenerTelefoon = \"$telefoon\",
					OntlenerReknr = \"$reknr\",
					OntlenerMailadres = \"$mail\"
					
					WHERE OntlenerNr='".$ontlener."'";
				if (mysqli_query($link, $query))
				{
					//loggen
					$consultnr=$_SESSION['ConsulentNr'];
					$datum=date('Y-m-d');
					$tijd=date('H:i:s', time());
					$querylog = "INSERT into tbl_log 
								(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding) 
								values ('$datum', \"$tijd\", \"$consultnr\", \"Ontlener wijzig\", \"$ontlener\")";
					if (mysqli_query($link, $querylog))
					{
						//echo "insert in LOG=OK.<br>";
						//echo "1";
						$strOutput="OK";
						$strStatus="1";
						echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
					}
					else
					{
						echo "Error schrijven in log.".mysqli_error($link)."<br>";
						echo "$querylog<br>";
					}	
				}
				else
				{
					echo "Error bij toegang database (Error 5007)<br>";
					echo "Error description: ".mysqli_error($link);
					echo "$query<br>";
					exit;
				}
				
			}
			else
			{
				//er bestaat een bon --> nieuwe maken + oude disable
				$query = "UPDATE tbl_ontlener SET 
					OntlenerInGebruik = \"N\"
					WHERE OntlenerNr='".$ontlener."'";
				if (mysqli_query($link, $query))
				{
					//loggen
					$consultnr=$_SESSION['ConsulentNr'];
					$datum=date('Y-m-d');
					$tijd=date('H:i:s', time());
					$querylog = "INSERT into tbl_log 
								(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding) 
								values ('$datum', \"$tijd\", \"$consultnr\", \"Ontlener wijzig + nieuwe maken\", \"$ontlener\")";
					if (mysqli_query($link, $querylog))
					{
						//echo "insert in LOG=OK.<br>";
						//echo "1";
						
						//Nieuwe ontlener aanmaken
						$queryontlener = "INSERT into tbl_ontlener 
								(OntlenerNaam, OntlenerVoornaam, OntlenerStraat, OntlenerHuisnr, OntlenerBusnr, OntlenerPostcode, OntlenerTelefoon, OntlenerReknr, OntlenerMailadres) 
								values (\"$naam\", \"$voornaam\", \"$straat\", \"$huisnr\", \"$busnr\", \"$postcode\", \"$telefoon\", \"$reknr\", \"$mail\")";
						if (mysqli_query($link, $queryontlener))
						{
							$strOutput="OK";
							$strStatus="1";
							echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
						}
						else
						{
							echo "Error maken nieuwe ontlener.".mysqli_error($link)."<br>";
							echo "$queryontlener<br>";
						}
					}
					else
					{
						echo "Error schrijven in log.".mysqli_error($link)."<br>";
						echo "$querylog<br>";
					}	
				}
				else
				{
					echo "Error bij toegang database (Error 5007)<br>";
					echo "Error description: ".mysqli_error($link);
					echo "$query<br>";
					exit;
				}
				
			}
		}
		else
		{
			$query = "UPDATE tbl_ontlener SET 
				OntlenerNaam = \"$naam\",
				OntlenerVoornaam = \"$voornaam\",
				OntlenerStraat = \"$straat\",
				OntlenerHuisnr = \"$huisnr\",
				OntlenerBusnr = \"$busnr\",
				OntlenerPostcode = \"$postcode\",
				OntlenerTelefoon = \"$telefoon\",
				OntlenerReknr = \"$reknr\",
				OntlenerMailadres = \"$mail\"
				
				WHERE OntlenerNr='".$ontlener."'";
			if (mysqli_query($link, $query))
			{
				//loggen
				$consultnr=$_SESSION['ConsulentNr'];
				$datum=date('Y-m-d');
				$tijd=date('H:i:s', time());
				$querylog = "INSERT into tbl_log 
							(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding) 
							values ('$datum', \"$tijd\", \"$consultnr\", \"Ontlener wijzig\", \"$ontlener\")";
				if (mysqli_query($link, $querylog))
				{
					//echo "insert in LOG=OK.<br>";
					//echo "1";
					$strOutput="OK";
					$strStatus="1";
					echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
				}
				else
				{
					echo "Error schrijven in log.".mysqli_error($link)."<br>";
					echo "$querylog<br>";
				}	
			}
			else
			{
				echo "Error bij toegang database (Error 5007)<br>";
				echo "Error description: ".mysqli_error($link);
				echo "$query<br>";
				exit;
			}
		}
	}
?>
