<?php
	session_name('RKUitleendienst');
	session_start();
	$debug=0; 
	//$debug = 1; //op 1 zetten om te debuggen

?>
 
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
  
	<LINK href="../css/style.css" rel="stylesheet" type="text/css">
</head>

<?php
	if(	isset($_GET['ontlener']) && $_GET['ontlener'] != '')
	{
		$ontlener=$_GET['ontlener'];
		include('../includes/db_conn.php');
		
		$arr_ontlener=array();
		$aantal=0;
		//zoeken op naam
		$query  = "select * from tbl_ontlener WHERE isnull(OntlenerInGebruik) AND OntlenerNaam like '%".$ontlener."%' ORDER BY OntlenerNaam, OntlenerVoornaam, OntlenerPostcode";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$OntlenerNr=$row['OntlenerNr'];
			if (in_array($OntlenerNr,$arr_ontlener))
			{
				
			}
			else
			{
				$arr_ontlener[]=$OntlenerNr;
				$aantal++;
			}
		}
		
		//zoeken op voornaam
		$query  = "select * from tbl_ontlener WHERE isnull(OntlenerInGebruik) AND OntlenerVoornaam like '%".$ontlener."%' ORDER BY OntlenerNaam, OntlenerVoornaam, OntlenerPostcode";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$OntlenerNr=$row['OntlenerNr'];
			if (in_array($OntlenerNr,$arr_ontlener))
			{
				
			}
			else
			{
				$arr_ontlener[]=$OntlenerNr;
				$aantal++;
			}
		}
		
		//zoeken op straat
		$query  = "select * from tbl_ontlener WHERE isnull(OntlenerInGebruik) AND OntlenerStraat like '%".$ontlener."%' ORDER BY OntlenerNaam, OntlenerVoornaam, OntlenerPostcode";
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$OntlenerNr=$row['OntlenerNr'];
			if (in_array($OntlenerNr,$arr_ontlener))
			{
				
			}
			else
			{
				$arr_ontlener[]=$OntlenerNr;
				$aantal++;
			}
		}
		
		//echo "<br>$aantal<br>";
		//print_r($arr_ontlener);
		
		if ($aantal>0)
		{
			$aantal1=$aantal+1;
			echo "<select id=\"selOntlener\" onChange=\"ontlener_gegevens();\" size=\"$aantal1\" multiple >";
			echo "<option value=\"\"></option>";
			for ($x = 0; $x < $aantal; $x++) 
			{
				$nr=$arr_ontlener[$x];
				//echo "$x: $nr";
				$query  = "select * from tbl_ontlener WHERE OntlenerNr='$nr' ";
				//echo "$query<br>";
				$result = mysqli_query($link, $query);
				//$aantalrecord = mysqli_num_rows($resultgift);
				while($row = mysqli_fetch_assoc($result))
				{
					$OntlenerNr=$row['OntlenerNr'];
					$OntlenerNaam=$row['OntlenerNaam'];
					$OntlenerVoornaam=$row['OntlenerVoornaam'];
					$OntlenerStraat=$row['OntlenerStraat'];
					$OntlenerHuisnr=$row['OntlenerHuisnr'];
					$OntlenerBusnr=$row['OntlenerBusnr'];
					$OntlenerPostcode=$row['OntlenerPostcode'];
					$querygemeente  = "select * from tbl_gemeente WHERE Postcode ='$OntlenerPostcode' AND InGebruik='Ja'";
					$OntlenerGemeente="";
					$resultgemeente = mysqli_query($link, $querygemeente);
					while($rowgemeente= mysqli_fetch_assoc($resultgemeente))
					{
						$OntlenerGemeente=ucwords(mb_strtolower($rowgemeente['Gemeente']));
					}
					
					echo "<option value=\"$OntlenerNr\">$OntlenerNaam $OntlenerVoornaam - $OntlenerStraat $OntlenerHuisnr $OntlenerBusnr - $OntlenerPostcode $OntlenerGemeente</option>";
				}
			}
			echo "</select>";
			echo "<br><br><br><input type=\"button\" onclick=\"NieuweOntlener()\" value=\"Nieuwe onlener\">";
		}
		else
		{
			echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"NieuweOntlener()\" value=\"Nieuwe onlener\">";
		}
	}

?>