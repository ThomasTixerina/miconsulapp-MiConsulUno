<?php
ini_set("memory_limit", "850M");

if (!ini_get('safe_mode')) {
    set_time_limit('500');
}

include("../db.php");
$id = htmlspecialchars_decode($_GET['id']);
$sql = mysql_query("SELECT cargo,practica_id FROM users WHERE username='" . $_SESSION["username"] . "' AND password='" . $_SESSION["password"] . "'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
if (empty($practica_id))
    die();
if ($sql) {



    $sql = mysql_query("SELECT * FROM ospos_expedientes WHERE id='$id' AND practica_id='$practica_id'");
    $row = mysql_fetch_assoc($sql);
    $nombrepaciente = htmlentities($row["apellidop"]) . ' ' . htmlentities($row["apellidom"]) . ', ' . htmlentities($row["nombre"]);
    $nombrearchivo = htmlentities($row["apellidop"]) . '_' . htmlentities($row["apellidom"]) . '_' . htmlentities($row["nombre"]);

    $expcreado = date("j \d\e M, Y (g:ia)", strtotime(htmlentities($row["fecha"])));
}
if (mysql_num_rows($sql) <= 0)
    die("Paciente no encontrado.");

header("Content-Type: text/html; charset=iso-8859-1");

$texto = '
<!DOCTYPE HTML PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xml:lang="en" xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
<meta http-equiv="content-type" content="text/html; charset=ISO-8859-1" />
<title>' . $titulo . '</title>

<style type="text/css">
body {
  margin-top: 2.5cm;
  margin-bottom: .8cm;
  margin-right: 1cm;
  font-family: Trebuchet MS;
  font-size: 8pt;
  text-align: justify;
  }

p {margin:0;padding:0}

h1 {
  font-family: Trebuchet MS;
  font-size: 10pt;
  text-align: center;
  font-weight:bold;
  }
legend {
  font-family: Trebuchet MS;
  font-size: 9pt;
  font-weight:bold;
  }




#header {
  top: 0;
  position: fixed;
  right: 100;
  left: 0;
 background-color:#FFFFFF;  
  }

#footer {
  bottom: 0;
  border-top: 0.1pt solid #aaa;
}
#footer {
	width: 100%;
  position: fixed;
  right: 0;
  left: 0;
	background-color:#FFFFFF;
	font-size: 10pt; 

	}


#header table,
#footer table {
	width: 100%;
  left: 0;

	border-collapse: collapse;
	border: none;
}


.page-number {
  text-align: center;
}

#page-number:before {
  content: "Pagina  " counter(page);
}

.page-number:before  { content: counter(page); }
	
hr {
  page-break-after: always;
  border: 0;
}

.enca {
    background-color: #808080;
}
.subenca {
    background-color: #D0D0D0;
}

</style>
</head>

<body>
<script type="text/php">
if ( isset($pdf) ) {
	$font = Font_Metrics::get_font("Helvetica");
	$size = 8;
	$color = array(0,0,0);
	$text_height = Font_Metrics::get_font_height($font, $size);
	
	$foot = $pdf->open_object();
		  
	$w = $pdf->get_width();
	$h = $pdf->get_height();
		
	// Draw a line along tde bottom
	$y = $h - 2 * $text_height - 24;
	//$pdf->line(16, $y, $w - 16, $y, $color, 1);
	$y += $text_height;
		
	//Footer
	$font = Font_Metrics::get_font("Helvetica");
	$text = "Pagina {PAGE_NUM} de {PAGE_COUNT}";
	$width = Font_Metrics::get_text_width($text, $font, $size);
	$pdf->page_text(($w -  ($width/2))/2 , $y, $text, $font, $size,array(0,0,0));
	$pdf->close_object();
	$pdf->add_object($foot, "all");
}

</script>
';

