<?php
	session_name('RKUitleendienst');
	session_start();
	$debug=0; 
	//$debug = 1; //op 1 zetten om te debuggen
	include('../includes/db_conn.php');
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');

	if(	isset($_GET['consulentnr']) && $_GET['consulentnr'] != '' && isset($_GET['consulentwachtwoord']))
	{
		$consulentnr=$_GET['consulentnr'];
		$consulentwachtwoord=$_GET['consulentwachtwoord'];
		//controleer of wachtwoord goed is
		if ($consulentwachtwoord=="" || trim($consulentwachtwoord=="") || strlen($consulentwachtwoord)<3)
		{
			echo "<h2>Dit wachtwoord wordt niet aanvaard.</h2>";
		}
		else
		{
		
			$query = "UPDATE tbl_consulent SET ConsulentWachtwoord='".$consulentwachtwoord."' WHERE ConsulentNr='".$consulentnr."'";
			//echo "$query<br>";
			if (mysqli_query($link, $query))
			{
				//loggen
				$consultnr=$_SESSION['ConsulentNr'];
				$datum=date('Y-m-d');
				$tijd=date('H:i:s', time());
				$querylog = "INSERT into tbl_log 
							(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding, LogWaarde) 
							values ('$datum', \"$tijd\", \"$consultnr\", \"Consulent wachtwoord wijzigen\", \"$consulentnr\", \"$consulentwachtwoord\")";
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
			echo 1;
		}
	}
?>