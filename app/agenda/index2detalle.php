<?php
include "../db.php";
// variables 
$listsucursal = htmlspecialchars_decode($_REQUEST['listsucursal']);
$pacientes = $_REQUEST['pacientes'];
$doctores = $_REQUEST['doctores'];
$sucursales = $_REQUEST['sucursales'];
$finicio = $_REQUEST['finicio'];
$ffinal = $_REQUEST['ffinal'];

$cargos[1] = "Administradores";
$cargos[2] = "Encargados";
$cargos[3] = "Recepcionistas";
$cargos[4] = "Doctores";

$sql = mysql_query("SELECT practica_id,cargo,id FROM users WHERE username = '" . $_SESSION["username"] . "' AND  password = '" . $_SESSION["password"] . "'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];

$cargo = $row["cargo"];
$id = $row["id"];
if (empty($practica_id))
    die();
?>

<!DOCTYPE html
    PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<head>
    <meta http-equiv="Content-type" content="text/html; charset=iso-8859-1">
    <title></title>

    <script src='../js/jquery.1.9.1.min.js' type="text/javascript" charset="utf-8"></script>
    <script src='../js/jquery-migrate1.1.1.js' type="text/javascript" charset="utf-8"></script>
    <script type="text/javascript" src="../js/date.js"></script>
    <script src='../js/jquery.autocomplete.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/dhtmlxcommon.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/dhtmlxcombo.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxcombo_extra.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/dhtmlxscheduler.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_editors.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_grid_view.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_limit.js' type="text/javascript" charset="utf-8"></script>
    <?php //must be before timeline.js ?>
    <script src='codebase/ext/dhtmlxscheduler_timeline.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_treetimeline.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_dhx_terrace.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_minical.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_readonly.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_collision.js' type="text/javascript" charset="utf-8"></script>
    <script src="codebase/ext/dhtmlxscheduler_tooltip.js"></script>
    <script src="sources/locale/locale_es.js" type="text/javascript" charset="utf-8"></script>
    <script src="../js/jquery.datePicker.js" type="text/javascript" charset="utf-8"></script>

    <link href='../css/autocomplete.css' rel='stylesheet' type='text/css'>
    <link rel='stylesheet' type='text/css' href='../css/datePicker.css'>
    <link rel='stylesheet' type='text/css' href='codebase/dhtmlxscheduler_dhx_terrace.css'>
    <link rel='stylesheet' type='text/css' href='codebase/dhtmlxcombo.css'>

</head>


<style type="text/css" media="screen">
    html,
    body {
        margin: 0px;
        padding: 0px;
        height: 100%;
        overflow: hidden;
    }

    .one_line {
        white-space: nowrap;
        overflow: hidden;
        padding-top: 5px;
        padding-left: 5px;
        text-align: left !important;
    }

    .filters_wrapper_wrapper {
        position: absolute;
        top: 50px !important;
        line-height: 12px;
        font-size: 12px;
    }

    .filters_wrapper {
        line-height: 12px;
        font-size: 12px;
    }

    .filters_wrapper2 {
        line-height: 12px;
        font-size: 12px;
    }

    .filters_wrapper span,
    .filters_wrapper2 span {
        font-weight: bold;
        padding-right: 5px;
    }

    .filters_wrapper label,
    .filters_wrapper2 label {
        padding-right: 3px;
    }

    #my_form {
        position: absolute;
        top: 50px;
        left: 200px;
        z-index: 10001;
        display: none;
        background-color: white;
        border: 2px outset gray;
        padding: 20px;
        font-family: Tahoma;
        font-size: 10pt;
    }

    #my_form label {
        width: 200px;
    }
</style>


