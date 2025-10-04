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
		function ConsulentDelete(consulentnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			var antw = confirm("Bent u zeker dat u deze consulent uit dienst wil nemen?");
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
							alert("De consulent werd uit dienst genomen.");
							location.href = 'consulent.php';
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/consulentUitdienst.php?consulentnr=" + consulentnr , true);
				xhttp.send();
			}
		}		
		
		function ConsulentActivate(consulentnr)
		{
			var xHTTP = new XMLHttpRequest();
			var txt;
			var antw = confirm("Bent u zeker dat u deze consulent terug in dienst wil nemen?");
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
							alert("De consulent werd in dienst genomen.");
							location.href = 'consulent.php';
						}
						else 
						{
							document.getElementById("divUitleendienst").innerHTML = this.responseText;
						}
					}
				};
				xhttp.open("GET", "ajax/consulentIndienst.php?consulentnr=" + consulentnr , true);
				xhttp.send();
			}
		}	
		
		function ConsulentWachtwoord(consulentnr)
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
							location.href = 'consulent.php';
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
	hoofding($debug, $link, 'Consulenten', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']) AND $_SESSION['ConsulentRecht']>="10")
		{
			//rechten ophalen
			$arr_recht=array();
			$query  = "select * from tbl_recht ORDER BY Rechtnr";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$Rechtnr=$row['Rechtnr'];
				$Recht=$row['Recht'];
				$arr_recht[$Rechtnr]=$Recht;
			}
			
			$query  = "select * from tbl_consulent ORDER BY ConsulentNaam, ConsulentVoornaam";
			$result = mysqli_query($link, $query);
			echo "<br>";
			?>
			<table id="tblconsulent" class="tblmetlijnenlinks">
				<th  class="tblmetlijnenlinks" width=50>Nr</th>
				<th  class="tblmetlijnenlinks" width=100>Gebruikersnaam</th>
				<th  class="tblmetlijnenlinks" width=100>Naam</th>
				<th  class="tblmetlijnenlinks" width=100>Voornaam</th>
				<th  class="tblmetlijnenlinks" width=200>Recht</th>
				<th  class="tblmetlijnenmidden" width=100>In gebruik</th>
				<th  class="tblmetlijnenmidden" width=50></th>
				<th  class="tblmetlijnenmidden" width=50></th>
			<?php
			while($row = mysqli_fetch_assoc($result))
			{
				$ConsulentNr=$row['ConsulentNr'];
				$ConsulentGebruikersnaam=$row['ConsulentGebruikersnaam'];
				$ConsulentNaam=$row['ConsulentNaam'];
				$ConsulentVoornaam=$row['ConsulentVoornaam'];
				$ConsulentRecht=$row['ConsulentRecht'];
				$ConsulentInGebruik=$row['ConsulentInGebruik'];
				$recht=$arr_recht[$ConsulentRecht];
				echo "<tr class=\"tblmetlijnenlinks\">";
				if ($ConsulentInGebruik=="N")
				{					
					echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$ConsulentNr</span></td>";
					echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$ConsulentGebruikersnaam</span></td>";
					echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$ConsulentNaam</span></td>";
					echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$ConsulentVoornaam</span></td>";
					echo "<td class=\"tblmetlijnenlinks\"><span style=\"color: grey\">$recht</span></td>";
					echo "<td class=\"tblmetlijnenmidden\"><span style=\"color: grey\">$ConsulentInGebruik</span></td>";

					echo "<td class=\"tblmetlijnenlinks\">";
					echo "<input type=\"image\" src=\"pictures\Welzichtbaar.png\" height=15px onclick=\"ConsulentActivate('$ConsulentNr')\" >";
					echo "</td>";
				}
				else
				{
					
					echo "<td class=\"tblmetlijnenlinks\">$ConsulentNr<br></td>";
					echo "<td class=\"tblmetlijnenlinks\">$ConsulentGebruikersnaam<br></td>";
					echo "<td class=\"tblmetlijnenlinks\">$ConsulentNaam<br></td>";
					echo "<td class=\"tblmetlijnenlinks\">$ConsulentVoornaam<br></td>";
					echo "<td class=\"tblmetlijnenlinks\">$recht<br></td>";
					echo "<td class=\"tblmetlijnenmidden\">$ConsulentInGebruik<br></td>";
					echo "<td class=\"tblmetlijnenmidden\"><input type=\"image\" src=\"pictures\Nietzichtbaar.png\" height=15px onclick=\"ConsulentDelete('$ConsulentNr')\" ></td>";
					echo "<td class=\"tblmetlijnenmidden\"><input type=\"image\" src=\"pictures\sleutel.png\" height=15px onclick=\"ConsulentWachtwoord('$ConsulentNr')\" ></td>";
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
