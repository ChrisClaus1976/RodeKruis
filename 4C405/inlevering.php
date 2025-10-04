<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('includes/db_conn.php');
	include('includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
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
	hoofding($debug, $link, 'Inlevering', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		
		echo "<div id=\"divUitleendienst\"></div>";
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