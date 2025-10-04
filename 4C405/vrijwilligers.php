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

		
		function VrijwilligerZoeken()
		{
			var xhttp = new XMLHttpRequest();
			zoeknaam=encodeURIComponent(document.getElementById('txtZoekenNaam').value);
			document.getElementById("divGift").innerHTML = 'Even geduld, de giften worden opgevraagd ...';
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divGift").innerHTML = xhttp.responseText;
				}
			};
			
			xhttp.open("GET", "ajax/vrijwilligers_tonen.php?zoeknaam=" + zoeknaam , true);
			xhttp.send();
		}
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Vrijwilligers', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
		{
			echo "<input id=\"txtZoekenNaam\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"VrijwilligerZoeken();\" autofocus>";
			echo "<div id=\"divGift\"></div>";
			
			
			echo "<div id=\"divUitleendienst\"></div>";
			echo "<script>VrijwilligerZoeken()</script>";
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
