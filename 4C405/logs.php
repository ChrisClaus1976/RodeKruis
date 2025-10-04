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
		function logs_tonen()
		{
			var xhttp = new XMLHttpRequest();
			document.getElementById("divLogs").innerHTML = 'Even geduld, het overzicht wordt opgevraagd ...';
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divLogs").innerHTML = xhttp.responseText;
				}
			};
			
			xhttp.open("GET", "ajax/logs_tonen.php", true);
			xhttp.send();
		}	
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Logs', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="10")
		{
			if ($_SESSION['ConsulentRecht']>="10")
			{
				
				echo "<div id=\"divLogs\"></div>";
				echo "<script>logs_tonen()</script>";
			}		
			echo "<div id=\"divLogMelding\"></div>";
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