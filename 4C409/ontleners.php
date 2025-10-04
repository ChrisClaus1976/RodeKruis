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
		function OntlenerDelete(ontlener)
		{
			var xhttp = new XMLHttpRequest();
			var txt;
			var antw = confirm("Wilt u deze ontlener verwijderen? Dit kan niet ongedaan gemaakt worden.");
			if (antw == true) 
			{
				//document.getElementById("divUitleningOntlener").innerHTML = 'Even geduld, de gegevens worden opgevraagd ...';
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//document.getElementById("divUitleningOntlener").innerHTML = xhttp.responseText;
						location.href = 'ontleners.php';
					}
				};
				
				xhttp.open("GET", "ajax/ontlener_delete.php?ontlener=" +ontlener, true);
				xhttp.send();
			}
			else
			{
				document.getElementById("divUitleendienst").innerHTML = '';
			}
		}		
		
		function OntlenerWijzig(ontlener)
		{
			location.href = 'ontlener.php?ontlener=' + ontlener;
		}
		
		function OntlenerZoeken()
		{
			var xhttp = new XMLHttpRequest();
			zoeknaam=encodeURIComponent(document.getElementById('txtZoekenNaam').value);
			document.getElementById("divOntlener").innerHTML = 'Even geduld, de aanmeldingen worden opgevraagd ...';
			xhttp.onreadystatechange = function() 
			{
				if (this.readyState == 4 && this.status == 200) 
				{
					document.getElementById("divOntlener").innerHTML = xhttp.responseText;
				}
			};
			
			xhttp.open("GET", "ajax/ontleners_tonen.php?zoeknaam=" + zoeknaam , true);
			xhttp.send();
		}
		
		function NieuweOntlener()
		{
			location.href = 'ontlener.php?ontlener=nieuw';
		}
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Ontleners', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="5")
		{
			echo "<input id=\"txtZoekenNaam\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"OntlenerZoeken();\" autofocus>";
			echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"NieuweOntlener()\" value=\"Nieuwe onlener\">";
			echo "<div id=\"divOntlener\"></div>";
			
			
			echo "<div id=\"divUitleendienst\"></div>";
			echo "<script>OntlenerZoeken()</script>";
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
