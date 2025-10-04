<?php
	session_name('RKUitleendienst');
	session_start();
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//error_reporting(E_ALL);
	if(	isset($_GET['bonnr']) && $_GET['bonnr'] != '' && isset($_GET['bedrag']) && isset($_GET['waarborg']))
	{
		include('../includes/db_conn.php');
		$bonnr = $_GET['bonnr'];
		$bedrag = $_GET['bedrag'];
		$waarborg = $_GET['waarborg'];
		$huur = $_GET['huur'];
		$verkoop = $_GET['verkoop'];
		$vervoer = $_GET['vervoer'];
		$datumbetaling = $_GET['datum'];
		//echo "Datum: $datumbetaling<br>";
		$opmerking = $_GET['opmerking'];
		$betaalmethode = $_GET['betaalmethode'];
		$consultnr=$_SESSION['ConsulentNr'];
		$datum=date('Y-m-d');
		//tekens verwijderen
		$bedrag=str_replace(",",".",$bedrag);
		$bedrag=str_replace("€","",$bedrag);
		$waarborg=str_replace(",",".",$waarborg);
		$waarborg=str_replace("€","",$waarborg);
		$huur=str_replace(",",".",$huur);
		$huur=str_replace("€","",$huur);
		$verkoop=str_replace(",",".",$verkoop);
		$verkoop=str_replace("€","",$verkoop);
		$vervoer=str_replace(",",".",$vervoer);
		$vervoer=str_replace("€","",$vervoer);
		
		if (is_numeric($bedrag) && is_numeric($waarborg) && is_numeric($huur) && is_numeric($verkoop) && is_numeric($vervoer))
		{
			if ($bedrag>0)
			{
				$som=$waarborg+$huur+$verkoop+$vervoer;
				if ($som != $bedrag)
				{
					$melding = "<h3>De bedragen zijn niet correct.</h3>";
					$strOutput=$melding;
					$strStatus="0";
					echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
					exit();
				}
				else
				{
					$strStatus="1";
					if ($debug==1)
					{
						$strStatus="2";
					}
					$melding='';
					//bonlijnen aanpassen
					$waarborgover=$waarborg;
					$huurover=$huur;
					$verkoopover=$verkoop;
					$laatstenr='';
					$datumaanpassen='N';
					$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' ORDER BY LijnNr";
					$resultbonlijn = mysqli_query($link, $querybonlijn);
					while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
					{
						$LijnNr=$rowbonlijn['LijnNr'];
						$WaarborgBon=$rowbonlijn['WaarborgBon'];
						$HuurBon=$rowbonlijn['HuurBon'];
						$VerkoopBon=$rowbonlijn['VerkoopBon'];
						$DatumBetaling=$rowbonlijn['DatumBetaling'];
						$waarborgbetaald=$rowbonlijn['WaarborgBetaald'];
						$huurbetaald=$rowbonlijn['HuurBetaald'];
						$verkoopbetaald=$rowbonlijn['VerkoopBetaald'];
						$laatstenr=$LijnNr;
						//waarborg
						if ($waarborgover > 0 && $WaarborgBon > 0)
						{
							$datumaanpassen="J";
							$waarborgnogtebetalen = $WaarborgBon - $waarborgbetaald;
							if ($waarborgover >= $waarborgnogtebetalen)
							{
								$waarborgbedrag= $waarborgbetaald + $waarborgnogtebetalen;
								$waarborgover = $waarborgover - $waarborgnogtebetalen;
							}
							else
							{
								$waarborgbedrag= $waarborgbetaald + $waarborgover;
								$waarborgover = 0;
							}
							$querybonlijnupdate = "UPDATE tbl_bonlijn SET 
								WaarborgBetaald=$waarborgbedrag
								WHERE BonNr='".$bonnr."' AND LijnNr=$LijnNr";
							if ($debug==1)
							{
								$melding = $melding."Querybonlijnupdate: $querybonlijnupdate<br>";
							}
							if (mysqli_query($link, $querybonlijnupdate))
							{
								if ($debug==1)
								{
									$melding = $melding."Bonlijn aangepast met waarborg $waarborgbedrag<br>";
								}
							}
							else
							{
								$melding = $melding."Error bij toegang database (Error 5007)<br>";
								$strStatus="0";
								if ($debug==1)
								{
									$melding = $melding."Error description: ".mysqli_error($link);
								}
							}
							
						}
						//huur
						if ($huurover > 0 && $HuurBon > 0)
						{
							$datumaanpassen="J";
							$huurnogtebetalen = $HuurBon - $huurbetaald;  
							if ($huurover >= $huurnogtebetalen)
							{
								$huurbedrag= $huurbetaald + $huurnogtebetalen;
								$huurover = $huurover - $huurnogtebetalen;
							}
							else
							{
								$huurbedrag= $huurbetaald + $huurover;
								$huurover = 0;
							}
							$querybonlijnupdate = "UPDATE tbl_bonlijn SET 
								HuurBetaald=$huurbedrag
								WHERE BonNr='".$bonnr."' AND LijnNr=$LijnNr";
							if ($debug==1)
							{
								$melding = $melding."Querybonlijnupdate: $querybonlijnupdate<br>";
							}
							if (mysqli_query($link, $querybonlijnupdate))
							{
								if ($debug==1)
								{
									$melding = $melding."Bonlijn aangepast met huur $huurbedrag<br>";
								}
							}
							else
							{
								$melding = $melding."Error bij toegang database (Error 5007)<br>";
								$strStatus="0";
								if ($debug==1)
								{
									$melding = $melding."Error description: ".mysqli_error($link);
								}
							}
							
						}
						//verkoop
						if ($verkoopover > 0 && $VerkoopBon > 0)
						{
							$datumaanpassen="J";
							$verkoopnogtebetalen = $VerkoopBon - $verkoopbetaald;  
							if ($verkoopover >= $verkoopnogtebetalen)
							{
								$verkoopbedrag= $verkoopbetaald + $verkoopnogtebetalen;
								$verkoopover = $verkoopover - $verkoopnogtebetalen;
							}
							else
							{
								$verkoopbedrag= $verkoopbetaald + $verkoopover;
								$verkoopover = 0;
							}							
							$querybonlijnupdate = "UPDATE tbl_bonlijn SET 
								VerkoopBetaald=$verkoopbedrag
								WHERE BonNr='".$bonnr."' AND LijnNr=$LijnNr";
							if ($debug==1)
							{
								$melding = $melding."Querybonlijnupdate: $querybonlijnupdate<br>";
							}
							if (mysqli_query($link, $querybonlijnupdate))
							{
								if ($debug==1)
								{
									$melding = $melding."Bonlijn aangepast met verkoop $verkoopbedrag<br>";
								}
							}
							else
							{
								$melding = $melding .  "Error bij toegang database (Error 5007)<br>";
								$strStatus="0";
								if ($debug==1)
								{
									$melding = $melding."Error description: ".mysqli_error($link);
								}
							}
							
						}
						if ($datumaanpassen=="J")
						{
							if ($DatumBetaling=="")
							{
								$datbetaling=$datumbetaling;
							}
							else
							{
								$datbetaling=$DatumBetaling." - ".$datumbetaling;
							}
							$querybonlijnupdate = "UPDATE tbl_bonlijn SET 
								DatumBetaling='$datbetaling'
								WHERE BonNr='".$bonnr."' AND LijnNr=$LijnNr";
							if ($debug==1)
							{
								$melding = $melding."Querybonlijnupdate: $querybonlijnupdate<br>";
							}
							if (mysqli_query($link, $querybonlijnupdate))
							{
								if ($debug==1)
								{
									$melding = $melding."Bonlijn aangepast met datum $datbetaling<br>";
								}
							}
							else
							{
								$melding = $melding .  "Error bij toegang database (Error 5007)<br>";
								$strStatus="0";
								if ($debug==1)
								{
									$melding = $melding."Error description: ".mysqli_error($link);
								}
							}
						}
					}
					
					//zijn er nog bedragen over?
					if ($waarborgover > 0 || $huurover > 0 || $verkoopover > 0)
					{
						$querybonlijn  = "select * from tbl_bonlijn WHERE BonNr='".$bonnr."' ORDER BY LijnNr";
						$resultbonlijn = mysqli_query($link, $querybonlijn);
						while($rowbonlijn = mysqli_fetch_assoc($resultbonlijn))
						{	
							$waarborgbetaald=$rowbonlijn['WaarborgBetaald'];
							$huurbetaald=$rowbonlijn['HuurBetaald'];
							$verkoopbetaald=$rowbonlijn['VerkoopBetaald'];
						}
						if ($waarborgover>0)
						{
							$waarborgbedrag= $waarborgbetaald + $waarborgover;
							$querybonlijnupdate = "UPDATE tbl_bonlijn SET 
								WaarborgBetaald=$waarborgbedrag
								WHERE BonNr='".$bonnr."' AND LijnNr=$LijnNr";
							if ($debug==1)
							{
								$melding = $melding."Querybonlijnupdate: $querybonlijnupdate<br>";
							}
							if (mysqli_query($link, $querybonlijnupdate))
							{
								if ($debug==1)
								{
									$melding = $melding."Bonlijn aangepast met waarborg $waarborgbedrag<br>";
								}
							}
							else
							{
								$melding = $melding."Error bij toegang database (Error 5007)<br>";
								$strStatus="0";
								if ($debug==1)
								{
									$melding = $melding."Error description: ".mysqli_error($link);
								}
								//exit;
							}
						}	
						if ($huurover>0)
						{
							$huurbedrag=$huurbetaald + $huurover;
							$querybonlijnupdate = "UPDATE tbl_bonlijn SET 
								HuurBetaald=$huurbedrag
								WHERE BonNr='".$bonnr."' AND LijnNr=$LijnNr";
							if ($debug==1)
							{
								$melding = $melding."Querybonlijnupdate: $querybonlijnupdate<br>";
							}
							if (mysqli_query($link, $querybonlijnupdate))
							{
								if ($debug==1)
								{
									$melding = $melding."Bonlijn aangepast met huur $HuurBon<br>";
								}
							}
							else
							{
								$melding = $melding."Error bij toegang database (Error 5007)<br>";
								$strStatus="0";
								if ($debug==1)
								{
									$melding = $melding."Error description: ".mysqli_error($link);
								}
								//exit;
							}
						}
						if ($verkoopover>0)
						{
							$verkoopbedrag= $verkoopbetaald + $verkoopover;
							$querybonlijnupdate = "UPDATE tbl_bonlijn SET 
								VerkoopBetaald=$verkoopbedrag
								WHERE BonNr='".$bonnr."' AND LijnNr=$LijnNr";
							if ($debug==1)
							{
								$melding = $melding."Querybonlijnupdate: $querybonlijnupdate<br>";
							}
							if (mysqli_query($link, $querybonlijnupdate))
							{
								if ($debug==1)
								{
									$melding = $melding."Bonlijn aangepast met verkoop $verkoopbedrag<br>";
								}
							}
							else
							{
								$melding = $melding .  "Error bij toegang database (Error 5007)<br>";
								$strStatus="0";
								if ($debug==1)
								{
									$melding = $melding."Error description: ".mysqli_error($link);
								}
								//exit;
							}
						}	
					}
					
					
					//betaling registreren
					$querybetaling = "INSERT into tbl_betaling
					(BonNr, Datum, Betaalmethode, BedragIn, WaarborgIn, HuurIn, VerkoopIn, VervoerIn, Consulent, Opmerking)
					values 
					('$bonnr', '$datumbetaling', '$betaalmethode', '$bedrag', '$waarborg', '$huur', '$verkoop', '$vervoer', '$consultnr', \"$opmerking\")";

					if (mysqli_query($link, $querybetaling))
					{
						//loggen
						
						$tijd=date('H:i:s', time());
						$querylog = "INSERT into tbl_log 
									(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding, LogWaarde) 
									values ('$datum', \"$tijd\", \"$consultnr\", \"Betaling\", \"$bonnr\", \"$bedrag - $waarborg - $huur - $verkoop - $vervoer\")";
						if (mysqli_query($link, $querylog))
						{
							//echo "insert in LOG=OK.<br>";
							//echo "1";
							$strOutput=$melding;
							
							echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
						}
						else
						{
							$melding = "Error schrijven in log.".mysqli_error($link)."<br>";
							$melding = $melding . "$querylog<br>";
							$strOutput=$melding;
							$strStatus="0";
							echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
						}	
					}
					else
					{
						$melding = "Error bij toegang database (Error 5007)<br>";
						$melding = $melding . "Error description: ".mysqli_error($link);
						$melding = $melding . "$querybetaling<br>";
						$strOutput=$melding;
						$strStatus="0";
						echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
						exit;
					}
				}
			}
			else
			{
				$melding = "<h3>Het ingegeven bedrag is ongeldig.</h3>";
				$strOutput=$melding;
				$strStatus="0";
				echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
			}
		}
		else
		{
			$melding = "<h3>Het ingegeven bedrag is ongeldig.</h3>";
			$strOutput=$melding;
			$strStatus="0";
			echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
		}
	}
?>