<script type="text/javascript" charset="utf-8">
    Date.firstDayOfWeek = 0;
    Date.format = 'yyyy-mm-dd';

    function init() {
        scheduler.config.default_date = "%j %F, %l"
        scheduler.locale.labels.timeline_tab = "Agenda";
        scheduler.locale.labels.grid_tab = "Lista";
        scheduler.locale.labels.section_custom = "Doctor";
        scheduler.locale.labels.section_paciente = "Paciente";
        scheduler.locale.labels.section_color = "Color";
        scheduler.config.details_on_create = true;
        scheduler.config.details_on_dblclick = true;
        scheduler.config.xml_date = "%Y-%m-%d %H:%i";
        scheduler.config.time_step = 15;
        scheduler.config.first_hour = 7;
        scheduler.config.buttons_left = ["dhx_cancel_btn", "dhx_delete_btn"];
        scheduler.config.buttons_right = ["dhx_save_btn"];

        //===============
        //Configuration
        //===============    

        elements = [
            <?php
            $drsarray = array();

            if ($doctores != 'todos') {
                $filtro = " and id='$doctores'";
            } else {
                $sql = mysql_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id' and id in ($sucursales)");
                if ($sql) {
                    $personal = '';
                    while ($row = mysql_fetch_assoc($sql)) {
                        $personal .= htmlentities($row["personal_ids"]) . ',';
                    }
                }

                // eliminamod todos los doctores duplicados, jajjjaja
                // codigo malo
                $empleados = explode(',', $personal);
                $empleados = array_unique($empleados);

                $id_empleados = '';
                foreach ($empleados as $k => $v) {
                    if ($v != '') {
                        $id_empleados .= ($id_empleados == '' ? '' : ',') . $v;
                    }
                }

                $resultado = mysql_query("SELECT id, eliminado FROM users WHERE ( cargo=2 or cargo=4) and id IN ($id_empleados)");
                $id_empleados = '';
                if ($resultado) {
                    while ($row = mysql_fetch_assoc($resultado)) {
                        if ($row['eliminado'] == '') {
                            $id_empleados .= ($id_empleados == '' ? '' : ',') . $row['id'];
                        }
                    }
                }

                $filtro = " and id in ($id_empleados)";
            }

            $drsarray = array();
            //                   echo "//SELECT * FROM users WHERE practica_id='$practica_id'  and eliminado=''  $filtro ORDER BY apellidop";
            $sql = mysql_query("SELECT * FROM users WHERE practica_id='$practica_id'  and eliminado=''  $filtro ORDER BY apellidop");
            if ($sql) {
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)) {
                    array_push($drsarray, '{key:' . $row["id"] . ', label:"' . htmlentities($row["apellidop"]) . ' ' . htmlentities($row["apellidom"]) . ', ' . htmlentities($row["nombre"]) . '"}');
                }
            }
            echo implode(",", $drsarray);


            ?>
        ];
        colores = [
            { key: "", label: "[Seleccione color] (opcional)" },
            { key: "aqua", label: "Aqua" },
            { key: "blue", label: "Azul" },
            { key: "fuchsia", label: "Fuchsia" },
            { key: "green", label: "Verde" },
            { key: "lime", label: "Lima" },
            { key: "maroon", label: "Marr&oacute;n" },
            { key: "navy", label: "Azul marino" },
            { key: "olive", label: "Verde olivo" },
            { key: "orange", label: "Naranja" },
            { key: "purple", label: "Morado" },
            { key: "red", label: "Rojo" },
            { key: "teal", label: "Turquesa" },
            { key: "#cccc00", label: "Amarillo" }
        ]

        var durations = {
            day: 24 * 60 * 60 * 1000,
            hour: 60 * 60 * 1000,
            minute: 60 * 1000
        };

        var get_formatted_duration = function (start, end) {
            var diff = end - start;

            var days = Math.floor(diff / durations.day);
            diff -= days * durations.day;
            var hours = Math.floor(diff / durations.hour);
            diff -= hours * durations.hour;
            var minutes = Math.floor(diff / durations.minute);

            var results = [];
            days_s = (days == "1") ? "" : "s";
            if (days) results.push(days + " d&iacute;a" + days_s);
            hours_s = (hours == "1") ? "" : "s";
            if (hours) results.push(hours + " hora" + hours_s);
            if (minutes) results.push(minutes + " minutos");
            return results.join(", ");
        };


        var resize_date_format = scheduler.date.date_to_str(scheduler.config.hour_date);

        scheduler.templates.event_bar_text = function (start, end, event) {
            var state = scheduler.getState();
            if (state.drag_id == event.id) {
                return resize_date_format(start) + " - " + resize_date_format(end) + " <br/>(" + get_formatted_duration(start, end) + ")";
            }
            return event.text; // default
        };

        scheduler.createTimelineView({
            section_autoheight: false,
            name: "timeline",
            x_unit: "minute",
            x_date: "%H:%i",
            x_step: 30,
            x_size: 30,
            x_start: 14,
            x_length: 48,
            y_unit: elements,
            y_property: "section_id",
            render: "tree",
            folder_events_available: true,
            dy: 60,
            event_dy: "full"
        });



        //===============
        //Data loading
        //===============
        scheduler.config.lightbox.sections = [
            { name: "paciente", height: 23, type: "my_editor", map_to: "section2_id", image_path: "codebase/imgs/", validate: "NotEmpty" },
            { name: "description", height: 130, map_to: "text", type: "textarea", focus: true },
            { name: "custom", height: 40, type: "my_doctor", map_to: "section_id", image_path: "codebase/imgs/", filtering: true, required: true }, //type should be the same as name of the tab
            { name: "color", type: "select", options: colores, map_to: "color", image_path: "codebase/imgs/", filtering: true },
            { name: "time", height: 72, type: "calendar_time", map_to: "auto" }
        ]




        scheduler.attachEvent("onEventSave", function (id, data, is_new_event) {
            var condicion1 = $("#s_condition").val();
            var condicion2 = $("#s_doctor").val();

            if (condicion1.length < 1) {
                return false;
            };
            if (condicion2.length < 1) {
                return false;
            };
            return true; // default action, event will be saved
        });



        scheduler.init('scheduler_here', null, "timeline"); //('scheduler_here',new Date(2009,5,30),"timeline");
        <?php
        if (isset($_GET["hacercita"])) {
            $hacercita["paciente"] = $_GET["hacercita"];
            $hacercita["descripcion"] = utf8_encode(html_entity_decode(urldecode($_GET["descripcion"])));

            ?>
            scheduler.addEventNow({
                section2_id: <?php echo $hacercita["paciente"]; ?>,
                text: "<?php echo $hacercita["descripcion"]; ?>"
            });
            <?php
        }
        ?>


        //scheduler.config.readonly_form = true;
        scheduler.config.show_loading = true;
        scheduler.load("data/events_tree_db2.php?pacientes=<?php echo $pacientes; ?>&doctores=<?php echo $doctores; ?>&sucursales=<?php echo $sucursales; ?>&finicio=<?php echo $finicio; ?>&ffinal=<?php echo $ffinal; ?>");

        var dp = new dataProcessor("data/events_tree_db2.php?pacientes=<?php echo $pacientes; ?>&doctores=<?php echo $doctores; ?>&sucursales=<?php echo $sucursales; ?>");
        dp.init(scheduler);
                //allow edit operations only for own events
        /*function allow_own(id){
          alert(id);
            var ev = this.getEvent(id);
            ev.readonly = false;
            return ev.section_id == <?php echo $_SESSION["userid"]; ?>;
    }*/
    function allow_own(id, b) {
        if (typeof this.getEvent(id) != 'undefined') {
            <?php if ($cargo == "4") { ?>
                if (this.getEvent(id).section_id != <?php echo $_SESSION["userid"]; ?>) { this.getEvent(id).readonly = true; return false };
                this.getEvent(id).readonly = false;
            <?php } ?>
        }
        return true;
        return !this.getEvent(id).readonly;
    }

    scheduler.attachEvent("onClick", allow_own);
    scheduler.attachEvent("onBeforeLightbox", allow_own);
    scheduler.attachEvent("onDblClick", editarnuevo);
    scheduler.attachEvent("onBeforeDrag", allow_own);
    scheduler.attachEvent("onEventSave", function (id, data, is_new_event) {
        <?php if ($cargo == "4") { ?>
            if (data.section_id != <?php echo $_SESSION["userid"]; ?>) {
                alert("No puedes asignar citas en la agenda de otra persona.");
                return false;
            }
            this.getEvent(id).readonly = false;
        <?php } ?>
        return true;
    })

    //default properties of new event
    scheduler.attachEvent("onEventCreated", function (id) {
        var ev = this.getEvent(id);
        //ev.section_id = <?php echo $_SESSION["userid"]; ?>; //just for rendering on client, will not affect server data
        ev.event_type = 0; //private event by default
        //            alert(ev.section_id2);
        scheduler.getEvent(id).readonly = false;
        //scheduler.getEvent(id).color = ev.color;

    });
    var blockedids = new Array();
    for (var i = 0; i < elements.length; i++) {
        //            alert(elements[i].key);
        <?php if ($cargo == "4") { ?>
            if (elements[i].key != <?php echo $_SESSION["userid"]; ?>) { blockedids.push(elements[i].key); }
        <?php } ?>
    }
    //        alert (<?php echo $_SESSION["userid"]; ?>);
    scheduler.blockTime({
        days: "fullweek",//[0,1,2,3,4,5,6],
        zones: "fullday",
        sections: {
            timeline: blockedids
        }
    });
    //collision
    var unavez = 0;
    scheduler.attachEvent("onEventCollision", function (ev, evs) {
        if (unavez <= 0) {
            dhtmlx.message({
                type: "alert-error",
                text: "Las citas se empalman. Verifique si es posible agendar a la misma hora.",
                title: "",
                callback: function (a) { return a; }
            });
        }
        if (unavez > 0) { unavez = 0; } else { unavez++; }
        return false;
    });

    scheduler.config.buttons_left = ["dhx_cancel_btn", "dhx_delete_btn"];
    scheduler.config.buttons_right = ["dhx_save_btn"];

    }
    function editarnuevo() {
        //alert();
        return true;
    }
    var html = function (id) { return document.getElementById(id); }; //just a helper

    scheduler.showLightbox = function (id) {
        var ev = scheduler.getEvent(id);
        scheduler.startLightbox(id, html("my_form"));



        //+" "+evento_scheduler.start_date.getHours()+":"+evento_scheduler.start_date.getMinutes()
        html("description").focus();
        html("description").value = ev.text;
        html("s_condition").value = ev.section2_id || "";
        html("s_doctor").value = ev.section_id || "";
        html("finicio").value = ev.start_date.getFullYear() + '-' + (ev.start_date.getMonth() + 1) + '-' + ev.start_date.getDate();
        var partehora = ((ev.start_date.getHours() < 10) ? '0' : '') + ev.start_date.getHours() + ":" + ((ev.start_date.getMinutes() < 10) ? '0' : '') + ev.start_date.getMinutes();
        $("#hora1 option[value='" + partehora + "']").attr('selected', 'selected');
        partehora = ((ev.end_date.getHours() < 10) ? '0' : '') + ev.end_date.getHours() + ":" + ((ev.end_date.getMinutes() < 10) ? '0' : '') + ev.end_date.getMinutes();
        $("#hora2 option[value='" + partehora + "']").attr('selected', 'selected');
        $("#color option[value='" + ev.color + "']").attr('selected', 'selected');


        $('#finicio').datePicker({ clickInput: true })

        $("#s_condition").autocomplete(
            "../reportes/database.php?detalle=pacientes",
            {
                minChars: 2,
                max: 100,
                cache: false,
                selectFirst: false,
                formatItem: function (row) {
                    return row[1];
                }
            }
        );

        
        // $("#s_condition").autocomplete(
        //     function(request, response){
        //         var paciente_input = request.term;
        //         var parts = paciente_input.split(" ", 3); // max 3 because of name - father_lastname - mother_lastname
        //         $.ajax({
        //         url: "../reportes/pacientes2.php",
        //         method: "POST",
        //         dataType: "json",
        //         data: {
        //             name: parts[0] || "",
        //             father_lastname: "",
        //             mother_lastname: ""
        //         },
        //         success: function(data) {
        //             response(data);
        //         },
        //         error: function(){
        //             response([]);
        //         }
        //         })
        //     },
        //     {
        //         formatItem: function (row) {
        //             return row[0];
        //         }
        //     }
        // );
        // $("#s_condition").autocomplete(
        //     "../reportes/pacientes2.php",
        //     {
        //         minChars: 2,
        //         max: 100,
        //         selectFirst: false,
        //         delay: 10,
        //         formatItem: function (row) {
        //             return row[1];
        //         }
        //     }
        // )

        // $("#s_doctor").autocomplete(
        //     "../reportes/database.php?detalle=losdoctores&sucursales=<?php echo $sucursales; ?>&doctores=<?php echo $doctores; ?>",
        //     {
        //         minChars: 2,
        //         max: 100,
        //         selectFirst: false,
        //         delay: 10,
        //         formatItem: function (row) {
        //             return row[1];
        //         }
        //     }
        // );
        if ($("#s_condition").val().length < 1) {
            $("#pacienteselecionado").text("No paciente seleccionado");
        } else {
            $.ajax({
                url: "../reportes/database.php?detalle=elpacientes",
                method: "POST",
                data: { q: $("#s_condition").val() }
            })
                .done(function (html) {
                    $("#pacienteselecionado").html(html);
                });
        };
        if ($("#s_doctor").val().length < 1) {
            $("#doctorselecionado").html("Nuevo selecci�n");
        } else {
            $.ajax({
                url: "../reportes/database.php?detalle=eldoctor",
                method: "POST",
                data: { q: $("#s_doctor").val() }
            })
                .done(function (html) {
                    $("#doctorselecionado").html(html);
                });
        };


    };

    function save_form() {
        var ev = scheduler.getEvent(scheduler.getState().lightbox_id);


        var condicion1 = $("#s_condition").val();
        var condicion2 = $("#s_doctor").val();

        if (condicion1.length < 1) {
            return false;
        };
        if (condicion2.length < 1) {
            return false;
        };
        //        return true; // default action, event will be saved

        ev.text = html("description").value;
        ev.section2_id = html("s_condition").value;
        ev.section_id = html("s_doctor").value;
        ev.color = $("#color option:selected").val();
        var convert = scheduler.date.str_to_date("%Y-%m-%d %H:%i");

        //  alert($( "#hora1 option:selected" ).text());


        ev.start_date = convert(html("finicio").value + ' ' + $("#hora1 option:selected").text() + ":00");
        ev.end_date = convert(html("finicio").value + ' ' + $("#hora2 option:selected").text() + ":00");

        scheduler.endLightbox(true, html("my_form"));
    }
    function close_form() {
        scheduler.endLightbox(false, html("my_form"));
    }

    function delete_event() {
        var event_id = scheduler.getState().lightbox_id;
        scheduler.endLightbox(false, html("my_form"));
        scheduler.deleteEvent(event_id);
    }