$contenido = '
<table id="header"  border="0" style="">
<tr>
<td rowspan="2" width="311px"><img src="../images/logo.png" width="311" height="66"></td>
<td width="100px">Paciente: </td>
<td width="200px"><h1>' . $nombrepaciente . '</h1></td>
</tr>
<tr>
<td >Exp. creado:</td> 
<td >' . $expcreado . '</td>
</tr>
</table>
<div id="datos_p">
<fieldset id="fsdatospersonales"><legend>Datos Personales del Paciente</legend>
<br>
<table class="expediente table-hover table-striped" style="width: 70%;">
<tr><td style="text-align: right;padding:3px;width:35%">Nombre:</td>
<td  id="nombre">' . htmlentities($row["nombre"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Apellido paterno:</td>
<td  id="apellidop">' . htmlentities($row["apellidop"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Apellido materno:</td>
<td  id="apellidom">' . htmlentities($row["apellidom"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Email:</td>
<td  id="email">' . htmlentities($row["email"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Calle:</td>
<td  id="direccion">' . htmlentities($row["direccion"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Colonia:</td>
<td class="editc" id="colonia">' . htmlentities($row["colonia"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Municipio:</td>
<td  id="municipio">' . htmlentities($row["municipio"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Estado:</td>
<td  id="estado">' . htmlentities($row["estado"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Codigo postal:</td>
<td  id="cp">' . htmlentities($row["cp"]) . '</td></tr>


<tr><td style="text-align: right;padding:3px;">Tel&eacute;fono:</td>
<td  id="telefono">' . htmlentities($row["telefono"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Celular:</td>
<td  id="celular">' . htmlentities($row["celular"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Tel&eacute;fono alt.<br />(trabajo, oficina, etc.):</td>
<td  id="telefono2">' . htmlentities($row["telefono2"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Ocupaci&oacute;n:</td>
<td  id="ocupacion">' . htmlentities($row["ocupacion"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Fecha de nacimiento:</td>
<td>' . htmlentities($row["nacimiento"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">G&eacute;nero:</td>
<td>' . htmlentities($row["genero"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Estado civil:</td>
<td  id="marital">' . htmlentities($row["marital"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Peso </td>
<td  id="peso">' . htmlentities($row["peso"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Estatura:</td>
<td  id="estatura">' . htmlentities($row["estatura"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Referido por:</td>
<td  id="ref_nombre">' . htmlentities($row["ref_nombre"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Tele&eacute;fono de referidor:</td>
<td  id="ref_telefono">' . htmlentities($row["ref_telefono"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Nombre de familiar o<br />contacto de emergencia:</td>
<td  id="familiar_nombre">' . htmlentities($row["familiar_nombre"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Tel&eacute;fono de contacto de emergencia:</td>
<td  id="familiar_telefono">' . htmlentities($row["familiar_telefono"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Parentezco del contacto de emergencia:</td>
<td  id="familiar_parentezco">' . htmlentities($row["familiar_parentezco"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Motivo de consulta:</td>
<td  id="motivo_consulta">' . htmlentities($row["motivo_consulta"]) . '</td></tr>
<tr><td style="text-align: right;padding:3px;">Padecimiento actual:</td>
<td  id="padecimiento_actual">' . htmlentities($row["padecimiento_actual"]) . '</td></tr>
</table>
</fieldset>
</div>
<br/>
<h1>Examinaci&oacute;n M&eacute;dica</h1>
<fieldset ><legend class="legendsmaller">Signos Vitales</legend>
<table class="table-striped" style="width: 70%;" >
<tr>
<td style="text-align: right;" width="25%">Presion arterial:</td>
<td  id="presion" width="25%">&nbsp;' . htmlentities($row["presion"]) . '</td>
<td style="text-align: right;" width="25%">Frecuencia cardiaca:</td>
<td  id="frecuencia_c" width="25%">&nbsp;' . htmlentities($row["frecuencia_c"]) . '</td>
</tr>
<tr>
<td style="text-align: right;">Temperatura:</td>
<td  id="temperatura">&nbsp;' . htmlentities($row["temperatura"]) . '</td>
<td style="text-align: right;">Frecuencia respiratoria:</td>
<td  id="frecuencia_r">&nbsp;' . htmlentities($row["frecuencia_r"]) . '</td>
</tr>
</table>
</fieldset>
<fieldset ><legend class="legendsmaller">Antecedentes</legend>
<table class="expediente" >
<tr><td style="text-align: right;">Personales patol&oacute;gicos:</td>
<td  id="antec_personales_pato">' . htmlentities($row["antec_personales_pato"]) . '</td></tr>
<tr><td style="text-align: right;">Personales no patol&oacute;gicos:</td>
<td  id="antec_personales_no_pato">' . htmlentities($row["antec_personales_no_pato"]) . '</td></tr>
<tr><td style="text-align: right;">Familiares:</td>
<td  id="antec_familiares">' . htmlentities($row["antec_familiares"]) . '</td></tr>
<tr><td style="text-align: right;">Gineco-obst&eacute;tricos:</td>
<td  id="antec_gine">' . htmlentities($row["antec_gine"]) . '</td></tr>
</table>
</fieldset>
<hr></hr>
<fieldset ><legend class="legendsmaller">Exploraci&oacute;n por aparatos y sistemas</legend>
<table class="expediente table-hover table-striped" >
<tr><td>Constituci&oacute;n: </td>
<td  id="constitucion">' . htmlentities($row["constitucion"]) . '</td></tr>
<tr><td>Piel:           </td>
<td  id="piel">' . htmlentities($row["piel"]) . '</td></tr>
<tr><td>Cabeza:         </td>
<td  id="cabeza">' . htmlentities($row["cabeza"]) . '</td></tr>
<tr><td>Ojos:           </td>
<td  id="ojos">' . htmlentities($row["ojos"]) . '</td></tr>
<tr><td>Auditivo:          </td>
<td  id="auditivo">' . htmlentities($row["auditivo"]) . '</td></tr>
<tr><td>Respiratorio:   </td>
<td  id="respiratorio">' . htmlentities($row["respiratorio"]) . '</td></tr>
<tr><td>Cardiovascular: </td>
<td  id="cardiovascular">' . htmlentities($row["cardiovascular"]) . '</td></tr>
<tr><td>Linf&aacute;tico:      </td>
<td  id="linfatico">' . htmlentities($row["linfatico"]) . '</td></tr>
<tr><td>Renal:      </td>
<td  id="renal">' . htmlentities($row["renal"]) . '</td></tr>
<tr><td>Gastrointestinal: </td>
<td  id="gastrointestinal">' . htmlentities($row["gastrointestinal"]) . '</td></tr>
<tr><td>Genitourinario: </td>
<td  id="genitourinario">' . htmlentities($row["genitourinario"]) . '</td></tr>
<tr><td>Musculoesquel&eacute;tico: </td>
<td  id="musculoesqueletico">' . htmlentities($row["musuloesqueletico"]) . '</td></tr>
<tr><td>End&oacute;crino:      </td>
<td  id="endocrino">' . htmlentities($row["endocrino"]) . '</td></tr>
<tr><td>Nervioso:       </td>
<td  id="nervioso">' . htmlentities($row["nervioso"]) . '</td></tr>
</table>
</fieldset>

