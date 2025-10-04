<?php
	session_name("RKUitleendienst");
	session_start();
	
	//includen van php-bestanden
	include('includes/db_conn.php');
	include('includes/opmaak.php');
	
	$debug = 0;
	//$debug = 1; //op 1 zetten om te debuggen
	//gegevens tijdzone correct instellen
	date_default_timezone_set('Europe/Brussels');
	$datum=date('Y-m-d');

?>

<html>
<head>
	<meta charset="UTF-8">
	<script type="text/javascript">			
		function validateEmail(email)
		{
			var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
			return re.test(email);
		}
		
		function ontlener_tonen()
		{
			var xhttp = new XMLHttpRequest();
			ontlener=encodeURIComponent(document.getElementById('txtZoekenNaam').value);
			document.getElementById("divUitleningOntlener").innerHTML = '';
			if (ontlener!='')
			{
				document.getElementById("divOntlener").innerHTML = 'Even geduld, de gegevens worden opgevraagd ...';
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						document.getElementById("divOntlener").innerHTML = xhttp.responseText;
					}
				};
				
				xhttp.open("GET", "ajax/uitleningOntlenersLijst.php?ontlener=" +ontlener, true);
				xhttp.send();
			}
			else
			{
				document.getElementById("divOntlener").innerHTML = '';
				document.getElementById("divUitleningOntlener").innerHTML = '';
			}
		}	
		
		function ontlener_gegevens()
		{
			ontlener=encodeURIComponent(document.getElementById('selOntlener').value);
			var xhttp = new XMLHttpRequest();
			if (ontlener!='')
			{
				document.getElementById("divUitleningOntlener").innerHTML = 'Even geduld, de gegevens worden opgevraagd ...';
				document.getElementById("divKnopNieuweUitlening").innerHTML = "";
				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						document.getElementById("divUitleningOntlener").innerHTML = xhttp.responseText;
					}
				};
				
				xhttp.open("GET", "ajax/uitleningOntlenerGegevens.php?ontlener=" +ontlener, true);
				xhttp.send();
			}
			else
			{
				document.getElementById("divUitleningOntlener").innerHTML = '';
			}
		}
		
		function gift_selecteren(ontlener)
		{
			gift=encodeURIComponent(document.getElementById('selGift').value);
			//alert(gift);
			
			if (gift!='')
			{
				document.getElementById("txtGiftcontact").value = gift;
				document.getElementById("txtVrijwilliger").value = '';
				document.getElementById("divGift").innerHTML = 'Een gift is geselecteerd, er wordt korting toegekend.';
				document.getElementById("divKnopNieuweUitlening").innerHTML = "<input type=\"button\" onclick=\"NieuweUitlening(ontlener)\" value=\"Nieuwe uitlening\">";
				document.getElementById("divVrijwilliger").innerHTML = '';
				document.getElementById('selVrijwilliger').value = '';
			}
			else
			{
				document.getElementById("divKnopNieuweUitlening").innerHTML = "<input type=\"button\" onclick=\"NieuweUitlening(ontlener)\" value=\"Nieuwe uitlening\">";
				document.getElementById("txtGiftcontact").value = '';
				document.getElementById("txtVrijwilliger").value = '';
				document.getElementById("divGift").innerHTML = 'Er is gekozen om een uitlening te doen zonder korting.';
				document.getElementById("divVrijwilliger").innerHTML = '';
				document.getElementById('selVrijwilliger').value = '';
				
			}
		}
		
		function vrijwilliger_selecteren(ontlener)
		{
			vrijwilliger=encodeURIComponent(document.getElementById('selVrijwilliger').value);
			//alert(gift);
			if (vrijwilliger!='')
			{
				document.getElementById("txtVrijwilliger").value = vrijwilliger;
				document.getElementById("txtGiftcontact").value = '';
				document.getElementById("divVrijwilliger").innerHTML = 'Een vrijwilliger is geselecteerd, er wordt korting toegekend.';
				document.getElementById("divKnopNieuweUitlening").innerHTML = "<input type=\"button\" onclick=\"NieuweUitlening(ontlener)\" value=\"Nieuwe uitlening\">";
				document.getElementById("divGift").innerHTML = '';
				document.getElementById('selGift').value = '';
			}
			else
			{
				document.getElementById("divKnopNieuweUitlening").innerHTML = "";
				document.getElementById("txtVrijwilliger").value = '';
				document.getElementById("txtGiftcontact").value = '';
				document.getElementById("divVrijwilliger").innerHTML = '';
				document.getElementById("divGift").innerHTML = '';
				document.getElementById('selGift').value = '';
				
			}
		}
		
		function NieuweUitlening(ontlenernr)
		{
			var errors = false;
			var error_mail = false;
			//alle achtergronden wit maken
			document.getElementById('divFormmelding').innerHTML = '';
			document.getElementById('txtNaam').style.backgroundColor = '';
			document.getElementById('txtVoornaam').style.backgroundColor = '';
			document.getElementById('txtTelefoon').style.backgroundColor = '';
			document.getElementById('txtReknr').style.backgroundColor = '';
			document.getElementById('txtMailadres').style.backgroundColor = '';
			// elk verplicht veld controleren of het ingevuld is.
			// er zijn geen verplichte velden op dit formulier
			if(document.getElementById('txtNaam').value == '')
			{
				document.getElementById('txtNaam').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtVoornaam').value == '')
			{
				document.getElementById('txtVoornaam').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtTelefoon').value == '')
			{
				document.getElementById('txtTelefoon').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtReknr').value == '')
			{
				document.getElementById('txtReknr').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtMailadres').value == '')
			{
				//mailadres is niet ingevuld
				document.getElementById('txtMailadres').style.backgroundColor = 'red';
				errors = true;
			}
			else 
			{
				if(document.getElementById('txtMailadres').value == 'geen')
				{
				}
				else
				{
					if(!validateEmail(document.getElementById('txtMailadres').value))
					{
						document.getElementById('txtMailadres').style.backgroundColor = 'red';
						errors = true;
						error_mail = true;
					}
				}
			}
			if(errors)
			{
				document.getElementById('divFormmelding').innerHTML = '<p class=\"texterror\">Gelieve alle gegevens in te vullen.</p>';
			}
			else
			{
				ontlener=encodeURIComponent(document.getElementById('selOntlener').value);
				vrijwilliger=document.getElementById("txtVrijwilliger").value;
				gift=document.getElementById("txtGiftcontact").value;
				location.href = 'uitleningNieuw.php?ontlenernr=' + ontlenernr + "&vrijwilliger=" + vrijwilliger + "&gift=" + gift;
			}
		}
		
		function OntlenerAanpassen(ontlenernr)
		{
			location.href = 'ontlener.php?ontlener=' + ontlenernr;
		}
		
		function NieuweOntlener()
		{
			location.href = 'ontlener.php?ontlener=nieuw';
		}
		
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Nieuwe uitlening', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		echo "<h3><b>Ontlener:</b></h3>";
		echo "Vul een gedeelte van naam, voornaam of straat in<br>";
		//$_SESSION['Bonnr']='';
		$_SESSION['Uitlening']=array();
		?>
		<table id="tbl1" class="tblzonderlijnenlinks">
			
		<?php
		echo "<tr class=\"tblzonderlijnenlinks\">";
		//echo "<td class=\"tblzonderlijnenlinks\">Ontlener:</td>";
		
		echo "<td class=\"tblzonderlijnenlinks\"><input id=\"txtZoekenNaam\" value=\"\" size=\"25\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" autofocus></td>";
		echo "<td class=\"tblzonderlijnenlinks\"><div id=\"divOntlener\"></div></td></tr></table>";
		
		echo "<div id=\"divUitleningOntlener\"></div>";
		echo "<div id=\"divKnopNieuweUitlening\"></div>";
		echo "<div id=\"divFormmelding\"></div>";
	}
	else
	{
		header("Location: ./");
	}
	if ($debug==1)
	{
		var_dump($_SESSION);
	}
	eind_tabel();
?>