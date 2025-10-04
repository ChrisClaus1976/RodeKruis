<?php
	session_name('RKUitleendienst');
	session_start();
	$debug=0; 
	//$debug = 1; //op 1 zetten om te debuggen
	date_default_timezone_set('Europe/Brussels');

	if(	isset($_GET['gebruikersnaam']) && $_GET['gebruikersnaam'] != '' && isset($_GET['wachtwoord']))
	{
		$gebruikersnaam=$_GET['gebruikersnaam'];
		$wachtwoord=$_GET['wachtwoord'];
		if ($debug==1)
		{
			echo "$gebruikersnaam - $wachtwoord<br>";
		}
		include('../includes/db_conn.php');
		$query  = "select * from tbl_consulent WHERE ConsulentGebruikersnaam='".$gebruikersnaam."' AND ConsulentInGebruik='J'";
		$result = mysqli_query($link, $query);
		$aantalrecords = mysqli_num_rows($result);
		if ($aantalrecords>0)
		{
			while($row = mysqli_fetch_assoc($result))
			{
				$ConsulentWachtwoord=$row['ConsulentWachtwoord'];
				if ($ConsulentWachtwoord==$wachtwoord)
				{
					$consultnr=$row['ConsulentNr'];
					$_SESSION['ConsulentNr']=$consultnr;
					$datum=date('Y-m-d');
					$tijd=date('H:i:s', time());
					$ipadres=$_SERVER['REMOTE_ADDR'];
					$querylog = "INSERT into tbl_log 
								(LogDatum, LogTijd, LogConsulent, LogActie, LogWaarde) 
								values ('$datum', \"$tijd\", \"$consultnr\", \"Aanmelden\", \"$ipadres\")";
					if (mysqli_query($link, $querylog))
					{
						//echo "insert in LOG=OK.<br>";
					}
					else
					{
						echo "Error schrijven in log.".mysqli_error($link)."<br>";
						if ($debug==1)
						{
							echo $querylog."<br>";
						}
					}	
					echo 1;
				}
				else
				{
					echo "<p class=\"tekst16_0_rood\">Wachtwoord is foutief</p>";
				}
			}
		}
		else
		{
			echo "<p class=\"tekst16_0_rood\">Gebruikersnaam onbekend</p>";
		}
	}
?>