<fieldset ><legend class="legendsmaller">Diagn&oacute;stico</legend>
<table class="expediente table-hover table-striped" >
<tr>
<td style="width:80%;height:200px;" id="diagnostico">' . str_replace("\n", "<br>\n", htmlentities($row["diagnostico"])) . '</td>
</tr>
</table>
</fieldset>
';
$texto .= mb_convert_encoding($contenido, "UTF-8");
//// ---- parte 1
setlocale(LC_ALL, "spanish");

// carga informacion varias por error en querys
//
$sql = mysql_query("SELECT * FROM ospos_items WHERE deleted=0 and practica_id='$practica_id'");
if ($sql) {
    $servicios = array();
    while ($row = mysql_fetch_assoc($sql)) {
        $servicios[$row["item_id"]][0] = htmlentities($row["name"]);
        $servicios[$row["item_id"]][1] = htmlentities($row["unit_price"]);
        $servicios[$row["item_id"]][2] = htmlentities($row["especialidad"]);
    }
}


$sql = mysql_query("SELECT * FROM especialidades WHERE practica_id='$practica_id'");//$practica_id'");
if ($sql) {
    $especialidades = array();
    while ($row = mysql_fetch_assoc($sql)) {
        $especialidades[$row["id"]] = htmlentities($row["especialidad"]);
    }
}



