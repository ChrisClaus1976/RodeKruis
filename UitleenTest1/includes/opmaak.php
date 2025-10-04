<?php

	function hoofding($debug, $link, $menuitem, $subitem)
	{
		echo "<html>";
		echo "<head>";
		echo "<title>Uitleendienst - $menuitem</title>";
	  
			
		?>
		<link rel="stylesheet" href="css/style.css">
		<?php
		echo "<link rel=\"shortcut icon\" href=\"pictures/RK.ico\">";
		$query = "select * from tbl_afdeling ";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$AfdelingNaam=$row['AfdelingNaam'];
			$AfdelingLogo=$row['Logo'];
		}
		//echo "<h1><img src=\"$AfdelingLogo\" width=\"100px\" border=\"0\";\">Rode Kruis Uitleendienst afdeling $AfdelingNaam</h1>";
		echo "<table>";
		echo "<tr>";
		echo "<td>";
		echo "<img src=\"$AfdelingLogo\" width=\"100px\" border=\"0\";\">";
		echo "</td>";
		echo "<td>";
		echo "<p class=\"titel\">Uitleendienst Rode Kruis afdeling $AfdelingNaam</p>";
		echo "</td></tr></table>";
		
		
		$Ingelogd=false;
		if (! empty($_SESSION["ConsulentNr"])) 
		{
			//echo "Gebruiker gekend in sessie<br>";
			$Ingelogd=true;
			$ConsulentNr=$_SESSION['ConsulentNr'];
			$query = "select * from tbl_consulent where ConsulentNr='".$ConsulentNr."'";
			$result = mysqli_query($link, $query);
			while($row = mysqli_fetch_assoc($result))
			{
				$ConsulentGebruikersnaam=$row['ConsulentGebruikersnaam'];
				$ConsulentNaam=$row['ConsulentNaam'];
				$ConsulentVoornaam=$row['ConsulentVoornaam'];
				$ConsulentRecht=$row['ConsulentRecht'];
				$_SESSION['ConsulentGebruikersnaam']=$ConsulentGebruikersnaam;
				$_SESSION['ConsulentNaam']=$ConsulentNaam;
				$_SESSION['ConsulentVoornaam']=$ConsulentVoornaam;
				$_SESSION['ConsulentRecht']=$ConsulentRecht;
			}
		}
		
		echo "<div class=\"topnav\" id=\"Hoofdmenu\">";
			if ($menuitem=='Home') 
			{
				echo "<a href=\"index.php\" class=\"active\">Home</a>";	
			}
			else 
			{
				echo "<a href=\"index.php\">Home</a>"; 	
			}
			if ($Ingelogd)
			{
				if ($menuitem=='Nieuwe uitlening')	
				{
					echo "<a href=\"uitlening.php\" class=\"active\">Nieuwe uitlening</a>";
				}
				else 
				{
					echo "<a href=\"uitlening.php\">Nieuwe uitlening</a>";	
				}
				if ($menuitem=='Bonnen')	
				{
					echo "<a href=\"bonnen.php\" class=\"active\">Bonnen</a>";
				}
				else 
				{
					echo "<a href=\"bonnen.php\">Bonnen</a>";	
				}
				if ($menuitem=='Bonnen alles')	
				{
					echo "<a href=\"bonnen_alles.php\" class=\"active\">Bonnen alles</a>";
				}
				else 
				{
					echo "<a href=\"bonnen_alles.php\">Bonnen alles</a>";	
				}
				if ($ConsulentRecht>="5")
				{
					
					if ($menuitem=='Ontleners')	
					{
						echo "<a href=\"ontleners.php\" class=\"active\">Ontleners</a>";
					}
					else 
					{
						echo "<a href=\"ontleners.php\">Ontleners</a>";	
					}
					if ($menuitem=='Terugstorting')	
					{
						echo "<a href=\"terugstorting.php\" class=\"active\">Terugstorting</a>";
					}
					else 
					{
						echo "<a href=\"terugstorting.php\">Terugstorting</a>";	
					}
					if ($menuitem=='Betalingen')	
					{
						echo "<a href=\"betaling.php\" class=\"active\">Betalingen</a>";
					}
					else 
					{
						echo "<a href=\"betaling.php\">Betalingen</a>";	
					}
					if ($menuitem=='Kas')	
					{
						echo "<a href=\"kas.php\" class=\"active\">Kas</a>";
					}
					else 
					{
						echo "<a href=\"kas.php\">Kas</a>";	
					}
					
				}
				if ($menuitem=='Artikelgroep')	
				{
					echo "<a href=\"artikelgroep.php\" class=\"active\">Artikelgroep</a>";
				}
				else 
				{
					echo "<a href=\"artikelgroep.php\">Artikelgroep</a>";	
				}
				if ($menuitem=='Artikels')	
				{
					echo "<a href=\"artikel.php\" class=\"active\">Artikels</a>";
				}
				else 
				{
					echo "<a href=\"artikel.php\">Artikels</a>";	
				}
				if ($menuitem=='Artikels defect')	
				{
					echo "<a href=\"artikelbeschadigd.php\" class=\"active\">Artikels defect</a>";
				}
				else 
				{
					echo "<a href=\"artikelbeschadigd.php\">Artikels defect</a>";	
				}
				
				if ($ConsulentRecht>="7")
				{
					if ($menuitem=='Giften')	
					{
						echo "<a href=\"giften.php\" class=\"active\">Giften</a>";
					}
					else 
					{
						echo "<a href=\"giften.php\">Giften</a>";	
					}
				}
				if ($ConsulentRecht>="10")
				{
					if ($menuitem=='Vrijwilligers')	
					{
						echo "<a href=\"vrijwilligers.php\" class=\"active\">Vrijwilligers</a>";
					}
					else 
					{
						echo "<a href=\"vrijwilligers.php\">Vrijwilligers</a>";	
					}
					
					if ($menuitem=='Consulenten')	
					{
						echo "<a href=\"consulent.php\" class=\"active\">Consulenten</a>";
					}
					else 
					{
						echo "<a href=\"consulent.php\">Consulenten</a>";	
					}
					if ($menuitem=='Parameters')	
					{
						echo "<a href=\"parameters.php\" class=\"active\">Parameters</a>";
					}
					else 
					{
						echo "<a href=\"parameters.php\">Parameters</a>";	
					}
					if ($menuitem=='Logs')	
					{
						echo "<a href=\"logs.php\" class=\"active\">Logs</a>";
					}
					else 
					{
						echo "<a href=\"logs.php\">Logs</a>";	
					}
					echo "<a href=\"sessie.php\">Sessie</a>";	
				}
				
			}
			echo "<div class=\"topnav-right\">";
			if ($Ingelogd)
			{
				
				echo "<a href=\"index.php\">Welkom $ConsulentVoornaam $ConsulentNaam</a>
				<a href=\"logout.php\">Afmelden</a>";
				
			}
			else
			{
				/*echo "<div class=\"topnav-right\">
				<a href=\"login.php\">Login</a>
				</div>";
				$gebruiker='';*/
			}
			echo "<a href=#>V2023.01.01</a>";
			echo "</div>";
			
			echo "<a href=\"javascript:void(0);\" class=\"icon\" onclick=\"myFunction()\">
				<i class=\"fa fa-bars\"></i>
			</a>
		</div>";
		
	}
	
	function start_tabel() // tabel voor inhoud maken met 2 kolommen
	{
		?>
		<table id="tbl" class="css_tbl_hoofding">
			<th width=1%;></th>
			<th width=98%;></th>
			<th width=1%;></th>
		<?php
		echo "<tr class=\"css_tbl_hoofding\"><td class=\"hoofd\" valign=\"top\">";
		include ("balklinks.php");
		echo "</td><td class=\"css_tbl_hoofding\">";
		
	}
	
	function eind_tabel()
	{
		echo "</td><td class=\"css_tbl_hoofding\" valign=\"top\">";
		include ("balkrechts.php");
		echo "</td></tr></table>";	
	}
	
	function voetnoot()
	{
		
	}
?>