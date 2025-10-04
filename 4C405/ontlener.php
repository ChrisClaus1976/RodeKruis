<?php
	session_name("RKUitleendienst");
	session_start();
	error_reporting(E_ALL); 
	ini_set('display_errors', '1'); 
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
		function annuleren()
		{
			location.href = 'ontleners.php';
		}
		
		function opslaan(ontlener)
		{
			var errors = false;
			var errormail = false;
			var errorrekening = false;
			//alle achtergronden wit maken
			document.getElementById('divOntlener').innerHTML = '';
			document.getElementById('txtNaam').style.backgroundColor = '';
			document.getElementById('txtVoornaam').style.backgroundColor = '';
			document.getElementById('txtStraat').style.backgroundColor = '';
			document.getElementById('txtHuisnr').style.backgroundColor = '';
			document.getElementById('selGemeente').style.backgroundColor = '';
			document.getElementById('txtTelefoon').style.backgroundColor = '';
			document.getElementById('txtReknr').style.backgroundColor = '';
			document.getElementById('txtMailadres').style.backgroundColor = '';	
			// elk verplicht veld controleren of het ingevuld is.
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
			if(document.getElementById('txtStraat').value == '')
			{
				document.getElementById('txtStraat').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('txtHuisnr').value == '')
			{
				document.getElementById('txtHuisnr').style.backgroundColor = 'red';
				errors = true;
			}
			if(document.getElementById('selGemeente').value == '')
			{
				document.getElementById('selGemeente').style.backgroundColor = 'red';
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
			else
			{
				if(document.getElementById('txtReknr').value != 'geen')
				{
					if(controle_rekeningnr(document.getElementById('txtReknr').value) != 1)
					{
						document.getElementById('txtReknr').style.backgroundColor = 'red';
						errorrekening = true;
					}
				}
			}
			
			if(document.getElementById('txtMailadres').value == '')
			{
				document.getElementById('txtMailadres').style.backgroundColor = 'red';
				errors = true;
			}
			else 
			{
				if(document.getElementById('txtMailadres').value != 'geen')
				{
					if(!validateEmail(document.getElementById('txtMailadres').value))
					{
						document.getElementById('txtMailadres').style.backgroundColor = 'red';
						errormail = true;
					}
				}
			}
			if(errors || errormail || errorrekening) //controleren of er errors (velden niet ingevuld) waren
			{
				errormelding = '';
				if (errormail)
				{
					errormelding = errormelding + 'Gelieve een correct mailadres in te vullen.<br>';
				}
				if (errorrekening)
				{
					errormelding = errormelding + 'Gelieve een correct rekeningnummer in te vullen.<br>';
				}
				else
				{
					errormelding = errormelding + 'Vul de verplichte velden in.<br>';
					document.getElementById('divOntlener').innerHTML = '<p class=\"texterror\">Vul de verplichte velden in.</p>';
				}
				document.getElementById('divOntlener').innerHTML = '<p class=\"texterror\">' + errormelding + '</p>';
			}
			else
			{
				var xhttp = new XMLHttpRequest();
				
				document.getElementById("divOntlener").innerHTML = 'Bezig met verwerken in DB...';
				naam = encodeURIComponent(document.getElementById('txtNaam').value);
				voornaam = encodeURIComponent(document.getElementById('txtVoornaam').value);
				straat = encodeURIComponent(document.getElementById('txtStraat').value);
				huisnr = encodeURIComponent(document.getElementById('txtHuisnr').value);
				busnr = encodeURIComponent(document.getElementById('txtBusnr').value);
				postcode = encodeURIComponent(document.getElementById('selGemeente').value);
				telefoon = encodeURIComponent(document.getElementById('txtTelefoon').value);
				reknr = encodeURIComponent(document.getElementById('txtReknr').value);
				mail = encodeURIComponent(document.getElementById('txtMailadres').value);
				
				if (window.XMLHttpRequest)
				{    
					xmlhttp = new XMLHttpRequest();
				}

				xhttp.onreadystatechange = function() 
				{
					if (this.readyState == 4 && this.status == 200) 
					{
						//document.getElementById("divOntlener").innerHTML = this.responseText.trim()
						//alert("1");
						var obj = JSON.parse(this.responseText.trim());
						output = obj.output;
						
						if(output == "OK")
						{
							location.href = 'ontleners.php';
						}
						else 
						{
							document.getElementById("divOntlener").innerHTML = this.responseText;
						}
					}
				};
				//alert("1");
				xhttp.open("GET", "ajax/ontlener_bewaar.php?ontlener=" + ontlener + "&naam=" + naam + "&voornaam=" + voornaam + 
				"&straat=" + straat + "&huisnr=" + huisnr + "&busnr=" + busnr + "&postcode=" + postcode + "&telefoon=" + telefoon + "&reknr=" + reknr + "&mail=" + mail, true);
				xhttp.send();
			}
		}
		
		function validateEmail(email)
		{
			var re = /^(([^<>()[\]\\.,;:\s@\"]+(\.[^<>()[\]\\.,;:\s@\"]+)*)|(\".+\"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
			return re.test(email);
		}
		
		
		function controle_rekeningnr(rekeningnr)
		{
			//alert(rekeningnr);
			return isValidIBANNumber(rekeningnr);
			
		}
		
		function isValidIBANNumber(input) 
		{
			//return false;
			var CODE_LENGTHS = 
			{
				AD: 24, AE: 23, AT: 20, AZ: 28, BA: 20, BE: 16, BG: 22, BH: 22, BR: 29,
				CH: 21, CR: 21, CY: 28, CZ: 24, DE: 22, DK: 18, DO: 28, EE: 20, ES: 24,
				FI: 18, FO: 18, FR: 27, GB: 22, GI: 23, GL: 18, GR: 27, GT: 28, HR: 21,
				HU: 28, IE: 22, IL: 23, IS: 26, IT: 27, JO: 30, KW: 30, KZ: 20, LB: 28,
				LI: 21, LT: 20, LU: 20, LV: 21, MC: 27, MD: 24, ME: 22, MK: 19, MR: 27,
				MT: 31, MU: 30, NL: 18, NO: 15, PK: 24, PL: 28, PS: 29, PT: 25, QA: 29,
				RO: 24, RS: 22, SA: 24, SE: 24, SI: 19, SK: 24, SM: 27, TN: 24, TR: 26,   
				AL: 28, BY: 28, CR: 22, EG: 29, GE: 22, IQ: 23, LC: 32, SC: 31, ST: 25,
				SV: 28, TL: 23, UA: 29, VA: 22, VG: 24, XK: 20
			};
			var iban = String(input).toUpperCase().replace(/[^A-Z0-9]/g, ''), // keep only alphanumeric characters
					code = iban.match(/^([A-Z]{2})(\d{2})([A-Z\d]+)$/), // match and capture (1) the country code, (2) the check digits, and (3) the rest
					digits;
			// check syntax and length
			if (!code || iban.length !== CODE_LENGTHS[code[1]]) 
			{
				return false;
			}
			// rearrange country code and check digits, and convert chars to ints
			digits = (code[3] + code[1] + code[2]).replace(/[A-Z]/g, function (letter) {
				return letter.charCodeAt(0) - 55;
			});
			// final check
			return mod97(digits);
		}
		
		function mod97(string) 
		{
			var checksum = string.slice(0, 2), fragment;
			for (var offset = 2; offset < string.length; offset += 7) 
			{
				fragment = String(checksum) + string.substring(offset, offset + 7);
				checksum = parseInt(fragment, 10) % 97;
			}
			return checksum;
		}
		
	</script>
	<link rel="stylesheet" href="css/style.css">
	</head>
	
	<?php	
	hoofding($debug, $link, 'Ontleners', '');
	start_tabel();
	if (isset($_SESSION['ConsulentNr']))
	{
		if (isset($_SESSION['ConsulentRecht']))
		{
			if (isset($_GET['ontlener']))
			{
				$ontlener=$_GET['ontlener'];
				
				//echo "Ontlener: $ontlener<br>";
				if ($ontlener=='nieuw')
				{
					echo "<h2>Nieuwe ontlener</h2>";
					echo "<table>";
					echo "<tr>";
					echo "<td>Naam:</td><td><input id=\"txtNaam\" value=\"\" size=\"50\" type=\"text\";\"></td>";
					echo "</td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>Voornaam:</td><td><input id=\"txtVoornaam\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>Straat:</td><td><input id=\"txtStraat\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" ></td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>Huisnr:</td><td><input id=\"txtHuisnr\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" ></td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>Busnr:</td><td><input id=\"txtBusnr\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" ></td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>";
					$query  = "select * from tbl_gemeente ORDER BY Postcode, Gemeente";
					$result = mysqli_query($link, $query);
					echo "Postcode:</td><td>";
					echo "<select id=\"selGemeente\" onChange=\"gemeente_selecteren();\">";
					echo "<option value=\"\"></option>";
					while($row = mysqli_fetch_assoc($result))
					{
						$Postcode=$row['Postcode'];
						$Gemeente=$row['Gemeente'];
						echo "<option value=\"$Postcode\">$Postcode $Gemeente</option>";
					}
					echo "</select>";
					echo "</td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>Telefoon:</td><td><input id=\"txtTelefoon\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>Rekeningnr:</td><td><input id=\"txtReknr\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
					echo "</tr>";
					echo "<tr>";
					echo "<td>Mailadres:</td><td><input id=\"txtMailadres\" value=\"\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
					echo "</tr>";
					echo "</table>";
					echo "<br><input type=\"button\" onclick=\"opslaan('nieuw')\" value=\"Opslaan\">";
					echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"annuleren()\" value=\"Annuleren\"><br><br>";
				}
				else
				{
					echo "<h2>Aanpassen ontlener</h2>";
					$query  = "select * from tbl_ontlener WHERE OntlenerNr=$ontlener";
					$result = mysqli_query($link, $query);
					echo "<table>";
					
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
						$OntlenerTelefoon=$row['OntlenerTelefoon'];
						$OntlenerReknr=$row['OntlenerReknr'];
						$OntlenerMailadres=$row['OntlenerMailadres'];
						$OntlenerGift=$row['OntlenerGift'];
						$OntlenerGiftDatum=$row['OntlenerGiftDatum'];
						$OntlenerActiefVrijwilliger=$row['OntlenerActiefVrijwilliger'];
						$OntlenerInGebruik=$row['OntlenerInGebruik'];
						$OntlenerWanbetaler=$row['OntlenerWanbetaler'];
						$OntlenerOpmerking=$row['OntlenerOpmerking'];
						echo "<tr>";
						echo "<td>Naam:</td><td><input id=\"txtNaam\" value=\"$OntlenerNaam\" size=\"50\" type=\"text\";\"></td>";
						echo "</td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>Voornaam:</td><td><input id=\"txtVoornaam\" value=\"$OntlenerVoornaam\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>Straat:</td><td><input id=\"txtStraat\" value=\"$OntlenerStraat\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" ></td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>Huisnr:</td><td><input id=\"txtHuisnr\" value=\"$OntlenerHuisnr\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" ></td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>Busnr:</td><td><input id=\"txtBusnr\" value=\"$OntlenerBusnr\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" ></td>";
						echo "</tr>";
						//echo "<tr>";
						//echo "<td>Postcode:</td><td><input id=\"txtPostcode\" value=\"$OntlenerPostcode\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" ></td>";
						//echo "</tr>";
						echo "<tr>";
						echo "<td>Gemeente:</td><td>";
						$query  = "select * from tbl_gemeente ORDER BY Postcode, Gemeente";
						$result = mysqli_query($link, $query);
						//echo "Postcode:</td><td>";
						echo "<select id=\"selGemeente\" onChange=\"gemeente_selecteren();\">";
						echo "<option value=\"\"></option>";
						while($row = mysqli_fetch_assoc($result))
						{
							$Postcode=$row['Postcode'];
							$Gemeente=$row['Gemeente'];
							if ($OntlenerPostcode==$Postcode)
							{
								echo "<option value=\"$Postcode\" selected>$Postcode $Gemeente</option>";
							}
							else
							{
								echo "<option value=\"$Postcode\">$Postcode $Gemeente</option>";
							}
						}
						echo "</select>";
						//echo "<input id=\"txtGemeente\" value=\"$OntlenerGemeente\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\" >";
						
						echo "</td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>Telefoon:</td><td><input id=\"txtTelefoon\" value=\"$OntlenerTelefoon\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>Rekeningnr:</td><td><input id=\"txtReknr\" value=\"$OntlenerReknr\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>Mailadres:</td><td><input id=\"txtMailadres\" value=\"$OntlenerMailadres\" size=\"50\" type=\"text\";\" onkeyup=\"ontlener_tonen();\"></td>";
						echo "</tr>";

						if ($OntlenerWanbetaler=="J")
						{
							echo "<tr>";
							echo "<td></td><td><p class=\"texterror\">Ontlener moet cash betalen.</p></td>";
							echo "</tr>";
						}
						if ($OntlenerOpmerking=='')
						{
						}
						else
						{
							echo "<tr>";
							echo "<td></td><td><p class=\"textopmerking\">$OntlenerOpmerking</p></td>";
							echo "</tr>";
						}
					}
					echo "</table>";
					echo "<br><input type=\"button\" onclick=\"opslaan('$OntlenerNr')\" value=\"Opslaan\">";
					echo "&nbsp&nbsp&nbsp<input type=\"button\" onclick=\"annuleren()\" value=\"Annuleren\"><br><br>";
				}
				echo "<div id=\"divOntlener\"></div>";
			
				echo "<div id=\"divForm\"></div>";
			}
		}
		else
		{
			header("Location: ./");
		}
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