$plan = ' 
<table id="planesdetx" class="table table-striped table-bordered table-hover" style="width:100%;">
<tr class="info"><td colspan="2"><b>Planes de Tratamiento</b></td></tr>';
$sql = mysql_query("SELECT * FROM plandetx WHERE expediente_id='$id' AND practica_id='$practica_id' ORDER BY fecha");
if (mysql_num_rows($sql) > 0) {
    $i = 0;
    while ($row = mysql_fetch_assoc($sql)) {
        $sqldr = mysql_query("SELECT * FROM users WHERE id='" . $row["doctor_id"] . "' AND practica_id='$practica_id'") or die();
        $rowdr = mysql_fetch_assoc($sqldr);
        $dratendio = (mysql_num_rows($sqldr) > 0) ? ($rowdr["apellidop"]) . ", " . htmlentities($rowdr["nombre"]) : 'N/A';
        $color = ($i % 2 == 0) ? "#f0f0f0" : "#ffffff";

        $plan .= '<tr style="background-color:' . $color . '"><td style="padding:10px;">' . date("j \d\e M, Y (g:ia)", strtotime(htmlentities($row["fecha"]))) . '</td>
        <td style="padding:10px;">' . htmlentities($row["plan_nombre"]) . '</td>';

        // detalle del plan medico

        $sql2 = mysql_query("SELECT * FROM cat_zonas WHERE practica_id='$practica_id'");
        if ($sql2) {
            $zonas_l = array();
            while ($row2 = mysql_fetch_assoc($sql2)) {
                $zonas_l[$row2["id_pra"]] = htmlentities($row2["categoria"]);
            }
        }


        $sql2 = mysql_query("SELECT * FROM plandetx WHERE id='{$row['id']}' AND expediente_id='$id' AND practica_id='$practica_id'")
            or die("No existe un plan de tratamiento para este paciente.");

        $row2 = mysql_fetch_assoc($sql2);
        $plan_general = array_filter(explode(";", trim($row2["plan_general"], ";")));
        $plan_especifico = array_filter(explode(";", trim($row2["plan_especifico"], ";")));


        $doctor_id = $row2['doctor_id'];
        $sql2 = mysql_query("SELECT * FROM users WHERE id='$doctor_id' AND practica_id='$practica_id'");
        $row2 = mysql_fetch_assoc($sql2);
        $nombredoctor = htmlentities($row2["apellidop"]) . ' ' . htmlentities($row2["apellidom"]) . ', ' . htmlentities($row2["nombre"]);
        if (mysql_num_rows($sql) <= 0)
            die("Doctor no encontrado." . $doctor_id);



        $total = 0;
        $plan .= '<tr><td colspan="2">';
        $plan .= '
    <table class="table table-striped table-bordered table-hover" style="width:100%;">
    <tr class="success"><td colspan="1"><b>Por el doctor:</b></td>
    <td colspan="4">' . ucwords(strtolower($nombredoctor)) . '</td></tr>
        ';

        if (sizeof($plan_general) > 0) {
            $plan .= ' 
        <tr class="enca"><td colspan="5" style="text-align:center;"><b>Plan General</b></td></tr>
    <tr class="subenca"><th>Tratamiento</th><th>Descripci&oacute;n</th><th>Especialidad</th><th><?php //Prioridad ?></th><th>Precio</th></tr>';

            foreach ($plan_general as $k => $v) {
                $v = explode(",", $v);
                $plan .= '<tr><td>' . $servicios[$v[0]][0] . '</td>'
                    . '<td>' . $zonas_l[$v[1]] . '</td>'
                    . '<td>' . $especialidades[$servicios[$v[0]][2]] . '</td>'
                    . '<td></td>'
                    . '<td>$' . number_format($servicios[$v[0]][1], 2) . '</td>'
                    . '</tr>';
                $total = $total + $servicios[$v[0]][1];
            }
        }
        if (sizeof($plan_especifico) > 0) {
            $plan .= ' 
    <tr class="enca"><td colspan="5" style="text-align:center;"><b>Plan Espec&iacute;fico</b></td></tr>
    <tr class="subenca"><th>Tratamiento</th><th>Descripci&oacute;n</th><th>Especialidad</th><th><?php //Prioridad ?></th><th>Precio</th></tr>';
            foreach ($plan_especifico as $k => $v) {
                $v = explode(",", $v);
                $plan .= '<tr><td>' . $servicios[$v[0]][0] . '</td>'
                    . '<td>Diente ' . $zonas_l[$v[1]] . '</td>'
                    . '<td>' . $especialidades[$servicios[$v[0]][2]] . '</td>'
                    . '<td></td>'
                    . '<td>$' . number_format($servicios[$v[0]][1], 2) . '</td>'
                    . '</tr>';
                $total = $total + $servicios[$v[0]][1];
            }
        }
        $plan .= '
    <tr class="enca"><td colspan="4" style="text-align:right;"><b>Total:</b></td><td><b> $' . number_format($total, 2) . '</b></td></tr>
    </table>
    </td></tr>
    ';


        // fin del detalle    
    }
} else {
    $plan .= '<tr><td colspan=2>No hay plan de tratamiento todav&iacute;a.</td></tr>';
}
$plan .= '</table>';

