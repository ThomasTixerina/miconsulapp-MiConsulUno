<?php
include("../db.php");
// variables 
$listsucursal=htmlspecialchars_decode($_REQUEST['listsucursal']);
$pacientes=$_REQUEST['pacientes'];
$doctores=$_REQUEST['doctores'];
$sucursales=$_REQUEST['sucursales'];
$finicio=$_REQUEST['finicio'];
$ffinal=$_REQUEST['ffinal'];

                        $cargos[1]="Administradores";
                        $cargos[2]="Encargados";
                        $cargos[3]="Recepcionistas";
                        $cargos[4]="Doctores";




$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];

$cargo = $row["cargo"];
$id = $row["id"];
if (empty($practica_id)) die();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<head>
    <meta http-equiv="Content-type" content="text/html; charset=utf-8">
    <title></title>
    
<script src='../js/jquery.1.9.1.min.js' type="text/javascript" charset="utf-8"></script>


    
    <script src='codebase/dhtmlxcommon.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/dhtmlxcombo.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxcombo_extra.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/dhtmlxscheduler.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_editors.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_grid_view.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_limit.js' type="text/javascript" charset="utf-8"></script><?php //must be before timeline.js ?>
    <script src='codebase/ext/dhtmlxscheduler_timeline.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_treetimeline.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_dhx_terrace.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_minical.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_readonly.js' type="text/javascript" charset="utf-8"></script>
    <script src='codebase/ext/dhtmlxscheduler_collision.js' type="text/javascript" charset="utf-8"></script>
    
    <script src="codebase/ext/dhtmlxscheduler_tooltip.js"></script>
    <script src="sources/locale/locale_es.js" type="text/javascript" charset="utf-8"></script>
    
    <link rel='stylesheet' type='text/css' href='codebase/dhtmlxscheduler_dhx_terrace.css'>
    <link rel='stylesheet' type='text/css' href='codebase/dhtmlxcombo.css'>
    
</head>

    
    
