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
		function bonnen_tonen(soort)
		{
			var xhttp = new XMLHttpRequest();
			document.getElementById("divBonnen").innerHTML = 'Even geduld, het overzicht wordt opgevraagd ...';
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divBonnen").innerHTML = xhttp.responseText;
				}
			};
			
			xhttp.open("GET", "ajax/bonnen_tonen.php?soort=" + soort , true);
			xhttp.send();
		}	
		
		function inleveren(bonnr)
		{
			location.href = 'inleveringbon.php?bonnr=' + bonnr;
		}	
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Bonnen', '');
	
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="1")
		{
			start_tabel();
			$_SESSION['Uitlening']=array();
			$_SESSION['Inlevering']=array();
			echo "<div id=\"divBonnen\"></div>";
			echo "<script>bonnen_tonen('open')</script>";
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
