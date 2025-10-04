<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('../includes/db_conn.php');
	include('../includes/opmaak.php');
	
	$debug = 0;
	$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	//echo "start<br>";
	
	if (isset($_GET['artikelgroep']))
	{
		$artikelgroep=$_GET['artikelgroep'];
		//echo "$artikelgroep<br>";
		$query  = "select * from tbl_artikel where ArtikelInGebruik='J' AND ArtikelGroepNr='$artikelgroep' AND ArtikelStock>0 order by ArtikelVolgnr";
			$result = mysqli_query($link, $query);
			echo "<select id=\"selArtikel\" onChange=\"selecteerArtikel(this.value);\">";
			echo "<option value=\"\" selected></option>";
			while($row = mysqli_fetch_assoc($result))
			{
				$artikelnr=$row['ArtikelNr'];
				if (isset($_SESSION['Uitlening']['artikels']))
				{
					$artikels=$_SESSION['Uitlening']['artikels'];
				}
				else
				{
					$artikels=array();
				}
				if (in_array($artikelnr,$artikels))
				{
					//was reeds geselecteerd, niet in lijst plaatsen
				}
				else
				{
					$artikelvolgnr=$row['ArtikelVolgnr'];
					$artikelomschrijving=$artikelvolgnr;
					echo "<option value=\"".$artikelnr."\">".$artikelomschrijving."</option>";
				}
			}
			echo "</select>";
	}
	
?>

