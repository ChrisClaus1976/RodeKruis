<?php
	session_name('RKUitleendienst');
	session_start();

	if(	isset($_GET['betaalnr']) && $_GET['betaalnr'] != '')
	{
		include('../includes/db_conn.php');
		$betaalnr = $_GET['betaalnr'];
		$bedrag = $_GET['bedrag'];
		$consultnr=$_SESSION['ConsulentNr'];
		$datum=date('Y-m-d');
		if (is_numeric($bedrag))
		{
			if ($bedrag>0)
			{
				$query = "UPDATE tbl_betaling SET 
					BedragIn = '$bedrag',
					BedragVoldaan = '$bedrag',
					DatumVoldaan = '$datum',
					ConsulentVoldaan = '$consultnr'
								
					WHERE BetalingNr='".$betaalnr."'";
				if (mysqli_query($link, $query))
				{
					//loggen
					
					$tijd=date('H:i:s', time());
					$querylog = "INSERT into tbl_log 
								(LogDatum, LogTijd, LogConsulent, LogActie, LogMelding, LogWaarde) 
								values ('$datum', \"$tijd\", \"$consultnr\", \"Betaling OK\", \"$betaalnr\", \"$bedrag\")";
					if (mysqli_query($link, $querylog))
					{
						//echo "insert in LOG=OK.<br>";
						//echo "1";
						$strOutput="OK";
						$strStatus="1";
						echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
					}
					else
					{
						$melding = "Error schrijven in log.".mysqli_error($link)."<br>";
						$melding = $melding . "$querylog<br>";
						$strOutput=$melding;
						$strStatus="0";
						echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
					}	
				}
				else
				{
					$melding = "Error bij toegang database (Error 5007)<br>";
					$melding = $melding . "Error description: ".mysqli_error($link);
					$melding = $melding . "$query<br>";
					$strOutput=$melding;
					$strStatus="0";
					echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
					exit;
				}
			}
			else
			{
				$melding = "<h2>Het ingegeven bedrag is 0.</h2>";
				$strOutput=$melding;
				$strStatus="0";
				echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
			}
		}
		else
		{
			$melding = "<h2>Het ingegeven bedrag is ongeldig</h2>";
			$strOutput=$melding;
			$strStatus="0";
			echo json_encode(array('output'=>$strOutput, 'status'=>$strStatus));
		}
	}
?>