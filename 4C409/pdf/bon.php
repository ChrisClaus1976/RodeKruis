<?php
	session_name('RKUitleendienst');
	//session_start();
	
	//include('../includes/db_conn.php');
	
	$debug=0; 
	//$debug=1;  // op 1 zetten om te debuggen
	$rectoverso=0;
	$rectoverso=1; // op 1 zetten als er dubbelzijdig afgedrukt wordt.
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');

	$datum=date('Y-m-d');
	
	
	
	ob_start();
	
	//$datalln = leerlingdata($nr, $link, $rectoverso, $item);
	echo "$datum<br>$datum<br>$datum<br>";

	$content = ob_get_clean();
	
	// convert in PDF
	require_once('../html2pdf_v4.03/html2pdf.class.php');
	try
	{
		$html2pdf = new HTML2PDF('P', 'A4', 'nl', true, 'UTF-8',  array(15,5,15,15));
		$html2pdf->setDefaultFont('Arial');
		$html2pdf->writeHTML($content);
		if ($debug == 1)
		{
			$html2pdf->Output('Bon.pdf'); //tonen in browser
		}
		else
		{
			$html2pdf->Output('Bon.pdf','D'); // Acrobat openen
		}
		
	}
	catch(HTML2PDF_exception $e) {
		echo $e;
		exit;
	}	
?>