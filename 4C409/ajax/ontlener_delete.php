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
		$query = "UPDATE tbl_ontlener SET OntlenerInGebruik='N' WHERE OntlenerNr='".$ontlener."'";
		if (mysqli_query($link, $query))
		{
			//loggen
			$consultnr=$_SESSION['ConsulentNr'];
			$datum=date('Y-m-d');
			$tijd=date('H:i:s', time());
			$querylog = "INSERT into tbl_log 
						(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding) 
						values ('$datum', \"$tijd\", \"$consultnr\", \"Ontlener delete\", \"$ontlener\")";
			if (mysqli_query($link, $querylog))
			{
				//echo "insert in LOG=OK.<br>";
			}
			else
			{
				echo "Error schrijven in log.".mysqli_error($link)."<br>";
				echo $querylog."<br>";
			}	
		}
		else
		{
			echo "Error bij toegang database (Error 5007)<br>";
			//echo "Error description: ".mysqli_error($link);
			exit;
		}
	}
?>