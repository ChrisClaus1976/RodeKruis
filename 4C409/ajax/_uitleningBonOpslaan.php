<?php
	session_name("RKUitleendienst");
	session_start();
	
	include('../includes/db_conn.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	
	if (isset($_GET['totaal']) && isset($_GET['cash']) && isset($_GET['overschrijving']))
	{
		$cash=$_GET['cash'];
		$overschrijving=$_GET['overschrijving'];

		$totaal=$_SESSION['Uitlening']['totaal'];
		$bonnr=$_SESSION['Uitlening']['Bonnr'];
		$consulent=$_SESSION['ConsulentNr'];
		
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
				echo "numeric cash<br>";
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
							
							WHERE Bonnr='".$bonnr."' AND Datum='".$datum."'";
						if (mysqli_query($link, $querybetaling))
						{
							if ($debug==1)
							{
								echo "Betaling werd geregistreerd. $totaal € voor bon $bonnr.<br>";
							}
							echo 1;
						}
						else
						{
							echo "Error schrijven.".mysqli_error($link)."<br>";
							echo $querybetaling."<br>";
						}
					}
					else
					{
						echo 1;	
					}
				}
				else
				{
					echo "<h2>Het ingegeven bedrag is te weinig</h2>";
				}
			}
			else
			{
				echo "<h2>Het ingegeven bedrag is ongeldig</h2>";
			}
		}
		else
		{
			echo "<h2>Het ingegeven bedrag is ongeldig</h2>";
		}
		
			
		
		
		
	}
	else
	{
		echo "Er is een fout opgetreden bij het aanmaken van deze bon (Error 101)<br>";
		exit;
	}
?>

