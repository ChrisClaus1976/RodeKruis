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
		function uitdienst(artikelgroepnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			var antw = confirm("Bent u zeker dat u deze artikelgroep uit dienst wil nemen?");
			if (antw == true) 
			{	
				var xhttp = new XMLHttpRequest();
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//alert(this.responseText);
						if ((this.responseText).trim() == '1')
						{
							alert("De artikelgroep werd uit dienst genomen.");
							location.href = 'artikelgroep.php';
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/artikelgroepUitdienst.php?artikelgroepnr=" + artikelgroepnr , true);
				xhttp.send();
			}
		}
		
		function indienst(artikelgroepnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			var antw = confirm("Bent u zeker dat u deze artikelgroep terug in dienst wil nemen?");
			if (antw == true) 
			{	
				var xhttp = new XMLHttpRequest();
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//alert(this.responseText);
						if ((this.responseText).trim() == '1')
						{
							alert("De artikelgroep werd terug in dienst genomen.");
							location.href = 'artikelgroep.php';
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/artikelgroepIndienst.php?artikelgroepnr=" + artikelgroepnr , true);
				xhttp.send();
			}
		}		
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	
	// FUNCTIES
	function toon_groep($nr, $omschrijving, $waarborg, $huur, $verkoop, $vervoer, $verbruiksartikel, $opmerking, $afschrijving, $ingebruik, $hoofd, $consulentrecht)
	{
		echo "<tr class=\"tblmetlijnenlinks\">";
		//echo "<td class=\"tblmetlijnenlinks\">$nr<br></td>";
		if ($hoofd==0)
		{
			echo "<td class=\"tblmetlijnenlinks\" colspan=2>$omschrijving</td>";
		}
		else
		{
			echo "<td class=\"tblmetlijnenlinks\" width=50></td>";
			echo "<td class=\"tblmetlijnenlinks\">$omschrijving</td>";
		}
		if ($waarborg=='')
		{
			echo "<td class=\"tblmetlijnenrechts\"></td>";
		}
		else
		{
			echo "<td class=\"tblmetlijnenrechts\">".number_format($waarborg,2,",","")."</td>";
		}
		if ($huur=='')
		{
			echo "<td class=\"tblmetlijnenrechts\"></td>";
		}
		else
		{
			echo "<td class=\"tblmetlijnenrechts\">".number_format($huur,2,",","")."</td>";
		}
		if ($verkoop=='')
		{
			echo "<td class=\"tblmetlijnenrechts\"></td>";
		}
		else
		{
			echo "<td class=\"tblmetlijnenrechts\">".number_format($verkoop,2,",","")."</td>";
		}
		echo "<td class=\"tblmetlijnenmidden\">$vervoer</td>";
		if ($verbruiksartikel=='J')
		{
			echo "<td class=\"tblmetlijnenmidden\">$verbruiksartikel</td>";
		}
		else
		{
			echo "<td class=\"tblmetlijnenrechts\"></td>";
		}
		echo "<td class=\"tblmetlijnenlinks\">$opmerking</td>";
		if ($consulentrecht>="5")
		{
			if ($afschrijving=='')
			{
				echo "<td class=\"tblmetlijnenrechts\"></td>";
			}
			else
			{
				echo "<td class=\"tblmetlijnenrechts\">$afschrijving maand(en)</td>";
			}
			echo "<td class=\"tblmetlijnenmidden\">$ingebruik</td>";
		}
		
		
		if ($consulentrecht>="5")
		{
			if ($ingebruik=="N")
			{
				echo "<td class=\"tblmetlijnenlinks\"><input type=\"buttonklein\" onclick=\"indienst('$nr')\" value=\"Terug in dienst nemen\"></td>";
			}
			else
			{
				echo "<td class=\"tblmetlijnenlinks\"><input type=\"buttonklein\" onclick=\"uitdienst('$nr')\" value=\"Uit dienst nemen\"></td>";
			}
		}
		echo "</tr>";
		
	}
	
	
	
	
	//CODE
	
	hoofding($debug, $link, 'Artikelgroep', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="1")
		{
			$ConsulentRecht=$_SESSION['ConsulentRecht'];
			if ($ConsulentRecht>="5")
			{
				$query  = "select * from tbl_artikelgroep WHERE  ArtikelGroepHoofd=0 ORDER BY ArtikelGroepOmschrijving, ArtikelGroepNr";
			}
			else
			{
				$query  = "select * from tbl_artikelgroep WHERE ArtikelGroepInGebruik='J' AND ArtikelGroepHoofd=0 ORDER BY ArtikelGroepOmschrijving, ArtikelGroepNr";
			}
			//echo "$query<br>";
			$result = mysqli_query($link, $query);
			
			echo "<br>";
			?>
			<table id="tblartikelgroep" class="tblmetlijnenlinks">
				<!--<th  class="tblmetlijnenlinks" width=50>Nr</th>-->
				<th  class="tblmetlijnenlinks" width=200 colspan=2>Omschrijving</th>
				<th  class="tblmetlijnenrechts" width=75>Waarborg</th>
				<th  class="tblmetlijnenrechts" width=75>Huur</th>
				<th  class="tblmetlijnenrechts" width=75>Verkoop</th>
				<th  class="tblmetlijnenmidden" width=75>Vervoer</th>
				<th  class="tblmetlijnenmidden" width=75>Verbruiksartikel</th>
				<th  class="tblmetlijnenlinks" width=200>Opmerking</th>
			<?php
				if ($ConsulentRecht>="5")
				{
					?>
					<th  class="tblmetlijnenrechts" width=100>Afschrijving</th>
					<th  class="tblmetlijnenmidden" width=75>In gebruik</th>
					<?php
				}
			?>
				
			<?php
			$aantal = mysqli_num_rows($result);
			if ($aantal>0)
			{
				while($row = mysqli_fetch_assoc($result))
				{
					$ArtikelGroepNr=$row['ArtikelGroepNr'];
					$ArtikelGroepOmschrijving=$row['ArtikelGroepOmschrijving'];
					$ArtikelGroepHoofd=$row['ArtikelGroepHoofd'];
					$ArtikelGroepWaarborg=$row['ArtikelGroepWaarborg'];
					$ArtikelGroepHuur=$row['ArtikelGroepHuur'];
					$ArtikelGroepVerkoop=$row['ArtikelGroepVerkoop'];
					$ArtikelGroepVervoer=$row['ArtikelGroepVervoer'];
					$ArtikelGroepAfschrijving=$row['ArtikelGroepAfschrijving'];
					$ArtikelGroepOpmerking=$row['ArtikelGroepOpmerking'];
					$ArtikelGroepInGebruik=$row['ArtikelGroepInGebruik'];
					$ArtikelGroepVerbruiksartikel=$row['ArtikelGroepVerbruiksartikel'];
					toon_groep($ArtikelGroepNr, $ArtikelGroepOmschrijving, $ArtikelGroepWaarborg, $ArtikelGroepHuur, $ArtikelGroepVerkoop, $ArtikelGroepVervoer, $ArtikelGroepVerbruiksartikel, $ArtikelGroepOpmerking, $ArtikelGroepAfschrijving, $ArtikelGroepInGebruik, $ArtikelGroepHoofd, $ConsulentRecht);
					
					//subgroepen
					if ($_SESSION['ConsulentRecht']>="5")
					{
						$querysub  = "select * from tbl_artikelgroep WHERE  ArtikelGroepHoofd='$ArtikelGroepNr' ORDER BY ArtikelGroepOmschrijving, ArtikelGroepNr";
					}
					else
					{
						$querysub  = "select * from tbl_artikelgroep WHERE ArtikelGroepInGebruik='J' AND ArtikelGroepHoofd='$ArtikelGroepNr' ORDER BY ArtikelGroepOmschrijving, ArtikelGroepNr";
					}
					$resultsub = mysqli_query($link, $querysub);
					while($rowsub = mysqli_fetch_assoc($resultsub))
					{
						$SubArtikelGroepNr=$rowsub['ArtikelGroepNr'];
						$SubArtikelGroepOmschrijving=$rowsub['ArtikelGroepOmschrijving'];
						$SubArtikelGroepHoofd=$rowsub['ArtikelGroepHoofd'];
						$SubArtikelGroepWaarborg=$rowsub['ArtikelGroepWaarborg'];
						$SubArtikelGroepHuur=$rowsub['ArtikelGroepHuur'];
						$SubArtikelGroepVerkoop=$rowsub['ArtikelGroepVerkoop'];
						$SubArtikelGroepVervoer=$rowsub['ArtikelGroepVervoer'];
						$SubArtikelGroepAfschrijving=$rowsub['ArtikelGroepAfschrijving'];
						$SubArtikelGroepOpmerking=$rowsub['ArtikelGroepOpmerking'];
						$SubArtikelGroepInGebruik=$rowsub['ArtikelGroepInGebruik'];
						$SubArtikelGroepVerbruiksartikel=$rowsub['ArtikelGroepVerbruiksartikel'];
						toon_groep($SubArtikelGroepNr, $SubArtikelGroepOmschrijving, $SubArtikelGroepWaarborg, $SubArtikelGroepHuur, $SubArtikelGroepVerkoop, $SubArtikelGroepVervoer, $SubArtikelGroepVerbruiksartikel, $SubArtikelGroepOpmerking, $SubArtikelGroepAfschrijving, $SubArtikelGroepInGebruik, $SubArtikelGroepHoofd, $ConsulentRecht);
						/*echo "<tr class=\"tblmetlijnenlinks\">";
						echo "<td class=\"tblmetlijnenlinks\"></td>";
						echo "<td class=\"tblmetlijnenlinks\" >$SubArtikelGroepOmschrijving</td>";
						if ($SubArtikelGroepWaarborg=='')
						{
							echo "<td class=\"tblmetlijnenrechts\"></td>";
						}
						else
						{
							echo "<td class=\"tblmetlijnenrechts\">".number_format($SubArtikelGroepWaarborg,2,",","")."</td>";
						}
						if ($SubArtikelGroepHuur=='')
						{
							echo "<td class=\"tblmetlijnenrechts\"></td>";
						}
						else
						{
							echo "<td class=\"tblmetlijnenrechts\">".number_format($SubArtikelGroepHuur,2,",","")."</td>";
						}
						if ($SubArtikelGroepVerkoop=='')
						{
							echo "<td class=\"tblmetlijnenrechts\"></td>";
						}
						else
						{
							echo "<td class=\"tblmetlijnenrechts\">".number_format($SubArtikelGroepVerkoop,2,",","")."</td>";
						}
						echo "<td class=\"tblmetlijnenmidden\">$SubArtikelGroepVervoer</td>";
						if ($SubArtikelGroepVerbruiksartikel=='J')
						{
							echo "<td class=\"tblmetlijnenmidden\">$SubArtikelGroepVerbruiksartikel</td>";
						}
						else
						{
							echo "<td class=\"tblmetlijnenrechts\"></td>";
						}
						echo "<td class=\"tblmetlijnenlinks\">$SubArtikelGroepOpmerking</td>";
						if ($_SESSION['ConsulentRecht']>="5")
						{
							if ($SubArtikelGroepAfschrijving=='')
							{
								echo "<td class=\"tblmetlijnenrechts\"></td>";
							}
							else
							{
								echo "<td class=\"tblmetlijnenrechts\">$SubArtikelGroepAfschrijving maand(en)</td>";
							}
							echo "<td class=\"tblmetlijnenmidden\">$SubArtikelGroepInGebruik</td>";
						}
						
						
						if ($_SESSION['ConsulentRecht']>="5")
						{
							if ($ArtikelGroepInGebruik=="N")
							{
								echo "<td class=\"tblmetlijnenlinks\"><input type=\"buttonklein\" onclick=\"indienst('$SubArtikelGroepNr')\" value=\"Terug in dienst nemen\"></td>";
							}
							else
							{
								echo "<td class=\"tblmetlijnenlinks\"><input type=\"buttonklein\" onclick=\"uitdienst('$SubArtikelGroepNr')\" value=\"Uit dienst nemen\"></td>";
							}
						}
						echo "</tr>";*/
					}
					
				}
			}
			echo "</table>";
			echo "<div id=\"divUitleendienst\"></div>";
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