$evolu = '
<table id="planesdetx" class="table table-striped table-bordered table-hover" style="width:100%;">
<tr class="info"><td colspan="2"><b>Evoluci�n</b></td></tr>';
$sql = mysql_query("SELECT * FROM evolucion WHERE expediente_id='$id' AND practica_id='$practica_id' ORDER BY fecha DESC");
if (mysql_num_rows($sql) > 0) {
    $i = 0;
    while ($row = mysql_fetch_assoc($sql)) {
        $sqldr = mysql_query("SELECT * FROM users WHERE id='" . $row["doctor_id"] . "' AND practica_id='$practica_id'") or die();
        $rowdr = mysql_fetch_assoc($sqldr);
        $dratendio = (mysql_num_rows($sqldr) > 0) ? '<a href="index.php?a=administracion&t=personal&id=' . $rowdr["id"] . '">' . htmlentities($rowdr["apellidop"]) . ", " . htmlentities($rowdr["nombre"]) . '</a>' : 'N/A';
        $color = ($i % 2 == 0) ? "#f0f0f0" : "#ffffff";
        setlocale(LC_TIME, "es_MX");
        $option .= '<tr style="background-color:' . $color . '"><td style="padding:10px;">' . strftime("%d de %b, %Y <br> (%H:%M %p)", strtotime($row['fecha'])) . '</td>
                <td style="padding:10px;">' . htmlentities($row["especialidad"]) . '</td>
                <td style="padding:10px;">' . $dratendio . '</td>
                <td style="padding:10px;">' . htmlentities($row["evolucion"]) . '</td>
                <td style="padding:10px;">' . htmlentities($row["proxima_cita"]) . '</td></tr>';
        $i++;
    }
    $evolu .= '<tr><th style="padding:10px;">Fecha</th><th style="padding:10px;">Especialidad</th><th style="padding:10px;">Atendi&oacute;</th><th style="padding:10px;">Nota de evoluci&oacute;n</th><th style="padding:10px;">Pr&oacute;xima cita</th></tr>'
        . $option;
} else {
    $evolu .= "<tr><td> </td></tr>";
}
$evolu .= '</table>';
/// ---- fin parte 2
$texto .= $plan . $evolu . '

</body></html>
';
// echo $texto;   
//exit();
if ($ajax == 1) {

    echo $texto;

} else {

    require_once("../dompdf/dompdf_config.inc.php");

    $papersize = 'letter';

    $orientation = 'portrait';

    $dompdf = new DOMPDF();
    $dompdf->load_html($texto);
    $dompdf->set_paper($papersize, $orientation);
    $dompdf->render();
    //$dompdf->stream("sample.pdf");

    $dompdf->stream($nombrearchivo . ".pdf", array("Attachment" => false));

    exit(0);
}

function choose_zone($zone)
{
    switch ($zone) {
        case 0:
            $z = "";
            break;
        case 1:
            $z = "Cuadrante I";
            break;
        case 2:
            $z = "Cuadrante II";
            break;
        case 3:
            $z = "Cuadrante III";
            break;
        case 4:
            $z = "Cuadrante IV";
            break;
    }
    return $z;
}

?>