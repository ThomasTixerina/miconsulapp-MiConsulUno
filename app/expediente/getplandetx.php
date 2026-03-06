<?php
if ($_POST["plan_id"]) {
    $plan_id = $_POST["plan_id"];
    $id = $_POST["id"];
    include("../db.php");
    $sql = mysql_query("SELECT practica_id FROM users WHERE username='" . $_SESSION["username"] . "' AND password='" . $_SESSION["password"] . "'")
        or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id))
        die();



    $sql = mysql_query("SELECT * FROM practica WHERE id='$practica_id'");
    $row = mysql_fetch_assoc($sql);
    $logo = $row["logo"];
    $tex_plan = $row["plan"];



    $sql = mysql_query("SELECT * FROM ospos_expedientes WHERE id='$id' AND practica_id='$practica_id'");
    $row = mysql_fetch_assoc($sql);
    $nombrepaciente = htmlentities($row["apellidop"] . $row['doctor_id']) . ' ' . htmlentities($row["apellidom"]) . ', ' . htmlentities($row["nombre"]);
    $expcreado = date("j \d\e M, Y (g:ia)", strtotime(htmlentities($row["fecha"])));
    if (mysql_num_rows($sql) <= 0)
        die("Paciente no encontrado.");


    $sql = mysql_query("SELECT * FROM ospos_items WHERE deleted=0 and practica_id='$practica_id'");
    if ($sql) {
        $servicios = array();
        while ($row = mysql_fetch_assoc($sql)) {
            $servicios[$row["item_id"]][0] = utf8_encode($row["name"]);
            $servicios[$row["item_id"]][1] = htmlentities($row["unit_price"]);
            $servicios[$row["item_id"]][2] = htmlentities($row["especialidad"]);
        }
    }
    $sql = mysql_query("SELECT * FROM `cat_zonas` WHERE  practica_id='$practica_id' ORDER BY nivel");
    if (mysql_num_rows($sql) > 0) {
        while ($row = mysql_fetch_assoc($sql)) {
            $zonas .= '<option value="' . $row['id_pra'] . '">' . htmlentities($row["categoria"]) . '</option>';
            $i++;
        }

    }

    $sql = mysql_query("SELECT * FROM cat_zonas WHERE practica_id='$practica_id'");
    if ($sql) {
        $zonas_l = array();
        while ($row = mysql_fetch_assoc($sql)) {
            $zonas_l[$row["id_pra"]] = htmlentities($row["categoria"]);
        }
    }


    $sql = mysql_query("SELECT * FROM especialidades WHERE practica_id='$practica_id'");//$practica_id'");
    if ($sql) {
        $especialidades = array();
        while ($row = mysql_fetch_assoc($sql)) {
            $especialidades[$row["id"]] = htmlentities($row["especialidad"]);
        }
    }

    $sql = mysql_query("SELECT * FROM plandetx WHERE id='$plan_id' AND expediente_id='$id' AND practica_id='$practica_id'")
        or die("No existe un plan de tratamiento para este paciente.");

    $row = mysql_fetch_assoc($sql);


    $doctor_id = $row['doctor_id'];
    $sql2 = mysql_query("SELECT * FROM users WHERE id='$doctor_id' AND practica_id='$practica_id'");
    $row2 = mysql_fetch_assoc($sql2);
    $nombredoctor = htmlentities($row2["apellidop"]) . ' ' . htmlentities($row2["apellidom"]) . ', ' . htmlentities($row2["nombre"]);
    if (mysql_num_rows($sql) <= 0)
        die("Doctor no encontrado." . $doctor_id);


    $plan_general = array_filter(explode(";", trim($row["plan_general"], ";")));
    $plan_especifico = array_filter(explode(";", trim($row["plan_especifico"], ";")));

    $total = 0;
    ?>
    <table class="table table-striped table-bordered table-hover" style="width:600px;">

        <tr class="success">
            <td colspan="6"><?php echo ($logo == '' ? '' : '<img src="img/' . $logo . '" border="0" width="100%" >'); ?></td>
        </tr>
        <tr class="success">
            <td colspan="6"><b><?php echo htmlentities($_SESSION["consultorio"]); ?></b>
                <hr>
            </td>
        </tr>
        <tr class="success">
            <td colspan="2"><b>Paciente: </b><br><?php echo ucwords(strtolower($nombrepaciente)); ?></td>
            <td colspan="4"><b>Creado el:</b>
                <?php setlocale(LC_ALL, "spanish");
                echo strftime("%d de %B, %Y", strtotime($row["fecha"])); ?><br><b>Por el
                    doctor:</b> <?php echo ucwords(strtolower($nombredoctor)); ?></td>
        </tr>
        <tr class="info">
            <td colspan="6">
                <hr><b><?php echo strtoupper($row["plan_nombre"]); ?></b>
                <hr>
            </td>
        </tr>

        <?php if (sizeof($plan_general) > 0) { ?>
            <tr class="warning">
                <td colspan="6" style="text-align:center;"><b>Plan General</b></td>
            </tr>
            <tr>
                <th>Tratamiento</th>
                <th>Descripci&oacute;n</th>
                <th>Especialidad</th>
                <th><?php //Prioridad ?></th>
                <th>Precio</th>
                <th class="hide">Hacer cita</th>
            </tr>
            <?php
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
            foreach ($plan_general as $k => $v) {
                $v = explode(",", $v);
                echo '<tr><td>' . $servicios[$v[0]][0] . '</td>'
                    . '<td>' . $zonas_l[$v[1]] . '</td>'
                    . '<td>' . $especialidades[$servicios[$v[0]][2]] . '</td>'
                    . '<td></td>'
                    . '<td>$' . number_format($servicios[$v[0]][1], 2) . '</td>'
                    . '<td class="hide"><a href="agenda/?hacercita=' . $id . '&descripcion=' . urlencode($servicios[$v[0]][0]) . '" target="_blank" title="Hacer cita"><div style="margin:auto;" class="ui-icon ui-icon-calendar"></div></a></td></tr>';
                $total = $total + $servicios[$v[0]][1];
            }
        }
        ?>
        <?php if (sizeof($plan_especifico) > 0) { ?>
            <tr class="warning">
                <td colspan="6" style="text-align:center;"><b>Plan Espec&iacute;fico</b></td>
            </tr>
            <tr>
                <th>Tratamiento</th>
                <th>Descripci&oacute;n</th>
                <th>Especialidad</th>
                <th><?php //Prioridad ?></th>
                <th>Precio</th>
                <th class="hide">Hacer cita</th>
            </tr>
            <?php
            foreach ($plan_especifico as $k => $v) {
                $v = explode(",", $v);
                echo '<tr><td>' . $servicios[$v[0]][0] . '</td>'
                    . '<td>Diente ' . $zonas_l[$v[1]] . '</td>'
                    . '<td>' . $especialidades[$servicios[$v[0]][2]] . '</td>'
                    . '<td></td>'
                    . '<td>$' . number_format($servicios[$v[0]][1], 2) . '</td>'
                    . '<td class="hide"><a href="agenda/?hacercita=' . $id . '&descripcion=' . urlencode($servicios[$v[0]][0]) . ' - Diente ' . $v[1] . '" target="_blank" title="Hacer cita"><div style="margin:auto;" class="ui-icon ui-icon-calendar"></div></a></td></tr>';
                $total = $total + $servicios[$v[0]][1];
            }
        }
        ?>
        <tr class="info">
            <td colspan="4" style="text-align:right;"><b>Total:</b></td>
            <td> $<?php echo number_format($total, 2); ?></td>
            <td></td>
        </tr>
        <tr class="info">
            <td colspan="6" style="text-align:left;"><?php echo $tex_plan; ?>
        </tr>
    </table>
    <?php
}
?>