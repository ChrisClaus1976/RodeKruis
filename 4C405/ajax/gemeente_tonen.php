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
	if(	isset($_GET['gemeente']) && $_GET['gemeente'] != '')
	{
		$gemeente=$_GET['gemeente'];
		include('../includes/db_conn.php');
		echo "<select id=\"selGemeente\" onChange=\"afhalergemeenteopslaan();\" size=\"3\" multiple >";
		echo "<option value=\"\"></option>";
		
		if (is_numeric($gemeente))
		{
			$query  = "select * from tbl_gemeente WHERE Postcode like '%".$gemeente."%' ORDER BY Gemeente, Postcode";
		}
		else
		{
			$query  = "select * from tbl_gemeente WHERE Gemeente like '%".$gemeente."%' ORDER BY Gemeente, Postcode";
		}
		$result = mysqli_query($link, $query);
		while($row = mysqli_fetch_assoc($result))
		{
			$Postcode=$row['Postcode'];
			$Gemeente=$row['Gemeente'];
			$Gemeentesessie='';
			if (isset($_SESSION['Uitlening']['afhalergemeente']))
			{
				$Gemeentesessie=$_SESSION['Uitlening']['afhalergemeente'];
			}
			if ($Postcode==$Gemeentesessie)
			{
				echo "<option value=\"$Postcode\" selected>$Gemeente ($Postcode) </option>";
			}
			else
			{	
				echo "<option value=\"$Postcode\">$Gemeente ($Postcode) </option>";
			}
		}
		echo "</select>";

	}

?>