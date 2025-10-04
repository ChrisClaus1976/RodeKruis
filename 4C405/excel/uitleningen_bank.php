<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('../includes/db_conn.php');
	//include('../includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	
	//errors aan zetten
	error_reporting(E_ALL); 
	ini_set('display_errors', '1'); 


	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="6")
		{
			if (isset($_GET['startdatum']) AND isset($_GET['einddatum']))
			{
				include('../vendor1/autoload.php');
				//use PhpOffice\PhpSpreadsheet\Helper\Sample;
				//use PhpOffice\PhpSpreadsheet\IOFactory;
				//use PhpOffice\PhpSpreadsheet\Spreadsheet;
				$consulentnr=$_SESSION['ConsulentNr'];
				$query  = "select * from tbl_consulent WHERE ConsulentNr=$consulentnr";
				$result = mysqli_query($link, $query);
				while($row = mysqli_fetch_assoc($result))
				{
					$ConsulentNaam=$row['ConsulentNaam'];
					$ConsulentVoornaam=$row['ConsulentVoornaam'];
					$ConsulentGebruikersnaam=$row['ConsulentGebruikersnaam'];
					//echo "$ConsulentGebruikersnaam $ConsulentNaam $ConsulentVoornaam<br>";
				}
				//Excel document maken
				$objPHPExcel = new PHPExcel();
				$objPHPExcel->getProperties()->setCreator("$ConsulentNaam")
											->setLastModifiedBy("$ConsulentNaam");
				//Hoofding
				$objPHPExcel->setActiveSheetIndex(0)
				->setCellValue('A1','Uitleningen per bank')
				->setCellValue('A3','Datum')
				->setCellValue('B3','Huurovereenkomst')
				->setCellValue('C3','Opmerking')
				->setCellValue('D3','Inkomsten')
				->setCellValue('H3','Uitgaven')
				->setCellValue('J3','Saldo')
				->setCellValue('D4','Huur 702220')
				->setCellValue('E4','Waarborg 482000')
				->setCellValue('F4','Gift')
				->setCellValue('G4','Verkoop')
				->setCellValue('H4','Waarborg 482000')
				->setCellValue('I4','Overboeking 580000');
				
				$teller=5;
				
				//datum bepalen
				//$startdatum=$_GET['startdatum'];
				//$einddatum=$_GET['einddatum'];
				$startdatum='2022-01-01';
				$einddatum='2022-31-12';
				$query  = "select * from tbl_betaling WHERE Betaalmethode=2 AND Datum >= '$startdatum' AND Datum <= '$einddatum' ORDER BY Datum, Bonnr";
				$result = mysqli_query($link, $query);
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
					$Overboeking=$rowbetaling['Overboeking'];
					$Opmerking=$rowbetaling['Opmerking'];
					//echo "$Datum - $Bonnr - $BedragIn<br>";
					
					//output starten	
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('A'.$teller, $Datum);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('B'.$teller, $Bonnr);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('C'.$teller, $Opmerking);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('D'.$teller, $HuurIn);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('E'.$teller, $WaarborgIn);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('F'.$teller, $Gift);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('G'.$teller, $VerkoopIn);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('H'.$teller, $WaarborgUit);
					$objPHPExcel->setActiveSheetIndex(0)->setCellValue('I'.$teller, $Overboeking);
					//$objPHPExcel->setActiveSheetIndex(0)->setCellValue('J'.$teller, '**');
					$teller++;
				}
				
				// Kolommen autosizen
				$objPHPExcel->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
				$objPHPExcel->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
				
				// Werkblad benoemen
				$objPHPExcel->getActiveSheet()->setTitle('Kasverslag');
				// Eerste werkblad activeren
				$objPHPExcel->setActiveSheetIndex(0);
				// Uitvoer
				header('Content-Type: application/vnd.ms-excel');
				header('Content-Disposition: attachment;filename="Kasverslag.xls"');
				header('Cache-Control: max-age=0');
				$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
				$objWriter->save('php://output');	
			}
		}
	}
?>

