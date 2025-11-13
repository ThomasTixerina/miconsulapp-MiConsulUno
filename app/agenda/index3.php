<?php
include("../db.php");
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo = $row["cargo"];

$id = $row["id"];
$sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id=$practica_id AND personal_ids LIKE '%$id%'") or die();
$sucursales = array();
while ($row = mysql_fetch_assoc($sql)){
    $sucursales = array_merge($sucursales,explode(",",$row["personal_ids"]));
}
$sucursales = implode(",",$sucursales);

if (empty($practica_id)) die();






$Colors  =  ARRAY( 
 
//  Colors  as  they  are  defined  in  HTML  3.2 
            "black"=>array( "red"=>0x00,  "green"=>0x00,  "blue"=>0x00), 
            "maroon"=>array( "red"=>0x80,  "green"=>0x00,  "blue"=>0x00), 
            "green"=>array( "red"=>0x00,  "green"=>0x80,  "blue"=>0x00), 
            "olive"=>array( "red"=>0x80,  "green"=>0x80,  "blue"=>0x00), 
            "navy"=>array( "red"=>0x00,  "green"=>0x00,  "blue"=>0x80), 
            "purple"=>array( "red"=>0x80,  "green"=>0x00,  "blue"=>0x80), 
            "teal"=>array( "red"=>0x00,  "green"=>0x80,  "blue"=>0x80), 
            "gray"=>array( "red"=>0x80,  "green"=>0x80,  "blue"=>0x80), 
            "silver"=>array( "red"=>0xC0,  "green"=>0xC0,  "blue"=>0xC0), 
            "red"=>array( "red"=>0xFF,  "green"=>0x00,  "blue"=>0x00), 
            "lime"=>array( "red"=>0x00,  "green"=>0xFF,  "blue"=>0x00), 
            "yellow"=>array( "red"=>0xFF,  "green"=>0xFF,  "blue"=>0x00), 
            "blue"=>array( "red"=>0x00,  "green"=>0x00,  "blue"=>0xFF), 
            "fuchsia"=>array( "red"=>0xFF,  "green"=>0x00,  "blue"=>0xFF), 
            "aqua"=>array( "red"=>0x00,  "green"=>0xFF,  "blue"=>0xFF), 
            "white"=>array( "red"=>0xFF,  "green"=>0xFF,  "blue"=>0xFF)); 
 
        //  GetColor  returns  an  associative  array  with  the  red,  green  and  blue 
        //  values  of  the  desired  color 
        FUNCTION  GetColor($Colorname) 
        { 
                GLOBAL  $Colors; 
                RETURN  $Colors[$Colorname]; 
        }










?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
	"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<head>
	<meta http-equiv="Content-type" content="text/html; charset=utf-8">
	<title></title>
	
	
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

		//===============
		//Configuration
		//===============	
		
		pacientes = [
			<?php
			$pacientesarray = array();
            $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_ID='$practica_id' ORDER BY apellidop");
            if ($sql){
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)){
                    array_push($pacientesarray,'{key:'.$row["id"].',
                        label:"'.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'",
                        telefono:"'.htmlentities($row["telefono"]).'",
                        celular:"'.htmlentities($row["celular"]).'"}');
                }
            }
            echo implode(",",$pacientesarray);
			?>
		];
        elements = [
			<?php
                        $cargos[1]="Administradores";
                        $cargos[2]="Encargados";
                        $cargos[3]="Recepcionistas";
                        $cargos[4]="Doctores";
			$drsarray = array();
            $sql = mysqli_query("SELECT * FROM users WHERE practica_ID='$practica_id' AND id IN ($sucursales) ORDER BY 'eliminado','group','apellidop','id'='$id' desc");
            /*if ($sql){
                //$rows = mysql_num_rows($sql);
                $curr_cargo=0;
                $set=array();
                while ($row = mysql_fetch_object($sql)){
                    $set[$row->cargo][]=$row;
                }
                $grouparray=array();
                foreach($set as $cargo=>$rowss){
                    $drsarray=array();
                    foreach($rowss as $roww){
                        $eliminado = (($roww->eliminado)<>"")?"1":"0";
                        array_push($drsarray,'{eliminado:"'.$eliminado.'",
                            key:'.$roww->id.',
                            color:"'.$roww->color.'",
                            label:"'.htmlentities($roww->apellidop).' '.htmlentities($roww->apellidom).', '.htmlentities($roww->nombre).'"}'); 
                    }
                    $strdrsarray=implode(",",$drsarray);
                    $open = ($cargo==1 || $cargo==3)?"false":"true";
                    array_push($grouparray,'{label:"'.$cargos[$cargo].'", open: '.$open.', children: ['.$strdrsarray.']}');
                    unset($drsarray);
                }
                echo implode(",",$grouparray);
            }*/
            if($sql){
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)){
                    $eliminado = (($row["eliminado"])<>"")?"1":"0";
                    array_push($drsarray,'{eliminado:"'.$eliminado.'",
                        key:'.$row["id"].',
                        color:"'.$row["color"].'",
                        label:"'.htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]).'",
                        section_id:"'.$row["group"].'"}');
                }
            }
            echo implode(",",$drsarray);
			?>
		];
        function sineliminados(elements){
                for (var key in elements) {
                    if(elements[key].eliminado!=0)
                        delete elements[key];
                }
                return elements;
        }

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
            {key:"gold",label:"Amarillo"}
        ];

