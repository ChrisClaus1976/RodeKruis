<?php
	session_name("RKUitleendienst");
	session_start();
	
	if (isset($_GET['afhaler']))
	{
		$afhaler=$_GET['afhaler'];
		$_SESSION['Uitlening']['afhaler']=$afhaler;
	}
	
	if (isset($_GET['afhaleradres']))
	{
		$afhaleradres=$_GET['afhaleradres'];
		$_SESSION['Uitlening']['afhaleradres']=$afhaleradres;
	}
	
	if (isset($_GET['afhalergemeente']))
	{
		$afhalergemeente=$_GET['afhalergemeente'];
		$_SESSION['Uitlening']['afhalergemeente']=$afhalergemeente;
	}
	
	if (isset($_GET['afhalertelefoon']))
	{
		$afhalertelefoon=$_GET['afhalertelefoon'];
		$_SESSION['Uitlening']['afhalertelefoon']=$afhalertelefoon;
	}
?>