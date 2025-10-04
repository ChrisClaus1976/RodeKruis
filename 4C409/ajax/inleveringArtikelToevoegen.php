<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('../includes/db_conn.php');
	include('../includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');
	if ($debug==1)
	{
		echo "start<br>";
	}
	if (isset($_GET['artikel']))
	{
		$artikelnr=$_GET['artikel'];
		$aantal_artikels=$_SESSION['Inlevering']['aantal_artikels'];
		
		//artikelgroepen ophalen
		$arr_artikelgroep=array();
		$arr_artikelgroepvervoer=array();
		$arr_artikelgroepverbruik=array();
		$query  = "select * from tbl_artikelgroep ORDER BY ArtikelGroepNr";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$ArtikelGroepNr=$row['ArtikelGroepNr'];
			$ArtikelGroepOmschrijving=$row['ArtikelGroepOmschrijving'];
			$ArtikelGroepVervoer=$row['ArtikelGroepVervoer'];
			$ArtikelGroepVerbruik=$row['ArtikelGroepVerbruiksartikel'];
			$arr_artikelgroep[$ArtikelGroepNr]=$ArtikelGroepOmschrijving;
			$arr_artikelgroepvervoer[$ArtikelGroepNr]=$ArtikelGroepVervoer;
			$arr_artikelgroepverbruik[$ArtikelGroepNr]=$ArtikelGroepVerbruik;
		}
		
		//artikelen ophalen
		$arr_artikel=array();
		$arr_artikelvervoer=array();
		$arr_artikelverbruik=array();
		$query  = "select * from tbl_artikel WHERE ArtikelNr=$artikelnr ORDER BY ArtikelNr";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$ArtikelNr=$row['ArtikelNr'];
			$ArtikelGroepNr=$row['ArtikelGroepNr'];
			$ArtikelVolgnr=$row['ArtikelVolgnr'];
			$artikel=$arr_artikelgroep[$ArtikelGroepNr]." ".$ArtikelVolgnr;
			$arr_artikel[$ArtikelNr]=$artikel;
			if ($arr_artikelgroepvervoer[$ArtikelGroepNr] == "J")
			{
				$arr_artikelvervoer[$ArtikelNr]="J";
			}
			else
			{
				$arr_artikelvervoer[$ArtikelNr]="N";
			}
			if ($arr_artikelgroepverbruik[$ArtikelGroepNr] == "J")
			{
				$arr_artikelverbruik[$ArtikelNr]="J";
			}
			else
			{
				$arr_artikelverbruik[$ArtikelNr]="N";
			}
		}
		$artikel=$arr_artikel[$ArtikelNr];
		if ($debug==1)
		{
			echo "$artikelnr $artikel<br>";
		}
		$aantal_artikels++;
		$_SESSION['Inlevering']['artikelnr'][$aantal_artikels]=$artikelnr;
		$_SESSION['Inlevering']['artikel'][$aantal_artikels]=$artikel;
		$_SESSION['Inlevering']['aantal_artikels']=$aantal_artikels;
		echo 1;
	}
?>