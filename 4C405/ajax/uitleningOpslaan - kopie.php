<?php
	session_name("RKUitleendienst");
	session_start();
	
	include('../includes/db_conn.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	//echo "start<br>";
	
	if (isset($_GET['betaalmethode']) && isset($_GET['cash']) && isset($_GET['overschrijving']))
	{
		$betaalmethode=$_GET['betaalmethode'];
		$cash=$_GET['cash'];
		$overschrijving=$_GET['overschrijving'];
		$totaal=$_SESSION['Uitlening']['totaal'];
		
		//komma vervangen door punt
		$cash=str_replace(",",".",$cash);
		$overschrijving=str_replace(",",".",$overschrijving);
		$cash=str_replace("€","",$cash);
		$overschrijving=str_replace("€","",$overschrijving);
		if ($debug==1)
		{
			echo "Cash: $cash<br>";
			echo "Overschrijving: $overschrijving<br>";
		}
		//numeric
		if (is_numeric($cash))
		{
			if ($debug==1)
			{
				echo "isnumeric cash<br>";
			}
			if (is_numeric($overschrijving))
			{
				if ($debug==1)
				{
					echo "isnumeric overschrijving<br>";
				}
				//bedrag is goed?
				$totaal_ontvangen=$cash + $overschrijving;
				if ($totaal_ontvangen >= $totaal)
				{
					//bedrag is goed
					$ontlener=$_SESSION['Uitlening']['ontlener'];
					$consulent=$_SESSION['ConsulentNr'];
					$afhaler=$_SESSION['Uitlening']['afhaler'];
					$afhaleradres=$_SESSION['Uitlening']['afhaleradres'];
					if (isset($_SESSION['Uitlening']['afhalergemeente']))
					{
						$afhalergemeente=$_SESSION['Uitlening']['afhalergemeente'];
					}
					else
					{
						$afhalergemeente='';
					}
					$afhalertelefoon=$_SESSION['Uitlening']['afhalertelefoon'];
					$kortingwaarborg=$_SESSION['Uitlening']['kortingwaarborg'];
					$kortinghuur=$_SESSION['Uitlening']['kortinghuur'];
					$kortingvervoer=$_SESSION['Uitlening']['kortingvervoer'];
					$kortingreden=$_SESSION['Uitlening']['kortingreden'];
					$kortingnr=$_SESSION['Uitlening']['kortingnr'];
					$tot_vervoer=$_SESSION['Uitlening']['vervoer'];
					$vervoeraanrekenen=$_SESSION['Uitlening']['vervoeraanrekenen'];
					//vervoer aanrekenen?
					if ($vervoeraanrekenen=='J')
					{
						//parameters
						$query  = "select * from tbl_parameter";
						$result = mysqli_query($link, $query);
						while($row = mysqli_fetch_assoc($result))
						{
							/*$PeriodeHuur=$row['PeriodeHuur'];
							$GiftKortingWaarborg=$row['GiftKortingWaarborg'];
							$GiftKortingHuur=$row['GiftKortingHuur'];
							$GiftKortingVervoer=$row['GiftKortingVervoer'];
							$VrijwilligerKortingWaarborg=$row['VrijwilligerKortingWaarborg'];
							$VrijwilligerKortingHuur=$row['VrijwilligerKortingHuur'];
							$VrijwilligerKortingVervoer=$row['VrijwilligerKortingVervoer'];*/
							$PrijsVervoer=$row['PrijsVervoer'];
							$PrijsKmVervoer=$row['PrijsKmVervoer'];
						}
						//aantal km bepalen
						$queryontlener  = "select * from tbl_ontlener WHERE OntlenerNr=$ontlener";
						$resultontlener = mysqli_query($link, $queryontlener);
						while($rowontlener = mysqli_fetch_assoc($resultontlener))
						{
							$OntlenerPostcode=$rowontlener['OntlenerPostcode'];
							$querygemeente  = "select * from tbl_gemeente WHERE Postcode ='$OntlenerPostcode' AND InGebruik='Ja'";
							$OntlenerGemeente="";
							$resultgemeente = mysqli_query($link, $querygemeente);
							while($rowgemeente= mysqli_fetch_assoc($resultgemeente))
							{
								$KmAantal=$rowgemeente['Km'];
							}
						}
					}
					else
					{
						$PrijsVervoer=0;
						$PrijsKmVervoer=0;
						$KmAantal=0;
					}
					
					//grootste nummer van bon bepalen
					$maxbonnr=0;
					$query  = "select max(Bonnr) as maxbonnr from tbl_bon ORDER BY BonNr";
					$result = mysqli_query($link, $query);
					while($row = mysqli_fetch_assoc($result))
					{
						$maxbonnr=$row['maxbonnr'];
					}
					$maxbonnr++;
					$_SESSION['Uitlening']['Bonnr']=$maxbonnr;
					if ($debug ==1)
					{
						echo "Bonnr: $maxbonnr<br>";
					}
					$query = "INSERT into tbl_bon 
						(Bonnr, BonDatumUitlening, BonOntlenernr, BonUitConsulentnr, BonAfgehaaldDoor, BonAfgehaaldDoorAdres, BonAfgehaaldDoorPostcode, BonAfgehaaldDoorTelefoon, 
						BonBetaalmethode, BonVervoerkost, BonKorting, BonKortingWaarborg, BonKortingHuur, BonKortingVervoer, BonKortingReden, 
						BonVervoerAanrekenen, PrijsVervoer, PrijsKmVervoer, KmAantal)
						values 
						('$maxbonnr', '$datum', \"$ontlener\", \"$consulent\", \"$afhaler\", \"$afhaleradres\", \"$afhalergemeente\", \"$afhalertelefoon\", 
						\"$betaalmethode\", '$tot_vervoer', \"$kortingnr\", '$kortingwaarborg', '$kortinghuur', '$kortingvervoer', \"$kortingreden\", 
						'$vervoeraanrekenen', '$PrijsVervoer', '$PrijsKmVervoer', '$KmAantal')";
					if ($debug ==1)
					{
						echo "$query<br>";
					}
					if (mysqli_query($link, $query))
					{
						if ($debug == 1)
						{
							echo "Bon toegevoegd<br>";
						}
						//artikels opslaan
						$lijnnr=0;
						$waarborgtotaal=0;
						$huurtotaal=0;
						$verkooptotaal=0;
						$waarborgbontotaal=0;
						$huurbontotaal=0;
						$verkoopbontotaal=0;
						$artikels=$_SESSION['Uitlening']['artikels'];
						foreach ($artikels as $artikel)
						{
							$lijnnr++;
							$query  = "select * from tbl_artikel WHERE ArtikelNr='$artikel'";
							$result = mysqli_query($link, $query);
							while($row = mysqli_fetch_assoc($result))
							{
								$ArtikelNr=$row['ArtikelNr'];
								$ArtikelGroepNr=$row['ArtikelGroepNr'];
								$ArtikelVolgnr=$row['ArtikelVolgnr'];
								$querygroep  = "select * from tbl_artikelgroep WHERE ArtikelGroepNr='$ArtikelGroepNr'";
								$resultgroep = mysqli_query($link, $querygroep);
								while($rowgroep = mysqli_fetch_assoc($resultgroep))
								{
									$ArtikelGroepNr=$rowgroep['ArtikelGroepNr'];
									$ArtikelGroepOmschrijving=$rowgroep['ArtikelGroepOmschrijving'];
									$ArtikelGroepWaarborg=$rowgroep['ArtikelGroepWaarborg'];
									$ArtikelGroepHuur=$rowgroep['ArtikelGroepHuur'];
									$ArtikelGroepVerkoop=$rowgroep['ArtikelGroepVerkoop'];
								}
							}	
							if ($ArtikelGroepVerkoop=='')
							{
								$ArtikelGroepVerkoop=0;
							}
							if ($ArtikelGroepWaarborg=='')
							{
								$ArtikelGroepWaarborg=0;
							}
							if ($ArtikelGroepHuur=='')
							{
								$ArtikelGroepHuur=0;
							}
							$waarborgtotaal = $waarborgtotaal + $ArtikelGroepWaarborg;
							$huurtotaal = $huurtotaal + $ArtikelGroepHuur;
							$verkooptotaal = $verkooptotaal + $ArtikelGroepVerkoop;
							$waarborgkorting=$ArtikelGroepWaarborg * $kortingwaarborg / 100;
							$huurkorting=$ArtikelGroepHuur * $kortinghuur / 100;
							
							$waarborgbon = $ArtikelGroepWaarborg - $waarborgkorting;
							$huurbon = $ArtikelGroepHuur - $huurkorting;
							$verkoopbon = $ArtikelGroepVerkoop;
							$waarborgbontotaal = $waarborgbontotaal + $waarborgbon;
							$huurbontotaal = $huurbontotaal + $huurbon;
							$verkoopbontotaal = $verkoopbontotaal + verkoopbon;
							$querylijn = "INSERT into tbl_bonlijn
							(BonNr, LijnNr, ArtikelNr, WaarborgPrijs, HuurPrijs, VerkoopPrijs, DatumUitlening, WaarborgBon, HuurBon, VerkoopBon)
							values 
							('$maxbonnr', '$lijnnr', '$ArtikelNr', '$ArtikelGroepWaarborg', '$ArtikelGroepHuur', '$ArtikelGroepVerkoop', '$datum', '$waarborgbon', '$huurbon', '$verkoopbon')";
							
							if ($debug ==1)
							{
								echo "$querylijn<br>";
							}
							if (mysqli_query($link, $querylijn))
							{
								if ($debug == 1)
								{
									echo "Bonlijn toegevoegd<br>";
								}
								//aantal voorraad verminderen
								//vooraad opzoeken
								$queryartikel  = "select * from tbl_artikel WHERE ArtikelNr=$ArtikelNr";
								$resultartikel = mysqli_query($link, $queryartikel);
								while($rowartikel = mysqli_fetch_assoc($resultartikel))
								{
									$ArtikelStock=$rowartikel['ArtikelStock'];
								}
								$ArtikelStock=$ArtikelStock - 1;
								$queryartikel = "UPDATE tbl_artikel SET 
									ArtikelStock = $ArtikelStock
									
									WHERE ArtikelNr='".$ArtikelNr."'";
								if ($debug ==1)
								{
									echo "$queryartikel<br>";
								}
								if (mysqli_query($link, $queryartikel))
								{
									if ($debug == 1)
									{
										echo "Artikel voorraad aangepast<br>";
									}
								}
							}
							else
							{
								//echo "Er is een fout opgetreden bij het aanmaken van deze bon (Error 111)<br>";
								$strOutput="Er is een fout opgetreden bij het aanmaken van deze bon (Error 111)".mysqli_error($link)."<br>".$querylijn."<br>";
								$strStatus="0";
								echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
								exit();
							}
						}
						//totaal bedragen opslaan
						$querybon = "UPDATE tbl_bon SET 
									BonWaarborg = '$waarborgbontotaal',
									BonHuur = '$huurbontotaal', 
									BonVerkoop = '$verkoopbontotaal'
									
									WHERE Bonnr='".$maxbonnr."'";
									
						if ($debug ==1)
						{
							echo "$querybon<br>";
						}
						if (mysqli_query($link, $querybon))
						{
							echo "opgeslaan";
						}
						
						//betaling
						//korting bepalen
						$kortingwaarborgbedrag= $waarborgtotaal * $kortingwaarborg / 100;
						$waarborgtotaal = $waarborgtotaal - $kortingwaarborgbedrag; 
						$kortinghuurbedrag= $huurtotaal * $kortinghuur / 100;
						$huurtotaal = $huurtotaal - $kortinghuurbedrag; 
						$querybetaling = "INSERT into tbl_betaling
						(BonNr, Datum, Betaalmethode, BonTotaal, WaarborgIn, HuurIn, VerkoopIn, VervoerIn, Consulent)
						values 
						('$maxbonnr', '$datum', '$betaalmethode', '$totaal', '$waarborgtotaal', '$huurtotaal', '$verkooptotaal', '$tot_vervoer', '$consulent')";
						
						if ($debug ==1)
						{
							echo "$querybetaling<br>";
						}
						if (mysqli_query($link, $querybetaling))
						{
							if ($debug==1)
							{
								echo "Bedrag is goed<br>";
							}
							//betaling via cash --> betaling aanpassen
							if ($cash>0)
							{
								
								$querybetaling = "UPDATE tbl_betaling SET 
									BedragIn = '$totaal',
									DatumVoldaan = '$datum', 
									BedragVoldaan = '$totaal',
									ConsulentVoldaan = '$consulent'
									
									WHERE Bonnr='".$maxbonnr."' AND Datum='".$datum."'";
								if (mysqli_query($link, $querybetaling))
								{
									if ($debug==1)
									{
										echo "Betaling werd geregistreerd. $totaal € voor bon $maxbonnr.<br>";
									}
									//output terug = alles OK
									$_SESSION['Uitlening']=array();
									$strOutput="$maxbonnr";
									$strStatus="1";
									echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
								}
								else
								{
									$strOutput="Error schrijven.".mysqli_error($link)."<br>".$querybetaling."<br>";
									$strStatus="0";
									echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
								}
							}
							else
							{
								//output terug = alles OK
								$_SESSION['Uitlening']=array();
								$strOutput="$maxbonnr";
								$strStatus="1";
								echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
							}	
						}
						else
						{
							//echo "Er is een fout opgetreden bij het aanmaken van deze bon (Error 121)<br>";
							$strOutput="Er is een fout opgetreden bij het aanmaken van deze bon (Error 121)".mysqli_error($link)."<br>".$querybetaling."<br>";
							$strStatus="0";
							echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
							exit();
						}
					}
					else
					{
						//echo "Er is een fout opgetreden bij het aanmaken van deze bon (Error 101)<br>";
						$strOutput="Er is een fout opgetreden bij het aanmaken van deze bon (Error 101)".mysqli_error($link)."<br>".$query."<br>";
						$strStatus="0";
						echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
						exit();
					}
				}
				else
				{
					//echo "<h2>Het ingegeven bedrag is te weinig</h2>";
					$strOutput="<h2>Het ingegeven bedrag is te weinig</h2>";
					$strStatus="0";
					echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
				}
			}
			else
			{
				//echo "<h2>Het ingegeven bedrag is ongeldig</h2>";
				$strOutput="<h2>Het ingegeven bedrag is ongeldig</h2>";
				$strStatus="0";
				echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));	
			}
		}
		else
		{
			//echo "<h2>Het ingegeven bedrag is ongeldig</h2>";
			$strOutput="<h2>Het ingegeven bedrag is ongeldig</h2>";
			$strStatus="0";
			echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));	
		}
	}
	
?>

