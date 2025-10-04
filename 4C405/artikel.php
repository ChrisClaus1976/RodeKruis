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
		function uitdienst(artikelnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			var antw = confirm("Bent u zeker dat u dit artikel uit dienst wil nemen?");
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
							alert("Het artikel werd uit dienst genomen.");
							location.href = 'artikel.php';
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/artikelUitdienst.php?artikelnr=" + artikelnr , true);
				xhttp.send();
			}
		}
		
		function indienst(artikelnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			var antw = confirm("Bent u zeker dat u dit artikel terug in dienst wil nemen?");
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
							alert("Het artikel werd terug in dienst genomen.");
							location.href = 'artikel.php';
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/artikelIndienst.php?artikelnr=" + artikelnr , true);
				xhttp.send();
			}
		}
		
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Artikels', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="1")
		{
			//artikelgroep ophalen
			$arr_artikel=array();
			$arr_artikel_huur=array();
			$arr_artikel_waarborg=array();
			$arr_artikel_verkoop=array();

			$query  = "select * from tbl_artikelgroep  ORDER BY ArtikelGroepOmschrijving, ArtikelGroepNr";

			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$ArtikelGroepNr=$row['ArtikelGroepNr'];
				$ArtikelGroepOmschrijving=$row['ArtikelGroepOmschrijving'];
				$ArtikelGroepWaarborg=$row['ArtikelGroepWaarborg'];
				$ArtikelGroepHuur=$row['ArtikelGroepHuur'];
				$ArtikelGroepVerkoop=$row['ArtikelGroepVerkoop'];
				$arr_artikel[$ArtikelGroepNr]=$ArtikelGroepOmschrijving;
				$arr_artikel_waarborg[$ArtikelGroepNr]=$ArtikelGroepWaarborg;
				$arr_artikel_huur[$ArtikelGroepNr]=$ArtikelGroepHuur;
				$arr_artikel_verkoop[$ArtikelGroepNr]=$ArtikelGroepVerkoop;
			}
			//artikels ophalen
			if ($_SESSION['ConsulentRecht']>="5")
			{
				$query  = "select tbl_artikel.*, tbl_artikelgroep.ArtikelGroepOmschrijving from tbl_artikel INNER JOIN tbl_artikelgroep 
			ON tbl_artikel.ArtikelGroepNr = tbl_artikelgroep.ArtikelGroepNr ORDER BY tbl_artikelgroep.ArtikelGroepOmschrijving, tbl_artikel.ArtikelVolgnr";
			}
			else
			{
				$query  = "select tbl_artikel.*, tbl_artikelgroep.ArtikelGroepOmschrijving from tbl_artikel INNER JOIN tbl_artikelgroep 
			ON tbl_artikel.ArtikelGroepNr = tbl_artikelgroep.ArtikelGroepNr WHERE tbl_artikel.ArtikelInGebruik='J' ORDER BY tbl_artikelgroep.ArtikelGroepOmschrijving, tbl_artikel.ArtikelVolgnr";
			}
			

			
			echo "<br>";
			?>
			<table id="tblartikel" class="tblmetlijnenlinks">
				<th  class="tblmetlijnenlinks" width=50>Nr</th>
				<th  class="tblmetlijnenlinks" width=200 colspan=2>Artikelgroep</th>
				<th  class="tblmetlijnenrechts" width=75>Waarborg</th>
				<th  class="tblmetlijnenrechts" width=75>Huur</th>
				<th  class="tblmetlijnenrechts" width=75>Verkoop</th>
				<th  class="tblmetlijnenrechts" width=100>Volgnr</th>
				<th  class="tblmetlijnenrechts" width=100>Stock</th>
				<th  class="tblmetlijnenlinks" width=100>Aankoopdatum</th>
				<th  class="tblmetlijnenlinks" width=100>Merk</th>
				<th  class="tblmetlijnenlinks" width=100>Type</th>
				<th  class="tblmetlijnenlinks" width=100>Serienr</th>
				
				<th  class="tblmetlijnenlinks" width=100>Opmerking</th>
			<?php	
			if ($_SESSION['ConsulentRecht']>="5")
			{
				?>	
					<th  class="tblmetlijnenmidden" width=100>In gebruik</th>
					<th  class="tblmetlijnenlinks" width=125>Datum uit dienst</th>
				<?php
			}
			$result = mysqli_query($link, $query);
			$vorige_groep='';
			while($row = mysqli_fetch_assoc($result))
			{
				$ArtikelNr=$row['ArtikelNr'];
				$ArtikelGroepNr=$row['ArtikelGroepNr'];
				$ArtikelAankoopdatum=$row['ArtikelAankoopdatum'];
				$ArtikelVolgnr=$row['ArtikelVolgnr'];
				$ArtikelMerk=$row['ArtikelMerk'];
				$ArtikelType=$row['ArtikelType'];
				$ArtikelSerienr=$row['ArtikelSerienr'];
				$ArtikelInGebruik=$row['ArtikelInGebruik'];
				$ArtikelUitDienstdatum=$row['ArtikelUitDienstdatum'];
				$ArtikelStock=$row['ArtikelStock'];
				$ArtikelOpmerking=$row['ArtikelOpmerking'];
				
				echo "<tr class=\"tblmetlijnenlinks\">";
				echo "<td class=\"tblmetlijnenlinks\">$ArtikelNr<br></td>";
				$groep=$arr_artikel[$ArtikelGroepNr];
				if ($groep==$vorige_groep)
				{
					echo "<td class=\"tblmetlijnenlinks\" colspan=5></td>";
				}
				else
				{
					echo "<td class=\"tblmetlijnenlinks\" colspan=2>$groep</td>";
					$waarborg=$arr_artikel_waarborg[$ArtikelGroepNr];
					$huur=$arr_artikel_huur[$ArtikelGroepNr];
					$verkoop=$arr_artikel_verkoop[$ArtikelGroepNr];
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
					$vorige_groep=$groep;
				}
				
				echo "<td class=\"tblmetlijnenrechts\">$ArtikelVolgnr</td>";
				echo "<td class=\"tblmetlijnenrechts\">$ArtikelStock</td>";
				echo "<td class=\"tblmetlijnenlinks\">$ArtikelAankoopdatum</td>";
				echo "<td class=\"tblmetlijnenlinks\">$ArtikelMerk</td>";
				echo "<td class=\"tblmetlijnenlinks\">$ArtikelType</td>";
				echo "<td class=\"tblmetlijnenlinks\">$ArtikelSerienr</td>";
				
				echo "<td class=\"tblmetlijnenlinks\">$ArtikelOpmerking</td>";
				
				if ($_SESSION['ConsulentRecht']>="5")
				{
					echo "<td class=\"tblmetlijnenmidden\">$ArtikelInGebruik</td>";
					echo "<td class=\"tblmetlijnenlinks\">$ArtikelUitDienstdatum</td>";
					if ($ArtikelInGebruik=="N")
					{
						echo "<td class=\"tblmetlijnenlinks\">";
						//echo "<input type=\"button\" onclick=\"indienst('$ArtikelNr')\" value=\"Terug in dienst nemen\">";
						echo "<input type=\"image\" src=\"pictures\Welzichtbaar.png\" height=15px onclick=\"indienst('$ArtikelNr')\" >";
						
						echo "</td>";
					}
					else
					{
						//echo "<td class=\"tblmetlijnenlinks\"><input type=\"button\" onclick=\"uitdienst('$ArtikelNr')\" value=\"Uit dienst nemen\"></td>";
						echo "<td class=\"tblmetlijnenlinks\"><input type=\"image\" src=\"pictures\Nietzichtbaar.png\" height=15px onclick=\"uitdienst('$ArtikelNr')\" ></td>";
					}
				}
				echo "</tr>";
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
