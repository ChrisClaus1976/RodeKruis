<?php

if(!isset($_SERVER['HTTP_REFERER'])){
    // redirect them to your desired location
    header('location:EHBO.php');
    exit;
}

session_start();
$_SESSION['problematieken'] = array();
$_SESSION['parameters'] = array();
//record ophalen via incidentId
require "dbConn.php";
require "Debugger.php";

//load data
$id = isset($_GET['id']) ? $_GET['id'] : 0;
require "objects/IncidentReport.php";
$incident = new IncidentReport();

if($id>0)
{
    $incident->id=$id;
    $incident->readOne();

}

//echo(var_dump($incident->test));
//echo(var_dump($incident->problematieken));


require_once('report/tcpdf_include.php');
$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// set document information
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Atlas College Genk');
$pdf->SetTitle('EHBO Incident');
$pdf->SetSubject('Registratie incident');
//$pdf->SetKeywords('TCPDF, PDF, example, test, guide');

// set default header data

$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, "Medische gegevensregistratie", PDF_HEADER_STRING);


// set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);



// ---------------------------------------------------------

// set font
$pdf->SetFont('helvetica', '', 10);

// add a page
$pdf->AddPage();

$htmlHeader = '
 
    <table border="0" cellspacing="0" cellpadding="2">
    <tr>
    <td colspan="2" width="50%">
        <h2>' . date("d-m-Y H:i:s",strtotime($incident-> datumRegistratie)) . '
        </h2>
    </td>
    <td width="50%" align="right">
    <h2>
        Volgnummer  ' . $incident->incidentId . '
    </h2>
    </td>
    <td>
    </td>
    </tr>
    </table>
 
';

$htmlIdentificatie = '
<table border="1" cellspacing="0" cellpadding="2">
<tr><td colspan="2"><h3>Identificatie</h3></td></tr>
<tr><td width="30%;">Voornaam</td><td width="70%">' . $incident->voornaam . '</td></tr>
<tr><td>Naam</td><td>' . $incident->naam  . '</td></tr>
<tr><td>Geboortedatum</td><td>' . $incident->geboorteDatum . '</td></tr>
<tr><td>Geslacht</td><td>' . $incident->geslacht . '</td></tr>
<tr><td>Adres</td><td>' . $incident->adres . '</td></tr>
</table>
';

$htmlAanvoer='
<table border="1" cellspacing="0" cellpadding="2">
<tr><td colspan="2"><h3>Aanvoer</h3></td></tr>
<tr><td width="30%;">Tijdstip In</td>';

if ($incident-> tijdIn != '0000-00-00 00:00:00.000000')
{
    $htmlAanvoer .='
    <td width="70%;">' . date("d-m-Y H:i",strtotime($incident-> tijdIn))  . '</td></tr>';
}
else
{
    $htmlAanvoer .='
    <td width="70%;"></td></tr>';
}





$htmlAanvoer .='
<tr><td>Vestiging</td><td>' . $incident->vestiging . '</td></tr>
<tr><td>Aanvoer</td><td>' . $incident->aanvoer . '</td></tr>
<tr><td>Extra informatie</td><td>' . $incident->extraInformatie . '</td></tr>
</table>
';

$htmlProblematieken='
<table border="1" cellspacing="0" cellpadding="2">  
<tr><td colspan="3"><h3>Problematieken</h3></td></tr>
<tr><th width="30%">Hoofdgroep</th><th width="35%">Subgroep</th><th width="35%">Extra informatie</th></tr>
';

    foreach($incident->problematieken as $problematiek)
    {


        $htmlProblematieken .= "<tr><td>" . $problematiek->hoofdgroep . "</td><td>" . $problematiek->subgroep . "</td><td>" . $problematiek->extraInfo . "</td></tr>";
    }

$htmlProblematieken .= "</table>";


$htmlParamters='
<table border="1" cellspacing="0" cellpadding="2"> 
<tr><td colspan="3"><h3>Vitale Parameters</h3></td></tr>
<tr><td width="30%;">Parameter</td><td width="35%">Waarde</td><td width="35%">Tijdstip</td></tr>
';

    foreach($incident->parameters as $parameter)
    {

        if ($parameter-> parameterTijdstip != '0000-00-00 00:00:00.000000')
        {
            $htmlParamters .= "<tr><td>" . $parameter->parameterOmschrijving . "</td><td>" . $parameter->parameterWaarde . "</td><td>" . date("d-m-Y H:i",strtotime($parameter-> parameterTijdstip))  . "</td></tr>";
        }
        else
        {
            $htmlParamters .= "<tr><td>" . $parameter->parameterOmschrijving . "</td><td>" . $parameter->parameterWaarde . "</td><td></td></tr>";
        }


    }
    
$htmlParamters .= "</table>";

$htmlAfvoer='
<table border="1" cellspacing="0" cellpadding="2"> 
<tr><td colspan="2"><h3>Afvoer</h3></td></tr>';

if ($incident-> tijdUit != '0000-00-00 00:00:00.000000')
{
    $htmlAfvoer .= '<tr><td width="30%">Tijdstip Uit</td><td width="70%;">';
    $htmlAfvoer .= date('d-m-Y H:i',strtotime($incident-> tijdUit))  . "</td></tr>";
}
else
{
    $htmlAfvoer .= '<tr><td width="30%;">Tijdstip Uit</td><td width="70%;"></td></tr>';
}

$htmlAfvoer .= '
<tr><td width="30%;">Afvoer</td><td width="70%">' . $incident->afvoer . '</td></tr>
<tr><td width="30%;">Extra informatie</td><td width="70%">' . $incident->AfvoerExtraInformatie . '</td></tr>
</table>
';


$htmlContactOuders='
<table border="1" cellspacing="0" cellpadding="2">
<tr><td colspan="3"><h3>Contact</h3></td></tr>';

$htmlContactOuders .= '
<tr><td width="30%;">Vader</td><td width="70%">' . $incident->vader . '</td></tr>
<tr><td width="30%;">Moeder</td><td width="70%">' . $incident->moeder . '</td></tr>
<tr><td width="30%;">Huisarts</td><td width="70%">' . $incident->huisarts . '</td></tr>
</table>
';





// output the HTML content
$pdf->writeHTML($htmlHeader, true, 0, true, 0);
$pdf->writeHTML($htmlIdentificatie, true, 0, true, 0);
$pdf->writeHTML($htmlAanvoer, true, 0, true, 0);
$pdf->writeHTML($htmlProblematieken, true, 0, true, 0);
$pdf->writeHTML($htmlParamters, true, 0, true, 0);
$pdf->writeHTML($htmlAfvoer, true, 0, true, 0);

if($incident->roleId == 1)
{
    $pdf->writeHTML($htmlContactOuders, true, 0, true, 0);
}


// - - - - - - - - - - - - - - - - - - - - - - - - - - - - -

// reset pointer to the last page
$pdf->lastPage();

// ---------------------------------------------------------

//Close and output PDF document
$pdf->Output('EHBO_Registratie.pdf', 'I');
