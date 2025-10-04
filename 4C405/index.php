<?php
	session_name("RKUitleendienst");
	session_start();
	//error_reporting(E_ALL);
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
		function aanmelden()
		{
			document.getElementById('divLoginOpm').innerHTML = '';
			
			var xHTTP = new XMLHttpRequest();
			gebruikersnaam = encodeURIComponent(document.getElementById('txtGebruikersnaam').value);
			wachtwoord = encodeURIComponent(document.getElementById('txtWachtwoord').value);
			if (window.XMLHttpRequest)
			{    
				xmlhttp = new XMLHttpRequest();
			}

			xHTTP.onreadystatechange = function() 
			{
				if (xHTTP.readyState == 4 && xHTTP.status == 200) 
				{
					if((xHTTP.responseText).trim() == '1')
					{
						location.href = 'index.php';
					}
					else 
					{
						document.getElementById("divLoginOpm").innerHTML = xHTTP.responseText;
						//alert('Verkeerde gegevens');window.location='index.php';
					}
				}
			};
			xHTTP.open("GET", "ajax/aanmelden.php?gebruikersnaam=" + gebruikersnaam + "&wachtwoord=" + wachtwoord, true);
			xHTTP.send();
		}
		
		function consulenten()
		{
			document.getElementById('divUitleendienst').innerHTML = '';
			
			var xHTTP = new XMLHttpRequest();
			
			if (window.XMLHttpRequest)
			{    
				xmlhttp = new XMLHttpRequest();
			}

			xHTTP.onreadystatechange = function() 
			{
				if (xHTTP.readyState == 4 && xHTTP.status == 200) 
				{
					document.getElementById("divUitleendienst").innerHTML = xHTTP.responseText;
					
				}
			};
			xHTTP.open("GET", "ajax/consulent.php", true);
			xHTTP.send();
		}
		
		function opzoeken(toets)
		{
			var enterKey = 13;
			if (toets.which == enterKey)
			{
				aanmelden();
			}
		}
		
		function nieuweuitlening()
		{
			location.href = 'uitlening.php';
		}
		
		function wachtwoordwijzigen(consulentnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			let antw = prompt("Geef het nieuwe wachtwoord in.");
			//alert(antw);
			if (antw != "" && antw != null) 
			{	
				var xhttp = new XMLHttpRequest();
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//alert(this.responseText);
						if ((this.responseText).trim() == '1')
						{
							alert("Het wachtwoord werd aangepast.");
							location.href = 'index.php';
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/consulentWachtwoord.php?consulentnr=" + consulentnr +"&consulentwachtwoord=" + antw, true);
				xhttp.send();
			}
		}
		
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>

	<?php	
	hoofding($debug, $link, 'Home', '');
	
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		$consulentnr=$_SESSION['ConsulentNr'];
		$query  = "select * from tbl_afdeling";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$AfdelingNaam=$row['AfdelingNaam'];
		}
		echo "<h1><br>Welkom bij Uitleendienst Rode Kruis afdeling $AfdelingNaam</h1><br>";
		$query  = "select * from tbl_consulent WHERE ConsulentNr=$consulentnr";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$ConsulentNaam=$row['ConsulentNaam'];
			$ConsulentVoornaam=$row['ConsulentVoornaam'];
		}
		echo "Aangemelde gebruiker: $ConsulentVoornaam $ConsulentNaam<br>";
		//echo "<a href=\"bonpdf.php?bonnr=$BonNr\" target=\"_blank\"><img src=\"pictures/lijst.jpg\" style=\"height:25;border:0;\"></a>";
		echo "<br><br><input type=\"button\" onclick=\"nieuweuitlening()\" value=\"Nieuwe uitlening\">";
		
		echo "<br><br><br><br><br><br><input type=\"button\" onclick=\"wachtwoordwijzigen('$consulentnr')\" value=\"Mijn wachtwoord wijzigen\">";
		echo "<div id=\"divUitleendienst\"></div>";
	}
	else
	{
		include "login.php";
	}
	if ($debug==1)
	{
		var_dump($_SESSION);
	}
	eind_tabel();
?>