</script>
<?php

$datos = array();
$datos[] = array('key' => "aqua", 'label' => "Aqua");
$datos[] = array('key' => "blue", 'label' => "Azul");
$datos[] = array('key' => "fuchsia", 'label' => "Fuchsia");
$datos[] = array('key' => "green", 'label' => "Verde");
$datos[] = array('key' => "lime", 'label' => "Lima");
$datos[] = array('key' => "maroon", 'label' => "Marr&oacute;n");
$datos[] = array('key' => "navy", 'label' => "Azul marino");
$datos[] = array('key' => "olive", 'label' => "Verde olivo");
$datos[] = array('key' => "orange", 'label' => "Naranja");
$datos[] = array('key' => "purple", 'label' => "Morado");
$datos[] = array('key' => "red", 'label' => "Rojo");
$datos[] = array('key' => "teal", 'label' => "Turquesa");
$datos[] = array('key' => "#cccc00", 'label' => "Amarillo");



?>

<body>
    <div id="scheduler_here" class="dhx_cal_container" style='width:100%;min-width:900px; height:100%;'>
        <div class="dhx_cal_navline">
            <div class="dhx_cal_prev_button">&nbsp;</div>
            <div class="dhx_cal_next_button">&nbsp;</div>
            <div class="dhx_cal_today_button"></div>
            <div class="dhx_cal_date"></div>
            <div class="dhx_cal_tab" name="day_tab" style="right:204px;"></div>
            <div class="dhx_cal_tab" name="week_tab" style="right:140px;"></div>
            <div class="dhx_cal_tab" name="timeline_tab"></div>
            <!--<div class="dhx_cal_tab" name="grid_tab" style="right:280px;"></div>-->
            <div class="dhx_cal_tab" name="month_tab" style="right:76px;"></div>
        </div>
        <div class="dhx_cal_header">
        </div>
        <div class="dhx_cal_data">
        </div>
    </div>
    <div id="my_form" style="top:50px;">
        <label for="custom2">Dia </label><input type="text" name="finicio" value="" id="finicio"><br>
        <label for="custom2">Hora </label>
        <select type="text" name="hora1" id="hora1" class="validate[required] ">
            <?php for ($x = 8; $x < 22; $x++) {
                echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":00'>" . ($x < 10 ? '0' : '') . $x . ":00</option>";
                echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":15'>" . ($x < 10 ? '0' : '') . $x . ":15</option>";
                echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":30'>" . ($x < 10 ? '0' : '') . $x . ":30</option>";
                echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":45'>" . ($x < 10 ? '0' : '') . $x . ":45</option>";
            }
            echo "</select>";
            ?> a
            <select type="text" name="hora2" id="hora2" class="validate[required] ">
                <?php for ($x = 8; $x < 22; $x++) {
                    echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":00'>" . ($x < 10 ? '0' : '') . $x . ":00</option>";
                    echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":15'>" . ($x < 10 ? '0' : '') . $x . ":15</option>";
                    echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":30'>" . ($x < 10 ? '0' : '') . $x . ":30</option>";
                    echo "<option value='" . ($x < 10 ? '0' : '') . $x . ":45'>" . ($x < 10 ? '0' : '') . $x . ":45</option>";
                }
                echo "</select>";
                ?>
                <br>

                <label for="s_condition">Paciente </label>
                <input type="text" name="s_condition" id="s_condition" style="width: 250px;" placeholder="Escriba el nombre del paciente"><br>
                <label for="pacienteselecionado">Paciente selecionado </label>
                <label id="pacienteselecionado" name="pacienteselecionado"> </label>
                <br>
                <label for="description">Doctor </label><input type="text" name="s_doctor" value="" id="s_doctor"
                    style="width: 250px;"><br>
                <label for="doctorselecionado">Doctor selecionado </label><label id="doctorselecionado"
                    name="doctorselecionado"> </label><br>
                <label for="custom1">Proceso</label><textarea rows="2" cols="60" name="description"
                    id="description"></textarea><br>
                <label for="custom1">Color</label>
                <select type="text" name="color" id="color" class="validate[required] ">
                    <?php
                    foreach ($datos as $clave => $fila) {
                        echo "<option value='" . $fila['key'] . "'>" . $fila['label'] . "</option>";
                    }
                    echo "</select>";
                    ?>

                    <br>
                    <input type="button" name="close" value="Close" id="close"
                        class="dhx_btn_set dhx_left_btn_set dhx_cancel_btn_set" style='width:100px;'
                        onclick="close_form()">

                    <input type="button" name="delete" value="Delete" id="delete"
                        class="dhx_btn_set dhx_left_btn_set dhx_delete_btn_set" style='width:100px;'
                        onclick="testupdate_label()">

                    <input type="button" name="save" value="Save" id="save"
                        class="dhx_btn_set dhx_left_btn_set dhx_save_btn_set" style='width:100px;'
                        onclick="save_form()">

    </div>
</body>