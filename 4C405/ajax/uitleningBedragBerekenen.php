<?php
	session_name("RKUitleendienst");
	session_start();
	

	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	
	if (isset($_GET['totaal']) && isset($_GET['cash']) )
	{
		$totaal=$_GET['totaal'];
		$cash=$_GET['cash'];
		$cash=str_replace(",",".",$cash);
		$cash=str_replace(" ","",$cash);
		$cash=str_replace("€","",$cash);
		if ($debug==1)
		{
			echo "Totaal: $totaal<br>Cash: $cash<br>";
		}
		if (is_numeric($cash))
		{
			if ($cash > $totaal)
			{
				$verschil=$cash-$totaal;
				echo number_format($verschil,2,",","")." € terug betalen<br>";
				
			}
		}
		else
		{
			echo "Gelieve een correct bedrag in te vullen.<br>";
		}
	}
?>