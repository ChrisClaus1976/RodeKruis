<?php
	session_name('RKUitleendienst');
	session_start();
	$debug=0; 
	//$debug = 1; //op 1 zetten om te debuggen
	include('../includes/db_conn.php');
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');

	if(	isset($_GET['bonnr']) && $_GET['bonnr'] != '' && isset($_GET['opmerking']) && $_GET['opmerking'] != '')
	{
		$bonnr=$_GET['bonnr'];
		$opmerking=$_GET['opmerking'];
		$datum=date('Y-m-d');
		$consultnr=$_SESSION['ConsulentNr'];
		
		
		$query = "INSERT into tbl_bonopmerking 
						(Bonnr, Datum, Consulent, Opmerking) 
						values ('$bonnr', '$datum', \"$consultnr\", \"$opmerking\")";
		//echo "$query<br>";
		if (mysqli_query($link, $query))
		{
			//loggen
			
			
			$tijd=date('H:i:s', time());
			$querylog = "INSERT into tbl_log 
						(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding, LogWaarde) 
						values ('$datum', \"$tijd\", \"$consultnr\", \"Opmerking toevoegen\", \"$bonnr\", \"$opmerking\")";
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
			echo "Error description: ".mysqli_error($link);
			exit;
		}
		echo 1;
	}
?>