<style type="text/css" media="screen">
    html, body{
        margin:0px;
        padding:0px;
        height:100%;
        overflow:hidden;
    }    
    .one_line{
        white-space:nowrap;
        overflow:hidden;
        padding-top:5px; padding-left:5px;
        text-align:left !important;
    }
        .filters_wrapper_wrapper{
            position:absolute;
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
        .filters_wrapper span,.filters_wrapper2 span {
                font-weight: bold;
                padding-right: 5px;
        }
        .filters_wrapper label,.filters_wrapper2 label {
                padding-right: 3px;
        }

</style>


<script type="text/javascript" charset="utf-8">
    function init() {
        scheduler.config.default_date = "%j %F, %l"
        scheduler.locale.labels.timeline_tab = "Agenda";
        scheduler.locale.labels.grid_tab = "Lista";
        scheduler.locale.labels.section_custom="Doctor";
        scheduler.locale.labels.section_paciente="Paciente";
        scheduler.locale.labels.section_color="Color";
        scheduler.config.details_on_create=true;
        scheduler.config.details_on_dblclick=true;
        scheduler.config.xml_date="%Y-%m-%d %H:%i";
        scheduler.config.time_step = 15;
        scheduler.config.first_hour = 7;
        scheduler.config.buttons_left = ["dhx_cancel_btn","dhx_delete_btn"];
        scheduler.config.buttons_right = ["dhx_save_btn"];

        //===============
        //Configuration
        //===============    
        
        pacientes = [ 
            <?php
            $pacientesarray = array();
            {
                $filtro=($pacientes!='todos'?"and id='$pacientes'":""); 
                $pacientesarray = array();
                $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_ID='$practica_id' $filtro ORDER BY apellidop");
                        if ($sql){
                            $rows = mysql_num_rows($sql);
                            while ($row = mysql_fetch_assoc($sql)){
//                    array_push($pacientesarray,'{key:'.$row["id"].',
//                        label:"'.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'",
//                        telefono:"'.htmlentities($row["telefono"]).'",
//                        celular:"'.htmlentities($row["celular"]).'"}');                    
                        array_push($pacientesarray,'{key:'.$row["id"].',
                        label:"'.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).' '.htmlentities($row["nombre"]).'"}');
                            }
                        }
                        echo implode(",",$pacientesarray);
             }            
 ?>
        ];
        elements = [
            <?php
            $drsarray = array();

                if($doctores!='todos'){
                   $filtro=" and id='$doctores'"; 
                    
                } else {
                   $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id' and id in ($sucursales)");
                    if ($sql){
                        $personal = '';
                        while ($row = mysql_fetch_assoc($sql)){
                            $personal.= htmlentities($row["personal_ids"]).',';
                        }
                    }
                    
                    // eliminamod todos los doctores duplicados, jajjjaja
                    // codigo malo 
                    $empleados=explode(',',$personal);
                    $empleados = array_unique($empleados);
                    
                    $id_empleados='';
                    foreach($empleados as $k=>$v){
                        if($v!=''){
                        $id_empleados.=($id_empleados==''?'':',').$v;
                        }
                    }

                    $resultado = mysqli_query("SELECT id, eliminado FROM users WHERE ( cargo=2 or cargo=4) and id IN ($id_empleados)");
                    $id_empleados='';
                         if ($resultado){
                            while ($row = mysql_fetch_assoc($resultado)){
                                if( $row['eliminado']==''){
                                    $id_empleados.=($id_empleados==''?'':',').$row['id'];
                                }
                            }
                        }

                    $filtro=" and id in ($id_empleados)";
                } 

                   $drsarray = array();
//                   echo "//SELECT * FROM users WHERE practica_id='$practica_id'  and eliminado=''  $filtro ORDER BY apellidop";
                    $sql = mysqli_query("SELECT * FROM users WHERE practica_id='$practica_id'  and eliminado=''  $filtro ORDER BY apellidop");
                         if ($sql){
                            $rows = mysql_num_rows($sql);
                            while ($row = mysql_fetch_assoc($sql)){
                                array_push($drsarray,'{key:'.$row["id"].', label:"'.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'",color:"'.$row["color"].'"}');
                            }
                        }
                        echo implode(",",$drsarray);

             
            ?>
        ];
        colores = [
            {key:"",label:"[Seleccione color] (opcional)"},
            {key:"aqua",label:"Aqua"},
            {key:"blue",label:"Azul"},
            {key:"fuchsia",label:"Fuchsia"},
            {key:"green",label:"Verde"},
            {key:"lime",label:"Lima"},
            {key:"maroon",label:"Marr&oacute;n"},
            {key:"navy",label:"Azul marino"},
            {key:"olive",label:"Verde olivo"},
            {key:"orange",label:"Naranja"},
            {key:"purple",label:"Morado"},
            {key:"red",label:"Rojo"},
            {key:"teal",label:"Turquesa"},
            {key:"#cccc00",label:"Amarillo"}
        ]

            var durations = {
                day: 24 * 60 * 60 * 1000,
                hour: 60 * 60 * 1000,
                minute: 60 * 1000
            };

            var get_formatted_duration = function(start, end) {
                var diff = end - start;

                var days = Math.floor(diff / durations.day);
                diff -= days * durations.day;
                var hours = Math.floor(diff / durations.hour);
                diff -= hours * durations.hour;
                var minutes = Math.floor(diff / durations.minute);

                var results = [];
                days_s = (days=="1")?"":"s";
                if (days) results.push(days + " d&iacute;a" + days_s);
                hours_s = (hours=="1")?"":"s";
                if (hours) results.push(hours + " hora" + hours_s);
                if (minutes) results.push(minutes + " minutos");
                return results.join(", ");
            };


            var resize_date_format = scheduler.date.date_to_str(scheduler.config.hour_date);

            scheduler.templates.event_bar_text = function(start, end, event) {
                var state = scheduler.getState();
                if (state.drag_id == event.id) {
                    return resize_date_format(start) + " - " + resize_date_format(end) + " <br/>(" + get_formatted_duration(start, end) + ")";
                }
                return event.text; // default
            };    
        
        scheduler.createTimelineView({
            section_autoheight: false,
            name:    "timeline",
            x_unit:    "minute",
            x_date:    "%H:%i",
            x_step:    30,
            x_size: 30,
            x_start: 14,
            x_length:    48,
            y_unit: elements,
            y_property:    "section_id",
            render: "tree",
            folder_events_available: true,
            dy:60,
            event_dy:"full"
        });
        

        //===============
        //Data loading
        //===============
        scheduler.config.lightbox.sections=[
            {name:"paciente", height:23, type:"combo", options:pacientes , map_to:"section2_id",image_path:"codebase/imgs/", filtering: true },
            {name:"description", height:130, map_to:"text", type:"textarea" , focus:true},
            {name:"custom", height:40, type:"select", options:elements , map_to:"section_id" ,image_path:"codebase/imgs/", filtering: true }, //type should be the same as name of the tab
            {name:"color",  type:"select", options:colores , map_to:"color",image_path:"codebase/imgs/", filtering: true },
            {name:"time", height:72, type:"calendar_time", map_to:"auto"}
        ]
        
        scheduler.init('scheduler_here',null,"timeline"); //('scheduler_here',new Date(2009,5,30),"timeline");
        <?php
        if (isset($_GET["hacercita"])){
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
        scheduler.config.show_loading=true;
        scheduler.load("data/events_tree_db2.php?pacientes=<?php echo $pacientes;?>&doctores=<?php echo $doctores;?>&sucursales=<?php echo $sucursales;?>&finicio=<?php echo $finicio;?>&ffinal=<?php echo $ffinal;?>");

        var dp = new dataProcessor("data/events_tree_db2.php?pacientes=<?php echo $pacientes;?>&doctores=<?php echo $doctores;?>&sucursales=<?php echo $sucursales;?>");
        dp.init(scheduler);
                //allow edit operations only for own events
        /*function allow_own(id){
          alert(id);
            var ev = this.getEvent(id);
            ev.readonly = false;
            return ev.section_id == <?php echo $_SESSION["userid"]; ?>;
        }*/
        function allow_own(id,b){
            if (typeof this.getEvent(id) != 'undefined'){
                <?php if ($cargo=="4"){ ?>
                if (this.getEvent(id).section_id != <?php echo $_SESSION["userid"]; ?>){this.getEvent(id).readonly=true; return false};
                this.getEvent(id).readonly=false;
                <?php } ?>
            }
            return true;
            return !this.getEvent(id).readonly;
        }

        scheduler.attachEvent("onClick",allow_own);
        scheduler.attachEvent("onBeforeLightbox",allow_own);
        scheduler.attachEvent("onDblClick",allow_own);
        scheduler.attachEvent("onBeforeDrag",allow_own);
        scheduler.attachEvent("onEventSave",function(id,data,is_new_event){
            <?php if ($cargo=="4"){ ?>
            if (data.section_id!= <?php echo $_SESSION["userid"]; ?>) {
                alert("No puedes asignar citas en la agenda de otra persona.");
                return false;
            }
                this.getEvent(id).readonly=false;
            <?php } ?>
            return true;
        })

        //default properties of new event
        scheduler.attachEvent("onEventCreated",function(id){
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
            <?php if ($cargo=="4"){ ?>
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
          var unavez=0;
            scheduler.attachEvent("onEventCollision", function (ev, evs){
                if (unavez<=0){dhtmlx.message({
                    type:"alert-error",
                    text:"Las citas se empalman. Verifique si es posible agendar a la misma hora.",
                    title:"",
                    callback: function(a){return a;}
                    });
                }
                if(unavez>0){unavez=0;}else{unavez++;}
                return false;
            });

        scheduler.config.buttons_left = ["dhx_cancel_btn","dhx_delete_btn"];
scheduler.config.buttons_right = ["dhx_save_btn"];

    }
    
</script>

<body onload="init();">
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
</body>