///////////////////////////////////////////////////////////////////////////////////////////////////

/*$(".dhx_grid_event").each(function(){
    $(this).css("background-color",hex2rgba(nameToHex($(this).css("background-color")),"0.5"));
});*/
        
        
        
        
        
        
        
        
        
        
        
        
        
                scheduler.createGridView({
            //name:"grid2",
            fields:[
                {id:"section2_id",       label:'Paciente', align:'left',
                    template:function(start,end,ev){
                        //console.log(ev);
                        n=0;
                        for (var i = 0; i < pacientes.length; i++) {
                            if(pacientes[i].key == ev.section2_id){n=1;return pacientes[i].label;}
                        }if(n==0){return '<i style="color:#999;">sin paciente asignado</i>';}
                        }, sort:'str'},
                {id:"telefono",     label:'Tel&eacute;fono', width:100,  sort:'str' },
                {id:"celular",     label:'Celular', width:100,  sort:'str' },
                {id:"section_id",       label:'Doctor', align:'left',
                    template:function(start,end,ev){
                        m=0;
                        for (var i = 0; i < elements.length; i++) {
                            if(elements[i].key == ev.section_id){m=1;return elements[i].label;}
                        }if(m==0){return '<i style="color:#666;">sin doctor asignado</i>';}
                        }, sort:'str'},
                {id:"date",     label:'Fecha', width:110,  sort:'date' },
                {id:"text",     label:'Descripci&oacute;n', align:'left', sort:'str'}]
        });













			var filters = {
                            all:true,
                                <?php
                                $pacientesarray = array();
                                $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_ID='$practica_id' ORDER BY apellidop");
                                if ($sql){
                                    $rows = mysql_num_rows($sql);
                                    while ($row = mysql_fetch_assoc($sql)){
                                        array_push($pacientesarray,$row["id"].':false');
                                    }
                                }
                                echo implode(",",$pacientesarray);
                            ?>
			};
			var filters2 = {
                            all:true,
                                <?php
                                $drsarray = array();
                                $sql = mysqli_query("SELECT * FROM users WHERE practica_ID='$practica_id' AND eliminado='' ORDER BY apellidop");
                                if ($sql){
                                    $rows = mysql_num_rows($sql);
                                    while ($row = mysql_fetch_assoc($sql)){
                                        array_push($drsarray,$row["id"].':false');
                                    }
                                }
                                echo implode(",",$drsarray);
                            ?>
			};

			var filter_inputs = document.getElementById("filters_wrapper").getElementsByTagName("select")[0];
			for (var i=0; i<filter_inputs.length; i++) {
				var filter_input = filter_inputs[i];

				// set initial input value based on filters settings
				//filter_input.value = filters[filter_input.value];

				// attach event handler to update filters object and refresh view (so filters will be applied)
				document.getElementById("filters_wrapper").getElementsByTagName("select")[0].onchange = function() {
                                        for (i in filters){
                                            filters[i] = false;
                                        }
					filters[this.value] = true;
                                        console.debug(filters);
					scheduler.updateView();
				}
			}
			var filter_inputs2 = document.getElementById("filters_wrapper2").getElementsByTagName("select")[0];
			for (var i=0; i<filter_inputs2.length; i++) {
				var filter_input2 = filter_inputs2[i];
				document.getElementById("filters_wrapper2").getElementsByTagName("select")[0].onchange = function() {
                                        for (i in filters2){
                                            filters2[i] = false;
                                        }
					filters2[this.value] = true;
                                        console.debug(filters2);
					scheduler.updateView();
				}
			}

			// here we are using single function for all filters but we can have different logic for each view
			scheduler.filter_month = scheduler.filter_day = scheduler.filter_week = scheduler.filter_timeline = scheduler.filter_grid = function(id, event) {
				// display event only if its type is set to true in filters obj
                                checkfilter = document.getElementById("filters_wrapper").getElementsByTagName("select")[0].value;
                                checkfilter2 = document.getElementById("filters_wrapper2").getElementsByTagName("select")[0].value;
				if (filters[event.section2_id] || checkfilter=="all") {
                                    if (filters2[event.section_id] || checkfilter2=="all") {
					return true;
                                    }
					return false;
				}
				// default, do not display event
				return false;
			};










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
			name:	"timeline",
			x_unit:	"minute",
			x_date:	"%H:%i",
			x_step:	30,
			x_size: 30,
			x_start: 14,
			x_length:	48,
			y_unit: elements,
			y_property:	"section_id",
			render: "tree",
			folder_events_available: true,
			dy:60,
                        folder_dy:20,
			event_dy:"full"
		});
		

		//===============
		//Data loading
		//===============
		scheduler.config.lightbox.sections=[
			{name:"paciente", height:23, type:"combo", options:pacientes , map_to:"section2_id",image_path:"codebase/imgs/", filtering: true },
			{name:"description", height:130, map_to:"text", type:"textarea" , focus:true},
			{name:"custom", height:23, type:"timeline", options:null , map_to:"section_id"}, //type should be the same as name of the tab
			{name:"color",  type:"select", options:colores , map_to:"color",image_path:"codebase/imgs/", filtering: true },
			{name:"time", height:72, type:"calendar_time", map_to:"auto"}
		];
		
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
        scheduler.setLoadMode("month");
		scheduler.load("data/events_tree_db.php");
		
		var dp = new dataProcessor("data/events_tree_db.php");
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
			//return !this.getEvent(id).readonly;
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
            //alert(ev.section_id);
            scheduler.getEvent(id).readonly = false;
            //scheduler.getEvent(id).color = ev.color;
		});
        var blockedids = new Array();
        for (var i = 0; i < elements.length; i++) {
            <?php if ($cargo=="4"){ ?>
            if (elements[i].key != <?php echo $_SESSION["userid"]; ?>) { blockedids.push(elements[i].key); }
            <?php } ?>
            if (elements[i].eliminado != "0") { blockedids.push(elements[i].key); }
        }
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


	}
	
