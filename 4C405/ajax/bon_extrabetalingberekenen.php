<?php
	session_name("RKUitleendienst");
	session_start();
	error_reporting(E_ALL); 
	ini_set('display_errors', '1'); 
	//includen van php-bestanden
	include('../includes/db_conn.php');
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	if (isset($_GET['bedrag']) && isset($_GET['openwaarborg']) && isset($_GET['openhuur']) && isset($_GET['openverkoop']) && isset($_GET['openvervoer']))
	{
		$bedrag=$_GET['bedrag'];
		$openwaarborg=$_GET['openwaarborg'];
		$openhuur=$_GET['openhuur'];
		$openverkoop=$_GET['openverkoop'];
		$openvervoer=$_GET['openvervoer'];
		$bedrag=str_replace(",",".",$bedrag);
		$bedrag=str_replace("€","",$bedrag);
		$bedrag=str_replace(" ","",$bedrag);
		//berekenen
		if (is_numeric($bedrag))
		{
			$bedragwaarborg=0;
			$bedraghuur=0;
			$bedragverkoop=0;
			$bedragvervoer=0;
			$restbedrag = $bedrag;
			if ($restbedrag >= $openvervoer)
			{
				$bedragvervoer = $openvervoer;
				$restbedrag = $restbedrag - $bedragvervoer;
				if ($restbedrag >= $openverkoop)
				{
					$bedragverkoop = $openverkoop;
					$restbedrag = $restbedrag - $bedragverkoop;
					if ($restbedrag >= $openwaarborg)
					{
						$bedragwaarborg = $openwaarborg;
						$restbedrag = $restbedrag - $bedragwaarborg;
						//if ($restbedrag >= $openhuur)
						//{
							$bedraghuur = $restbedrag;
						//}
					}
					else
					{
						$bedragwaarborg = $restbedrag;
					}
				}
				else
				{
					$bedragverkoop = $restbedrag;
				}
			}
			else
			{
				$bedragvervoer = $restbedrag;
			}
			$strOutput="Goed <br>";
			$strStatus=1;
			$strWaarborg=$bedragwaarborg;
			$strHuur=$bedraghuur;
			$strVerkoop=$bedragverkoop;
			$strVervoer=$bedragvervoer;
			echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus, 'waarborg'=>$strWaarborg, 'huur'=>$strHuur, 'verkoop'=>$strVerkoop, 'vervoer'=>$strVervoer));
		}
		else
		{
			$strOutput="<h3>Foutief bedrag ingegeven</h3>";
			$strStatus="0";
			$strWaarborg="";
			$strHuur="";
			$strVerkoop="";
			$strVervoer="";
			echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus, 'waarborg'=>$strWaarborg, 'huur'=>$strHuur, 'status'=>$strStatus, 'status'=>$strStatus));
		}
	}
	else
	{
		//echo "ERROR<br>";
		$strOutput="<h3>Er is een fout opgetreden </h3>";
		$strStatus="0";
		$strWaarborg="";
		$strHuur="";
		$strVerkoop="";
		$strVervoer="";
		echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus, 'waarborg'=>$strWaarborg, 'huur'=>$strHuur, 'status'=>$strStatus, 'status'=>$strStatus));
	}
?>