</script>

<body onload="init();">
	<div id="scheduler_here" class="dhx_cal_container" style='width:100%;min-width:900px; height:100%;'>
		<div class="dhx_cal_navline" style="height:80px!important;">
			<div class="dhx_cal_prev_button">&nbsp;</div>
			<div class="dhx_cal_next_button">&nbsp;</div>
			<div class="dhx_cal_today_button"></div>
			<div class="dhx_cal_date"></div>
                        <div class="filters_wrapper_wrapper">
                        <span class="filters_wrapper" id="filters_wrapper">
                                <span>Mostrar citas por: Paciente:</span>
                                <select id="agendapx">
                                        <option value="all">
                                        todos los pacientes</option>
                                        <option value="">
                                        </option>
<?php
			$pacientesarray = array();
            $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE practica_ID='$practica_id' ORDER BY apellidop");
            if ($sql){
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)){
                    array_push($pacientesarray,"<option value='".$row["id"]."'>".htmlentities($row["apellidop"])." ".htmlentities($row["apellidom"]).", ".htmlentities($row["nombre"])."</option>");
                }
            }
            echo implode(",",$pacientesarray);
			?>
                                </select>
                        </span>
                        <span class="filters_wrapper2" id="filters_wrapper2">
                                <span>Doctor:</span>
                                <select id="agendapx2">
                                        <option value="all">
                                        todos los doctores</option>
                                        <option value="">
                                        </option>
<?php
			$drsarray = array();
            $sql = mysqli_query("SELECT * FROM users WHERE practica_ID='$practica_id' AND eliminado='' ORDER BY apellidop");
            if ($sql){
                $rows = mysql_num_rows($sql);
                while ($row = mysql_fetch_assoc($sql)){
                    array_push($drsarray,"<option value='".$row["id"]."'>".htmlentities($row["apellidop"])." ".htmlentities($row["apellidom"]).", ".htmlentities($row["nombre"])."</option>");
                }
            }
            echo implode(",",$drsarray);
			?>
                                </select>
                        </span>
                        </div>

			<div class="dhx_cal_tab" name="day_tab" style="right:204px;"></div>
			<div class="dhx_cal_tab" name="week_tab" style="right:140px;"></div>
			<div class="dhx_cal_tab" name="timeline_tab"></div>
			<div class="dhx_cal_tab" name="grid_tab" style="right:280px;"></div>

			<div class="dhx_cal_tab" name="month_tab" style="right:76px;"></div>
		</div>
		<div class="dhx_cal_header">
		</div>
		<div class="dhx_cal_data">
		</div>		
	</div>
</body>