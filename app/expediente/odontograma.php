<?php
defined('_JEXEC') or die;

function checar($cual){
    global $$cual;
    echo (isset($$cual)?'style="display:block;opacity:1;filter:alpha(opacity=100);" ':'');
}
    $odontograma=array();
if ($_GET["id"]<>""){
    $id = $_GET["id"];
    define("_CONS",true);
    include("db.php");
    $sql = mysqli_query("SELECT * FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    if ($sql){
        $sql = mysqli_query("SELECT * FROM ospos_expedientes WHERE id='$id' AND practica_id='$practica_id'");
        if (mysql_num_rows($sql)>0){
            $row = mysql_fetch_assoc($sql);
            $odontograma = explode(",",rtrim($row["odontograma"],","));

        }
    }

}

?>
<script type="text/javascript">
    var pintura = 'caries';
    var arrnotas = new Array();
    <?php
    if ($odontograma!==null){
                foreach ($odontograma as $k=>$v){
                if(substr($v,0,1)=="n"){
                    $vtemp = substr($v,0,6);
                    $$vtemp = substr($v,7);
                    echo "arrnotas['".substr($vtemp,1,2)."'] = unescape('".$$vtemp."');
                        ";
                }else{
                    $$v = $v;
                }
            }
    }
    ?>
$(document).ready(function() {
    

    
    toothinfoisshown=0;
    $('.toggletoothinfo').click(function(){
        if (toothinfoisshown==1){
            $('#toothinfo').animate({ left:"803px",queue:false,top:"90px",width:"100px",height:"30px"}).hide(500);
            toothinfoisshown=0;
        } else {
            $('#toothinfo').animate({ left:"600px",queue:false,top:"300px",width:"250px",height:"300px"}).show(500);
            toothinfoisshown=1;
        }
        return false;
    });
    var whichtooth ="";
    $('.tooth').mouseenter(function(){
        whichtooth = this.id;
        if(pintura=='restauraciones'){
            $('.toverlay').attr('usemap','#'+whichtooth+'caries');
        }else if(pintura=='notas'){
            $('.toverlay').attr('usemap','#'+whichtooth+'ausencias');
        }else{
            $('.toverlay').attr('usemap','#'+whichtooth+pintura);
        }
        
        if (toothinfoisshown==1){
            var notes = (typeof arrnotas[whichtooth.substr(1,2)]=== 'undefined')?'':arrnotas[whichtooth.substr(1,2)];
            $('#toothinfo').html("<b><u>Diente "+whichtooth.substr(1,1)+"."+whichtooth.substr(2,1)+"</u></b><br/>\n"+
                //"Caries:<br/>\n"+
//"Rest.:<br/>\n"+
//"Cor.:<br/>\n"+
//"Aus.:<br/>\n"+
"<b>Notas:</b><br/><textarea cols='15' rows='5'>"+notes+"</textarea>");
            
            $("#"+whichtooth+" img[style]").each(function(index) {
                var thisclass = $(this).attr('class');
                if((thisclass=="caries" || 
                        thisclass=="restauraciones" || 
                        thisclass=="coronas" || 
                        thisclass=="ausencias" || 
                        thisclass=="notas") && $(this).css('opacity')=="1"){
                    //$("#toothinfo").append($(this).attr('id')+"<br/>");
                }
            });
            if (whichtooth.substr(1,1)=="1" || whichtooth.substr(1,1)=="4" || whichtooth.substr(1,1)=="5" || whichtooth.substr(1,1)=="8"){
                $("#toothinfo").animate({left:"500px",queue:false},100);
            } else {
                
                $("#toothinfo").animate({left:"100px",queue:false},100);
            }
        }
    });
    $('.tooth').mouseleave(function(){
        whichtooth = "";
        $('.toverlay').attr('usemap','');
        $('#toothinfo').html(whichtooth);
    });
    
    $('#menupinturas .pinturas').click(function(){
        $('.isSelected').removeClass('isSelected').removeClass('btn-info').addClass('btn-primary');
        $(this).addClass('isSelected').addClass('btn-info').removeClass('btn-primary');
        subthis = "#sub"+this.id;
        $('#menupinturas '+subthis+' button').removeClass('isSubSelected').removeClass('btn-info').first().addClass('isSubSelected').addClass('btn-info');
        $('#menupinturas .submenupinturas').slideUp(200);
        $(subthis).slideDown(200);
    });
    $('#menupinturas .subpinturas').click(function(){
        $('.isSubSelected').removeClass('isSubSelected').removeClass('btn-info').addClass('btn-primary');
        $(this).addClass('isSubSelected').addClass('btn-info').removeClass('btn-primary');
    });
    
    $('#caries').click(function(){
        pintura = 'caries';
        $('.toverlay').attr('usemap','#'+whichtooth+'caries');
    });
    $('#coronas').click(function(){
        pintura = 'coronas';
        $('.toverlay').attr('usemap','#'+whichtooth+'corona');
    });
    $('#restauraciones').click(function(){
        pintura = 'restauraciones';
        $('.toverlay').attr('usemap','#'+whichtooth+'caries');
    });
    $('#ausencias').click(function(){
        pintura = 'ausencias';
        $('.toverlay').attr('usemap','#'+whichtooth+'ausencias');
    });
    $('#notas').click(function(){
        pintura = 'notas';
        $('.toverlay').attr('usemap','#'+whichtooth+'ausencias');
    });

    
    $('area.tmap').bind('click',function(){
        el = this.id.substr(1);
        switch(pintura){
            case 'caries':          el = "#c"+el;break;
            case 'coronas':         el = "#k"+el;break;
            case 'restauraciones':  el = "#r"+el;break;
            case 'ausencias':       el = "#a"+el;break;
            case 'notas':           el = "#n"+el;break;
            default: break;
        }
        function opacity0(whichtooth,cuales){
            var cualesarr = cuales.split(",");
            for (var key in cualesarr){
                $('#'+whichtooth+' .'+cualesarr[key]).css('opacity','0').css('filter','alpha(opacity=0)');
                //alert(cualesarr[key]);
            }
        }
        if(!($(el).css('opacity')=='1'||$(el).css('filter')=='alpha(opacity=100)')){
            $(el).css('opacity','1');
            $(el).css('filter','alpha(opacity=100)');
            $(el).css('display','block');
            switch(pintura){
                case 'caries':
                    opacity0(whichtooth,"coronas,ausencias");
                    /*$('#'+whichtooth+' .coronas').css('opacity','0').css('filter','alpha(opacity=0)');
                    $('#'+whichtooth+' .ausencias').css('opacity','0').css('filter','alpha(opacity=0)');*/break;
                case 'coronas':
                    opacity0(whichtooth,"caries,restauraciones,ausencias");break;
                case 'restauraciones':
                    opacity0(whichtooth,"coronas,ausencias");break;
                case 'ausencias':
                    opacity0(whichtooth,"caries,restauraciones,coronas");break;
                case 'notas':
                    var notas = encodeURI(prompt("Anotación para diente "+el.substr(2,2),""));
                    if (notas!="null" && notas!=""){
                        //opacity0(whichtooth,"caries,restauraciones,coronas");
                        $(el).prop("notas",notas);
                        arrnotas[whichtooth.substring(1)]=notas;
                      //  alert(whichtooth.substring(1));
                    }else{
                        $(el).css('opacity','0');
                        $(el).css('filter','alpha(opacity=0)');
                        $(el).css('display','none');
                    }
                    break;
            }
        }else{
            $(el).css('opacity','0').css('filter','alpha(opacity=0)');
        }
        updateodontograma();
    });
    $('area.tmap').mouseover(function(){
        el = this.id.substr(1);
        if(pintura=='coronas'){
            el = "#k"+el;
            $('#'+whichtooth+' .cariesdiv').hide();
            $('#'+whichtooth+' .restauracionesdiv').hide();
            $('#'+whichtooth+' .ausenciasdiv').hide();
        }
        if(pintura=='caries'){
            el = "#c"+el;
            $('#'+whichtooth+' .coronasdiv').hide();
            $('#'+whichtooth+' .ausenciasdiv').hide();
        }
        if(pintura=='restauraciones'){
            el = "#r"+el;
            $('#'+whichtooth+' .coronasdiv').hide();
            $('#'+whichtooth+' .ausenciasdiv').hide();
        }
        if(pintura=='ausencias'){
            el = "#a"+el;
            $('#'+whichtooth+' .cariesdiv').hide();
            $('#'+whichtooth+' .restauracionesdiv').hide();
            $('#'+whichtooth+' .coronasdiv').hide();
        }
        if(pintura=='notas'){
            el = "#n"+el;
            /*$('#'+whichtooth+' .cariesdiv').hide();
            $('#'+whichtooth+' .restauracionesdiv').hide();
            $('#'+whichtooth+' .coronasdiv').hide();*/
        }
        if(!($(el).css('opacity')==1||$(el).css('filter')=='alpha(opacity=100)')){
            $(el).show().animate({
                opacity: 0.5
            },100);
        }
    });
    $('area.tmap').mouseout(function(){
        el = this.id.substr(1);
        if(pintura=='coronas'){
            el = "#k"+el;
            $('#'+whichtooth+' .cariesdiv').show();
            $('#'+whichtooth+' .restauracionesdiv').show();
            $('#'+whichtooth+' .ausenciasdiv').show();
        }
        if(pintura=='caries'){
            el = "#c"+el;
            $('#'+whichtooth+' .coronasdiv').show();
            $('#'+whichtooth+' .restauracionesdiv').show();
            $('#'+whichtooth+' .ausenciasdiv').show();
        }
        if(pintura=='restauraciones'){
            el = "#r"+el;
            $('#'+whichtooth+' .coronasdiv').show();
            $('#'+whichtooth+' .ausenciasdiv').show();
        }
        if(pintura=='ausencias'){
            el = "#a"+el;
            $('#'+whichtooth+' .cariesdiv').show();
            $('#'+whichtooth+' .restauracionesdiv').show();
            $('#'+whichtooth+' .coronasdiv').show();
        }
        if(pintura=='notas'){
            el = "#n"+el;
            /*$('#'+whichtooth+' .cariesdiv').show();
            $('#'+whichtooth+' .restauracionesdiv').show();
            $('#'+whichtooth+' .coronasdiv').show();*/
        }
        if(!($(el).css('opacity')==1||$(el).css('filter')=='alpha(opacity=100)')){
            $(el).fadeOut(100);
        }
    });
});

function infantil(){
    $("#odonto_adulto").hide();
    $("#odonto_infantil").show();
}
function normal(){
        $("#odonto_adulto").show();
        $("#odonto_infantil").hide();
    }

</script>
<table style="width: 100%;">
<tr><td>
<div  style="height: 35px;">
    <a href="javascript:infantil();" class=" btn ">Infantil</a> |
    <a href="javascript:normal();"  class=" btn">Adulto</a>
</div>
    <div id="menupinturas" style="height: 55px;">
    Marcar:
    <!--<div class="btn-group">
        <button class="btn" id="caries">Caries</button>
        <button class="btn dropdown-toggle" data-toggle="dropdown"><span class="caret"></span></button>
        <ul class="dropdown-menu">
        </ul>
    </div>
    -->
    <button onclick="javascript:return false;" id="caries" class="pinturas btn btn-mini btn-info isSelected">Caries</button> | 
    <button onclick="javascript:return false;" id="restauraciones" class="pinturas btn btn-mini btn-primary">Restauraciones</button> | 
    <button onclick="javascript:return false;" id="coronas" class="pinturas btn btn-mini btn-primary">Coronas</button> | 
    <button onclick="javascript:return false;" id="ausencias" class="pinturas btn btn-mini btn-primary">Ausencias</button> | 
    <button onclick="javascript:return false;" id="notas" class="pinturas btn btn-mini btn-primary">Anotaciones</button>
    <br />
    <div id="subcaries" class="submenupinturas">
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-info isSubSelected">Grado I</button> | 
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-primary">Grado II</button> | 
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-primary">Grado III</button>
    </div>
    <div id="subrestauraciones" class="submenupinturas" style="display: none;">
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-info isSubSelected">Resina</button> | 
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-primary">Amalgama</button> | 
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-primary">Incrustaci&oacute;n</button> | 
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-primary">Ion&oacute;mero</button>
    </div>
    <div id="subcoronas" class="submenupinturas" style="display: none;">
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-info isSubSelected">Metal-porcelana</button> | 
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-primary">Metal</button> | 
        <button onclick="javascript:return false;" class="subpinturas btn btn-mini btn-primary">Zirconia</button>
    </div>

</div>
</td><td>
<div><a href="#" class='toggletoothinfo' >Ocultar/mostrar ventana de informaci&oacute;n</a></div>
</td></tr>
</table>

<div id="odontograma">
<div id="odonto_adulto">
<div style="border-bottom: 2px solid #ffffff; text-align:center;color: #ffffff; font-family: sans-serif; font-weight: bolder; width:100%;">
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 53px;">1.8</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;">1.7</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;">1.6</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">1.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">1.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">1.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">1.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">1.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">2.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">2.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">2.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">2.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">2.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;">2.6</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;">2.7</div>
    <div style="padding-top:7px; display:inline-block; width: 53px;">2.8</div>
</div>



<div id="t18" class="tooth" style="left:20px;top:50px;">

    <map id="t18caries" class="tmap" name="t18caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m18D" shape="poly" alt="D" coords="6,101,12,105,13,122,8,129,2,118,1,105" />
        <area class="tmap" id="m18O" shape="poly" alt="O" coords="17,97,36,98,38,112,36,126,31,132,17,132,13,122,12,102" />
        <area class="tmap" id="m18M" shape="poly" alt="M" coords="40,101,46,100,46,113,42,131,35,127,38,113,38,105" />
        <area class="tmap" id="m18V" shape="poly" alt="V" coords="16,68,27,65,33,72,28,80,29,87,22,83,15,87,17,78" />
        <area class="tmap" id="m18P" shape="poly" alt="P" coords="9,149,7,151,9,164,12,168,19,168,17,155,23,154,28,156,31,153,37,153,39,157,43,157,46,152,38,145,37,153,31,153,27,148,19,148,17,143,13,146" />
        <area class="tmap" id="m18PC" shape="poly" alt="PC" coords="7,175,14,178,22,175,30,175,33,178,39,176,41,172,35,173,25,171,14,174,5,172" />
        <area class="tmap" id="m18VC" shape="poly" alt="VC" coords="8,55,4,61,45,63,42,55,28,54,23,51,16,56" />
    </map>
    <map id="t18corona" name="t18coronas">
        <area class="tmap" id="m18cor" shape="poly" alt="" coords="9,57,22,56,44,59,47,75,47,157,41,176,34,180,18,180,8,177,2,160,3,80,6,69" />
    </map>
    <map id="t18ausencias" name="t18ausencias">
        <area class="tmap" id="m18aus" shape="rect" alt="" coords="0,0,47,234" />
    </map>

    <img src="expediente/odontograma/za.png" id="t18whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 52px; height: 239px;" />
    <img src="expediente/odontograma/za.png" class="toverlay" usemap="#t18caries" style="width: 52px; height: 239px;" />
    <?php
    function creardiente($t,$a,$b,$c,$d,$e,$f,$g,$h,$i,$j,$k,$l,$m,$n,$o,$p){
     ?>
    <div class="cariesdiv">
        <img src="expediente/odontograma/<?php echo $a; ?>.png" id="c<?php echo $t; ?>D" class="caries" <?php checar("c".$t."D"); ?>/>
        <img src="expediente/odontograma/<?php echo $b; ?>.png" id="c<?php echo $t; ?>O" class="caries" <?php checar("c".$t."O"); ?>/>
        <img src="expediente/odontograma/<?php echo $c; ?>.png" id="c<?php echo $t; ?>M" class="caries" <?php checar("c".$t."M"); ?>/>
        <img src="expediente/odontograma/<?php echo $d; ?>.png" id="c<?php echo $t; ?>V" class="caries" <?php checar("c".$t."V"); ?>/>
        <img src="expediente/odontograma/<?php echo $e; ?>.png" id="c<?php echo $t; ?>P" class="caries" <?php checar("c".$t."P"); ?>/>
        <img src="expediente/odontograma/<?php echo $f; ?>.png" id="c<?php echo $t; ?>VC" class="caries" <?php checar("c".$t."VC"); ?>/>
        <img src="expediente/odontograma/<?php echo $g; ?>.png" id="c<?php echo $t; ?>PC" class="caries" <?php checar("c".$t."PC"); ?>/>
    </div>
    <div class="restauracionesdiv">
        <img src="expediente/odontograma/<?php echo $h; ?>.png" id="r<?php echo $t; ?>D" class="restauraciones" <?php checar("r".$t."D"); ?>/>
        <img src="expediente/odontograma/<?php echo $i; ?>.png" id="r<?php echo $t; ?>O" class="restauraciones" <?php checar("r".$t."O"); ?>/>
        <img src="expediente/odontograma/<?php echo $j; ?>.png" id="r<?php echo $t; ?>M" class="restauraciones" <?php checar("r".$t."M"); ?>/>
        <img src="expediente/odontograma/<?php echo $k; ?>.png" id="r<?php echo $t; ?>V" class="restauraciones" <?php checar("r".$t."V"); ?>/>
        <img src="expediente/odontograma/<?php echo $l; ?>.png" id="r<?php echo $t; ?>P" class="restauraciones" <?php checar("r".$t."P"); ?>/>
        <img src="expediente/odontograma/<?php echo $m; ?>.png" id="r<?php echo $t; ?>VC" class="restauraciones" <?php checar("r".$t."VC"); ?>/>
        <img src="expediente/odontograma/<?php echo $n; ?>.png" id="r<?php echo $t; ?>PC" class="restauraciones" <?php checar("r".$t."PC"); ?>/>
    </div>
    <div class="coronasdiv">
        <img src="expediente/odontograma/<?php echo $o; ?>.png" id="k<?php echo $t; ?>cor" class="coronas" <?php checar("k".$t."cor"); ?>/>
    </div>
    <div class="ausenciasdiv">
        <img src="expediente/odontograma/<?php echo $p; ?>.png" id="a<?php echo $t; ?>aus" class="ausencias" <?php checar("a".$t."aus"); ?>/>
    </div>
    <div class="notasdiv">
        <img src="expediente/odontograma/notes.png" id="n<?php echo $t; ?>aus" class="notas" <?php checar("n".$t."aus"); ?>/>
    </div>
    <script type="text/javascript">
        $("#n<?php echo $t; ?>aus").prop("notas",arrnotas['<?php echo $t; ?>']);
    </script>
    <?php
    }
    
    creardiente("18","zb","zc","zd","ze","zf","zg","zh","zi","zj","zk","zl","zm","zn","zo","zp","gj1");
    ?>

</div>


<div id="t17" class="tooth" style="left:78px;top:35px;">
    <map id="t17caries" class="tmap" name="t17caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m17D" shape="poly" alt="D" coords="7,112,12,118,13,147,8,150,4,143,3,119" />
        <area class="tmap" id="m17O" shape="poly" alt="O" coords="7,124,16,126,20,123,17,113,23,110,33,113,30,124,36,126,40,119,42,123,40,136,36,135,31,135,30,143,23,142,24,142,23,148,16,145,12,139,6,140" />
        <area class="tmap" id="m17M" shape="poly" alt="M" coords="47,112,41,117,38,143,43,150,46,140,50,117" />
        <area class="tmap" id="m17V" shape="poly" alt="V" coords="19,96,19,89,14,82,21,77,32,79,35,88,28,90,28,98,24,95" />
        <area class="tmap" id="m17P" shape="poly" alt="P" coords="11,160,14,176,33,175,32,164,22,158" />
        <area class="tmap" id="m17VC" shape="poly" alt="VC" coords="6,65,24,66,26,63,32,67,44,66,46,73,18,71,2,72" />
        <area class="tmap" id="m17PC" shape="poly" alt="PC" coords="4,187,8,193,22,190,38,192,44,188,46,182" />
    </map>
    <map id="t17corona" name="t17coronas">
        <area class="tmap" id="m17cor" shape="poly" alt="" coords="7,65,24,66,26,63,32,67,44,66,49,92,44,103,50,115,43,150,50,166,46,189,37,192,21,191,7,194,0,177,2,165,8,160,7,150,2,143,1,119,11,107,9,97,1,89,0,71" />
    </map>
    <map id="t17ausencias" name="t17ausencias">
        <area class="tmap" id="m17aus" shape="rect" alt="" coords="0,0,51,258" />
    </map>
    
    <img src="expediente/odontograma/zq.png" id="t17whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 263px;" />
    <img src="expediente/odontograma/zq.png" class="toverlay" usemap="#t17caries" style="width: 56px; height: 263px;" />
    
    <?php creardiente("17","zr","zs","zt","zu","zv","zw","zx","zy","zz","ya","yb","yc","yd","ye","yf","gj1"); ?>

</div>


<div id="t16" class="tooth" style="left:140px;top:32px;">
    <map id="t16caries" class="tmap" name="t16caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m16D" shape="poly" alt="D" coords="12,122,15,126,14,154,13,163,8,154,7,129" />
        <area class="tmap" id="m16O" shape="poly" alt="O" coords="12,131,17,133,23,137,30,134,29,120,33,118,38,122,38,134,45,134,52,127,54,132,52,147,47,143,39,143,40,150,35,151,29,145,30,156,24,158,18,149,13,150" />
        <area class="tmap" id="m16M" shape="poly" alt="M" coords="54,116,51,120,51,153,55,158,57,145,58,123,58,115" />
        <area class="tmap" id="m16V" shape="poly" alt="V" coords="28,104,28,97,24,90,28,86,38,87,42,92,38,96,37,105,32,101" />
        <area class="tmap" id="m16P" shape="poly" alt="P" coords="21,169,24,177,26,192,31,193,32,189,32,183,37,179,40,177,51,179,51,174,40,171,31,175,29,170,26,172" />
        <area class="tmap" id="m16VC" shape="poly" alt="VC" coords="12,71,10,79,18,76,33,76,54,76,52,69,37,69,32,66,26,71" />
        <area class="tmap" id="m16PC" shape="poly" alt="PC" coords="12,198,15,203,22,201,31,204,43,201,53,202,56,196,43,195,33,198,20,196" />
    </map>
    <map id="t16corona" name="t16coronas">
        <area class="tmap" id="m16cor" shape="poly" alt="" coords="12,71,5,90,7,99,13,104,14,119,8,127,8,151,14,164,17,171,8,180,8,190,14,203,23,201,32,204,44,201,53,202,59,185,58,176,51,171,51,163,55,159,59,120,53,111,52,104,59,96,58,86,53,69,38,69,32,66,27,70" />
    </map>
    <map id="t16ausencias" name="t16ausencias">
        <area class="tmap" id="m16aus" shape="rect" alt="" coords="0,0,59,273" />
    </map>
    
    <img src="expediente/odontograma/yg.png" id="t16whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 64px; height: 278px;" />
    <img src="expediente/odontograma/yg.png" class="toverlay" usemap="#t16caries" style="width: 64px; height: 278px;" />
    
    <?php creardiente("16","yh","yi","yj","yk","yl","ym","yn","yo","yp","yq","yr","ys","yt","yu","yv","gj1"); ?>
    
</div>


<div id="t15" class="tooth" style="left:210px;top:40px;">
    <map id="t15caries" class="tmap" name="t15caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m15D" shape="poly" alt="D" coords="1,109,5,112,5,120,6,128,9,134,7,138,2,132,0,124,0,112" />
        <area class="tmap" id="m15O" shape="poly" alt="O" coords="7,113,10,114,12,118,19,119,24,114,27,114,27,119,25,124,27,129,24,131,19,127,12,126,10,132,6,130,5,127,8,122,4,116" />
        <area class="tmap" id="m15M" shape="poly" alt="M" coords="30,110,26,113,27,120,26,127,24,134,26,138,30,130,32,122,32,113" />
        <area class="tmap" id="m15V" shape="poly" alt="V" coords="11,76,22,77,26,86,21,94,10,94,7,84" />
        <area class="tmap" id="m15P" shape="poly" alt="P" coords="12,154,22,154,27,161,22,169,12,168,7,161" />
        <area class="tmap" id="m15VC" shape="poly" alt="VC" coords="5,74,10,75,14,70,21,71,24,77,29,76,27,67,18,64,9,67" />
        <area class="tmap" id="m15PC" shape="poly" alt="PC" coords="4,166,10,175,19,177,26,175,31,166,25,166,22,171,17,172,11,169,9,165" />
    </map>
    <map id="t15corona" name="t15coronas">
        <area class="tmap" id="m15cor" shape="poly" alt="" coords="0,92,1,80,10,67,19,64,29,71,32,91,31,161,28,173,21,178,12,178,4,169,1,151" />
    </map>
    <map id="t15ausencias" name="t15ausencias">
        <area class="tmap" id="m15aus" shape="rect" alt="" coords="0,0,34,246" />
    </map>
    
    <img src="expediente/odontograma/aw.png" id="t15whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 35px; height: 247px;" />
    <img src="expediente/odontograma/aw.png" class="toverlay" usemap="#t15caries" style="width: 35px; height: 247px;" />
    
    <?php creardiente("15","ax","az","bb","bd","bf","bh","bj","ay","ba","bc","be","bg","bi","bk","bl","gj1"); ?>
    
</div>


<div id="t14" class="tooth" style="left:255px;top:40px;">
    <map id="t14caries" class="tmap" name="t14caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m14D" shape="poly" alt="D" coords="4,111,8,115,5,122,9,135,11,138,9,142,3,134,1,118" />
        <area class="tmap" id="m14O" shape="poly" alt="O" coords="6,117,10,117,12,124,22,124,29,118,31,122,28,135,24,134,24,130,11,130,10,135,6,132,6,126" />
        <area class="tmap" id="m14M" shape="poly" alt="M" coords="31,111,28,115,31,120,27,137,32,143,33,131,36,117" />
        <area class="tmap" id="m14V" shape="poly" alt="V" coords="14,77,24,77,28,85,23,94,13,94,9,84" />
        <area class="tmap" id="m14P" shape="poly" alt="P" coords="13,161,25,160,27,168,23,174,14,173,10,166" />
        <area class="tmap" id="m14VC" shape="poly" alt="VC" coords="5,74,8,78,14,69,19,68,25,71,28,77,32,72,27,66,16,63,8,69" />
        <area class="tmap" id="m14PC" shape="poly" alt="PC" coords="7,173,10,171,16,177,22,177,29,172,32,172,31,178,24,183,12,181" />
    </map>
    <map id="t14corona" name="t14coronas">
        <area class="tmap" id="m14cor" shape="poly" alt="" coords="2,96,5,73,15,64,26,65,31,74,34,93,34,167,28,179,21,183,9,179,3,157" />
    </map>
    <map id="t14ausencias" name="t14ausencias">
        <area class="tmap" id="m14aus" shape="rect" alt="" coords="0,0,37,248" />
    </map>
    
    <img src="expediente/odontograma/bm.png" id="t14whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 38px; height: 249px;" />
    <img src="expediente/odontograma/bm.png" class="toverlay" usemap="#t14caries" style="width: 38px; height: 249px;" />
    
    <?php creardiente("14","bn","bp","br","bt","bv","bx","bz","bo","bq","bs","bu","bw","by","ca","cb","gj1"); ?>
    
</div>


<div id="t13" class="tooth" style="left:303px;top:32px;">
    <map id="t13caries" class="tmap" name="t13caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m13D" shape="poly" alt="D" coords="6,95,11,103,8,116,5,119,5,144,10,156,12,170,9,174,1,160,2,108"  />
        <area class="tmap" id="m13O" shape="poly" alt="O" coords="13,121,18,117,29,117,35,125,35,139,29,146,18,146,13,140,12,131"  />
        <area class="tmap" id="m13M" shape="poly" alt="M" coords="41,96,36,102,39,114,42,122,42,142,39,151,36,170,39,178,46,155,45,112"  />
        <area class="tmap" id="m13V" shape="poly" alt="V" coords="19,95,29,94,34,103,29,112,17,112,14,101"  />
        <area class="tmap" id="m13P" shape="poly" alt="P" coords="8,151,15,156,21,144,32,145,35,152,40,159,34,173,28,172,19,178,8,164,6,154"  />
        <area class="tmap" id="m13VC" shape="poly" alt="VC" coords="10,87,13,90,19,84,24,82,31,85,38,88,34,80,26,76,15,79"  />
        <area class="tmap" id="m13PC" shape="poly" alt="PC" coords="11,179,16,187,24,190,32,188,39,179,33,177,30,183,22,183,15,176"  />
    </map>
    <map id="t13corona" name="t13coronas">
        <area class="tmap" id="m13cor" shape="poly" alt="" coords="1,106,11,84,20,77,31,77,37,85,45,116,45,159,39,183,27,189,16,187,10,179,1,158,2,127"  />
    </map>
    <map id="t13ausencias" name="t13ausencias">
        <area class="tmap" id="m13aus" shape="rect" alt="" coords="0,0,48,265" />
    </map>
    
    <img src="expediente/odontograma/cc.png" id="t13whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 49px; height: 266px;" />
    <img src="expediente/odontograma/cc.png" class="toverlay" usemap="#t13caries" style="width: 49px; height: 266px;" />
    
    <?php creardiente("13","cd","cf","ch","cj","cl","cn","cp","ce","cg","ci","ck","cm","co","cq","cr","gj1"); ?>
    
</div>


<div id="t12" class="tooth" style="left:362px;top:57px;">
    <map id="t12caries" class="tmap" name="t12caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m12D" shape="poly" alt="D" coords="5,74,9,79,7,91,8,99,5,114,7,127,10,137,7,144,3,134,2,87" />
        <area class="tmap" id="m12O" shape="poly" alt="O" coords="9,104,11,99,25,99,28,106,28,114,22,118,9,117,8,107" />
        <area class="tmap" id="m12M" shape="poly" alt="M" coords="29,73,25,79,27,89,28,113,28,134,31,142,33,141,34,116,33,85" />
        <area class="tmap" id="m12V" shape="poly" alt="V" coords="13,79,21,79,25,87,21,94,11,94,9,85" />
        <area class="tmap" id="m12P" shape="poly" alt="P" coords="6,121,9,121,13,130,19,133,24,127,26,119,29,120,29,135,23,147,12,141,6,129" />
        <area class="tmap" id="m12VC" shape="poly" alt="VC" coords="6,71,11,70,14,65,21,65,26,70,31,71,25,61,17,59,10,63"  />
        <area class="tmap" id="m12PC" shape="poly" alt="PC" coords="8,144,12,144,18,149,23,150,28,145,32,145,32,150,26,155,18,155,11,150" />
    </map>
    <map id="t12corona" name="t12coronas">
        <area class="tmap" id="m12cor" shape="poly" alt="" coords="2,79,8,66,19,60,27,64,31,74,33,95,33,125,32,146,29,152,24,155,14,153,5,140,1,125"  />
    </map>
    <map id="t12ausencias" name="t12ausencias">
        <area class="tmap" id="m12aus" shape="rect" alt="" coords="0,0,36,216" />
    </map>
    
    <img src="expediente/odontograma/cs.png" id="t12whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 37px; height: 217px;" />
    <img src="expediente/odontograma/cs.png" class="toverlay" usemap="#t12caries" style="width: 37px; height: 217px;" />
    
    <?php creardiente("12","ct","cv","cx","cz","db","dd","df","cu","cw","cy","da","dc","de","dg","dh","gj1"); ?>
    
</div>


<div id="t11" class="tooth" style="left:409px;top:50px;">
    <map id="t11caries" class="tmap" name="t11caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m11D" shape="poly" alt="D" coords="6,85,10,90,8,104,8,119,9,137,11,145,10,152,2,137,1,98" />
        <area class="tmap" id="m11O" shape="poly" alt="O" coords="11,111,16,105,32,105,35,115,34,122,17,125,10,119" />
        <area class="tmap" id="m11M" shape="poly" alt="M" coords="37,83,33,89,35,101,36,113,37,130,34,143,39,149,41,135,40,99" />
        <area class="tmap" id="m11V" shape="poly" alt="V" coords="16,84,28,84,32,92,28,101,14,101,11,92" />
        <area class="tmap" id="m11P" shape="poly" alt="P" coords="8,127,15,135,19,139,29,139,33,124,38,125,35,146,32,151,17,152,10,143,6,130" />
        <area class="tmap" id="m11VC" shape="poly" alt="VC" coords="9,79,14,78,19,72,28,72,33,76,38,78,36,70,29,66,20,66,13,70" />
        <area class="tmap" id="m11PC" shape="poly" alt="PC" coords="9,150,15,151,21,157,27,158,32,156,35,152,39,151,38,157,32,164,24,165,16,160,12,155" />
    </map>
    <map id="t11corona" name="t11coronas">
        <area class="tmap" id="m11cor" shape="poly" alt="" coords="1,98,10,74,19,66,32,67,38,76,41,106,42,140,37,157,31,164,20,163,8,149,1,127" />
    </map>
    <map id="t11ausencias" name="t11ausencias">
        <area class="tmap" id="m11aus" shape="rect" alt="" coords="0,0,44,230" />
    </map>
    
    <img src="expediente/odontograma/di.png" id="t11whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 45px; height: 231px;" />
    <img src="expediente/odontograma/di.png" class="toverlay" usemap="#t11caries" style="width: 45px; height: 231px;" />
    
    <?php creardiente("11","dj","dl","dn","dp","dr","dt","dv","dk","dm","do","dq","ds","du","dw","dx","gj1"); ?>
    
</div>


<div id="t21" class="tooth" style="left:464px;top:50px;">
    <map id="t21caries" class="tmap" name="t21caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m21D" shape="poly" alt="D" coords="39,85,35,90,37,104,37,119,36,137,34,145,35,152,43,137,44,98" />
        <area class="tmap" id="m21O" shape="poly" alt="O" coords="34,111,29,105,13,105,10,115,11,122,28,125,35,119" />
        <area class="tmap" id="m21M" shape="poly" alt="M" coords="8,83,12,89,10,101,9,113,8,130,11,143,6,149,4,135,5,99" />
        <area class="tmap" id="m21V" shape="poly" alt="V" coords="29,84,17,84,13,92,17,101,31,101,34,92" />
        <area class="tmap" id="m21P" shape="poly" alt="P" coords="37,127,30,135,26,139,16,139,12,124,7,125,10,146,13,151,28,152,35,143,39,130" />
        <area class="tmap" id="m21VC" shape="poly" alt="VC" coords="36,79,31,78,26,72,17,72,12,76,7,78,9,70,16,66,25,66,32,70" />
        <area class="tmap" id="m21PC" shape="poly" alt="PC" coords="36,150,30,151,24,157,18,158,13,156,10,152,6,151,7,157,13,164,21,165,29,160,33,155" />
    </map>
    <map id="t21corona" name="t21coronas">
        <area class="tmap" id="m21cor" shape="poly" alt="" coords="44,98,35,74,26,66,13,67,7,76,4,106,3,140,8,157,14,164,25,163,37,149,44,127" />
    </map>
    <map id="t21ausencias" name="t21ausencias">
        <area class="tmap" id="m21aus" shape="rect" alt="" coords="0,0,44,230" />
    </map>
    
    <img src="expediente/odontograma/dy.png" id="t21whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 45px; height: 231px;" />
    <img src="expediente/odontograma/dy.png" class="toverlay" usemap="#t21caries" style="width: 45px; height: 231px;" />
    
    <?php creardiente("21","dz","eb","ed","ef","eh","ej","el","ea","ec","ee","eg","ei","ek","em","en","gj1"); ?>
    
</div>


<div id="t22" class="tooth" style="left:511px;top:57px;">
    <map id="t22caries" class="tmap" name="t22caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m22D" shape="poly" alt="D" coords="32,74,28,79,30,91,29,99,32,114,30,127,27,137,30,144,34,134,35,87" />
        <area class="tmap" id="m22O" shape="poly" alt="O" coords="28,104,26,99,12,99,9,106,9,114,15,118,28,117,29,107" />
        <area class="tmap" id="m22M" shape="poly" alt="M" coords="8,73,12,79,10,89,9,113,9,134,6,142,4,141,3,116,4,85" />
        <area class="tmap" id="m22V" shape="poly" alt="V" coords="24,79,16,79,12,87,16,94,26,94,28,85" />
        <area class="tmap" id="m22P" shape="poly" alt="P" coords="31,121,28,121,24,130,18,133,13,127,11,119,8,120,8,135,14,147,25,141,31,129" />
        <area class="tmap" id="m22VC" shape="poly" alt="VC" coords="31,71,26,70,23,65,16,65,11,70,6,71,12,61,20,59,27,63"  />
        <area class="tmap" id="m22PC" shape="poly" alt="PC" coords="29,144,25,144,19,149,14,150,9,145,5,145,5,150,11,155,19,155,26,150" />
    </map>
    <map id="t22corona" name="t22coronas">
        <area class="tmap" id="m22cor" shape="poly" alt="" coords="35,79,29,66,18,60,10,64,6,74,4,95,4,125,5,146,8,152,13,155,23,153,32,140,36,125"  />
    </map>
    <map id="t22ausencias" name="t22ausencias">
        <area class="tmap" id="m22aus" shape="rect" alt="" coords="0,0,36,216" />
    </map>
    
    <img src="expediente/odontograma/eo.png" id="t22whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 37px; height: 217px;" />
    <img src="expediente/odontograma/eo.png" class="toverlay" usemap="#t22caries" style="width: 37px; height: 217px;" />
    
    <?php creardiente("22","ep","er","et","ev","ex","ez","fb","eq","es","eu","ew","ey","fa","fc","fd","gj1"); ?>
    
</div>


<div id="t23" class="tooth" style="left:558px;top:32px;">
    <map id="t23caries" class="tmap" name="t23caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m23D" shape="poly" alt="D" coords="43,95,38,103,41,116,44,119,44,144,39,156,37,170,40,174,48,160,47,108" />
        <area class="tmap" id="m23O" shape="poly" alt="O" coords="36,121,31,117,20,117,14,125,14,139,20,146,31,146,36,140,37,131" />
        <area class="tmap" id="m23M" shape="poly" alt="M" coords="8,96,13,102,10,114,7,122,7,142,10,151,13,170,10,178,3,155,4,112" />
        <area class="tmap" id="m23V" shape="poly" alt="V" coords="30,95,20,94,15,103,20,112,32,112,35,101" />
        <area class="tmap" id="m23P" shape="poly" alt="P" coords="41,151,34,156,28,144,17,145,14,152,9,159,15,173,21,172,30,178,41,164,43,154" />
        <area class="tmap" id="m23VC" shape="poly" alt="VC" coords="39,87,36,90,30,84,25,82,18,85,11,88,15,80,23,76,34,79" />
        <area class="tmap" id="m23PC" shape="poly" alt="PC" coords="38,179,33,187,25,190,17,188,10,179,16,177,19,183,27,183,34,176" />
    </map>
    <map id="t23corona" name="t23coronas">
        <area class="tmap" id="m23cor" shape="poly" alt="" coords="48,106,38,84,29,77,18,77,12,85,4,116,4,159,10,183,22,189,33,187,39,179,48,158,47,127" />
    </map>
    <map id="t23ausencias" name="t23ausencias">
        <area class="tmap" id="m23aus" shape="rect" alt="" coords="0,0,48,265" />
    </map>
    
    <img src="expediente/odontograma/fe.png" id="t23whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 49px; height: 266px;" />
    <img src="expediente/odontograma/fe.png" class="toverlay" usemap="#t23caries" style="width: 49px; height: 266px;" />
    
    <?php creardiente("23","ff","fh","fj","fl","fn","fp","fr","fg","fi","fk","fm","fo","fq","fs","ft","gj1"); ?>
    
</div>


<div id="t24" class="tooth" style="left:617px;top:40px;">
    <map id="t24caries" class="tmap" name="t24caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m24D" shape="poly" alt="D" coords="34,111,30,115,33,122,29,135,27,138,29,142,35,134,37,118" />
        <area class="tmap" id="m24O" shape="poly" alt="O" coords="32,117,28,117,26,124,16,124,9,118,7,122,10,135,14,134,14,130,27,130,28,135,32,132,32,126" />
        <area class="tmap" id="m24M" shape="poly" alt="M" coords="7,111,10,115,7,120,11,137,6,143,5,131,2,117" />
        <area class="tmap" id="m24V" shape="poly" alt="V" coords="24,77,14,77,10,85,15,94,25,94,29,84" />
        <area class="tmap" id="m24P" shape="poly" alt="P" coords="25,161,13,160,11,168,15,174,24,173,28,166" />
        <area class="tmap" id="m24VC" shape="poly" alt="VC" coords="33,74,30,78,24,69,19,68,13,71,10,77,6,72,11,66,22,63,30,69" />
        <area class="tmap" id="m24PC" shape="poly" alt="PC" coords="31,173,28,171,22,177,16,177,9,172,6,172,7,178,14,183,26,181,29,179,35,157" />
    </map>
    <map id="t24corona" name="t24coronas">
        <area class="tmap" id="m24cor" shape="poly" alt="" coords="36,96,33,73,23,64,12,65,7,74,4,93,4,167,10,179,17,183,29,179,35,157" />
    </map>
    <map id="t24ausencias" name="t24ausencias">
        <area class="tmap" id="m24aus" shape="rect" alt="" coords="0,0,37,248" />
    </map>
    
    <img src="expediente/odontograma/fu.png" id="t24whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 38px; height: 249px;" />
    <img src="expediente/odontograma/fu.png" class="toverlay" usemap="#t24caries" style="width: 38px; height: 249px;" />
    
    <?php creardiente("24","fv","fx","fz","gb","gd","gf","gh","fw","fy","ga","gc","ge","gg","gi","gj","gj1"); ?>
    
</div>


<div id="t25" class="tooth" style="left:655px;top:40px;">
    <map id="t25caries" class="tmap" name="t25caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m25D" shape="poly" alt="D" coords="34,109,30,112,30,120,29,128,26,134,28,138,33,132,34,124,34,112" />
        <area class="tmap" id="m25O" shape="poly" alt="O" coords="28,113,25,114,23,118,16,119,11,114,8,114,8,119,10,124,8,129,11,131,16,127,23,126,25,132,29,130,30,127,27,122,31,116" />
        <area class="tmap" id="m25M" shape="poly" alt="M" coords="5,110,9,113,8,120,9,127,11,134,9,138,5,130,3,122,3,113" />
        <area class="tmap" id="m25V" shape="poly" alt="V" coords="24,76,13,77,9,86,14,94,25,94,28,84" />
        <area class="tmap" id="m25P" shape="poly" alt="P" coords="23,154,13,154,8,161,13,169,23,168,28,161" />
        <area class="tmap" id="m25PC" shape="poly" alt="PC" coords="31,166,25,175,16,177,9,175,4,166,10,166,13,171,18,172,24,169,26,165" />
        <area class="tmap" id="m25VC" shape="poly" alt="VC" coords="30,74,25,75,21,70,14,71,11,77,6,76,8,67,17,64,26,67" />
    </map>
    <map id="t25corona" name="t25coronas">
        <area class="tmap" id="m25cor" shape="poly" alt="" coords="34,92,33,80,24,67,15,64,5,71,2,91,3,161,6,173,13,178,22,178,30,169,33,151" />
    </map>
    <map id="t25ausencias" name="t25ausencias">
        <area class="tmap" id="m25aus" shape="rect" alt="" coords="0,0,34,246" />
    </map>
    
    <img src="expediente/odontograma/gk.png" id="t25whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 35px; height: 247px;" />
    <img src="expediente/odontograma/gk.png" class="toverlay" usemap="#t25caries" style="width: 35px; height: 247px;" />
    
    <?php creardiente("25","gl","gn","gp","gr","gt","gv","gx","gm","go","gq","gd","gu","gw","gy","gz","gj1"); ?>
    
</div>


<div id="t26" class="tooth" style="left:700px;top:32px;">
    <map id="t26caries" class="tmap" name="t26caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m26D" shape="poly" alt="D" coords="51,122,48,126,49,154,50,163,55,154,56,129" />
        <area class="tmap" id="m26O" shape="poly" alt="O" coords="51,131,46,133,40,137,33,134,34,120,30,118,25,122,25,134,18,134,11,127,9,132,11,147,16,143,24,143,23,150,28,151,34,145,33,156,39,158,45,149,50,150" />
        <area class="tmap" id="m26M" shape="poly" alt="M" coords="9,116,12,120,12,153,8,158,6,145,5,123,5,115" />
        <area class="tmap" id="m26V" shape="poly" alt="V" coords="35,104,35,97,39,90,35,86,25,87,21,92,25,96,26,105,31,101" />
        <area class="tmap" id="m26P" shape="poly" alt="P" coords="42,169,39,177,37,192,32,193,31,189,31,183,26,179,23,177,12,179,12,174,23,171,32,175,34,170,37,172" />
        <area class="tmap" id="m26PC" shape="poly" alt="PC" coords="51,198,48,203,41,201,32,204,20,201,10,202,7,196,20,195,30,198,43,196" />
        <area class="tmap" id="m26VC" shape="poly" alt="VC" coords="51,71,53,79,45,76,30,76,9,76,11,69,26,69,31,66,37,71" />
    </map>
    <map id="t26corona" name="t26coronas">
        <area class="tmap" id="m26cor" shape="poly" alt="" coords="51,71,58,90,56,99,50,104,49,119,55,127,55,151,49,164,46,171,55,180,55,190,49,203,40,201,31,204,19,201,10,202,4,185,5,176,12,171,12,163,8,159,4,120,10,111,11,104,4,96,5,86,10,69,25,69,31,66,36,70" />
    </map>
    <map id="t26ausencias" name="t26ausencias">
        <area class="tmap" id="m26aus" shape="rect" alt="" coords="0,0,63,277" />
    </map>
    
    <img src="expediente/odontograma/ha.png" id="t26whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 64px; height: 278px;" />
    <img src="expediente/odontograma/ha.png" class="toverlay" usemap="#t26caries" style="width: 64px; height: 278px;" />
    
    <?php creardiente("26","hb","hc","hd","he","hf","hg","hh","hi","hj","hk","hl","hm","hn","ho","hp","gj1"); ?>
</div>


<div id="t27" class="tooth" style="left:774px;top:35px;">
    <map id="t27caries" class="tmap" name="t27caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m27D" shape="poly" alt="D" coords="48,112,43,118,42,147,47,150,51,143,52,119" />
        <area class="tmap" id="m27O" shape="poly" alt="O" coords="48,124,39,126,35,123,38,113,32,110,22,113,25,124,19,126,15,119,13,123,15,136,19,135,24,135,25,143,32,142,31,142,32,148,39,145,43,139,49,140" />
        <area class="tmap" id="m27M" shape="poly" alt="M" coords="8,112,14,117,17,143,12,150,9,140,5,117" />
        <area class="tmap" id="m27V" shape="poly" alt="V" coords="36,96,36,89,41,82,34,77,23,79,20,88,27,90,27,98,31" />
        <area class="tmap" id="m27P" shape="poly" alt="P" coords="44,160,41,176,22,175,23,164,33,158" />
        <area class="tmap" id="m27PC" shape="poly" alt="PC" coords="51,187,47,193,33,190,17,192,11,188,9,182" />
        <area class="tmap" id="m27VC" shape="poly" alt="VC" coords="49,65,31,66,29,63,23,67,11,66,9,73,37,71,53,72" />
    </map>
    <map id="t27corona" name="t27coronas">
        <area class="tmap" id="m27cor" shape="poly" alt="" coords="48,65,31,66,29,63,23,67,11,66,6,92,11,103,5,115,12,150,5,166,9,189,18,192,34,191,48,194,55,177,53,165,47,160,48,150,53,143,54,119,44,107,46,97,54,89,55,71" />
    </map>
    <map id="t27ausencias" name="t27ausencias">
        <area class="tmap" id="m27aus" shape="rect" alt="" coords="0,0,51,258" />
    </map>
    
    <img src="expediente/odontograma/hq.png" id="t27whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 263px;" />
    <img src="expediente/odontograma/hq.png" class="toverlay" usemap="#t27caries" style="width: 56px; height: 263px;" />
    
    <?php creardiente("27","hr","hs","ht","hu","hv","hw","hx","hy","hz","ia","ib","ic","id","ie","if","gj1"); ?>
    
</div>


<div id="t28" class="tooth" style="left:840px;top:50px;">
    <map id="t28caries" class="tmap" name="t28caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m28D" shape="poly" alt="D" coords="40,101,46,100,46,113,42,131,35,127,38,113,38,105" />
        <area class="tmap" id="m28O" shape="poly" alt="O" coords="17,97,36,98,38,112,36,126,31,132,17,132,13,122,12,102" />
        <area class="tmap" id="m28M" shape="poly" alt="M" coords="6,101,12,105,13,122,8,129,2,118,1,105" />
        <area class="tmap" id="m28V" shape="poly" alt="V" coords="16,68,27,65,33,72,28,80,29,87,22,83,15,87,17,78" />
        <area class="tmap" id="m28P" shape="poly" alt="P" coords="9,149,7,151,9,164,12,168,19,168,17,155,23,154,28,156,31,153,37,153,39,157,43,157,46,152,38,145,37,153,31,153,27,148,19,148,17,143,13,146" />
        <area class="tmap" id="m28PC" shape="poly" alt="PC" coords="7,175,14,178,22,175,30,175,33,178,39,176,41,172,35,173,25,171,14,174,5,172" />
        <area class="tmap" id="m28VC" shape="poly" alt="VC" coords="8,55,4,61,45,63,42,55,28,54,23,51,16,56" />
    </map>
    <map id="t28corona" name="t28coronas">
        <area class="tmap" id="m28cor" shape="poly" alt="" coords="9,57,22,56,44,59,47,75,47,157,41,176,34,180,18,180,8,177,2,160,3,80,6,69" />
    </map>
    <map id="t28ausencias" name="t28ausencias">
        <area class="tmap" id="m28aus" shape="rect" alt="" coords="0,0,47,234" />
    </map>
    
    <img src="expediente/odontograma/ig.png" id="t28whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 52px; height: 239px;" />
    <img src="expediente/odontograma/ig.png" class="toverlay" usemap="#t28caries" style="width: 52px; height: 239px;" />
    
    <?php creardiente("28","ih","ii","ij","ik","il","im","in","io","ip","iq","ir","is","it","iu","iv","gj1"); ?>
    
</div>


<div id="t48" class="tooth" style="left:20px;top:350px;">
    <map id="t48caries" class="tmap" name="t48caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m48D" shape="poly" alt="D" coords="4,98,8,102,7,113,10,122,6,129,2,123,1,105"  />
        <area class="tmap" id="m48O" shape="poly" alt="O" coords="8,104,12,104,15,107,19,107,20,97,26,97,27,107,36,107,39,103,42,108,42,121,39,122,35,116,27,116,28,128,21,128,19,115,10,121,6,112"  />
        <area class="tmap" id="m48M" shape="poly" alt="M" coords="43,97,39,102,43,108,43,121,40,125,46,131,51,121,48,103"  />
        <area class="tmap" id="m48V" shape="poly" alt="V" coords="20,143,24,144,27,141,28,150,32,154,30,159,24,157,18,159,16,152,19,149"  />
        <area class="tmap" id="m48P" shape="poly" alt="P" coords="20,82,25,79,30,83,31,69,20,68"  />
        <area class="tmap" id="m48VC" shape="poly" alt="VC" coords="10,172,20,171,26,173,38,169,47,170,47,164,27,167,7,167"  />
        <area class="tmap" id="m48PC" shape="poly" alt="PC" coords="12,55,25,60,36,60,40,57,47,57,48,62,36,65,25,66,10,61"  />
    </map>
    <map id="t48corona" name="t48coronas">
        <area class="tmap" id="m48cor" shape="poly" alt="" coords="4,71,12,55,26,61,35,61,41,57,47,57,51,74,49,84,49,148,46,170,38,169,28,173,16,171,10,173,3,161,2,150,3,97"  />
    </map>
    <map id="t48ausencias" name="t48ausencias">
        <area class="tmap" id="m48aus" shape="rect" alt="" coords="0,0,53,229" />
    </map>
    
    <img src="expediente/odontograma/iw.png" id="t48whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 54px; height: 230px;" />
    <img src="expediente/odontograma/iw.png" class="toverlay" usemap="#t48caries" style="width: 54px; height: 230px;" />
    
    <?php creardiente("48","ix","iy","iz","ja","jb","jc","jd","je","jf","jg","jh","ji","jj","jk","jl","gj1"); ?>
    
</div>


<div id="t47" class="tooth" style="left:84px;top:344px;">
    <map id="t47caries" class="tmap" name="t47caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m47D" shape="poly" alt="D" coords="6,104,9,107,6,115,7,126,8,130,5,136,1,130,2,109" />
        <area class="tmap" id="m47O" shape="poly" alt="O" coords="8,110,11,113,23,113,24,103,30,103,31,113,42,112,45,108,48,116,48,126,46,126,41,121,31,122,33,133,25,134,25,122,12,121,8,127,6,124,6,115" />
        <area class="tmap" id="m47M" shape="poly" alt="M" coords="47,103,44,106,48,115,48,126,47,132,51,138,54,132,52,106" />
        <area class="tmap" id="m47V" shape="poly" alt="V" coords="24,149,24,158,21,165,25,170,28,168,33,170,37,164,32,160,32,148,28,151" />
        <area class="tmap" id="m47P" shape="poly" alt="P" coords="22,87,26,85,30,87,30,67,22,67" />
        <area class="tmap" id="m47VC" shape="poly" alt="VC" coords="11,179,23,178,28,181,31,177,47,178,49,172,31,173,27,175,22,173,9,174" />
        <area class="tmap" id="m47PC" shape="poly" alt="PC" coords="9,61,23,62,27,59,32,62,44,62,47,67,30,66,28,64,23,66,7,66" />
    </map>
    <map id="t47corona" name="t47coronas">
        <area class="tmap" id="m47cor" shape="poly" alt="" coords="10,61,3,76,3,163,11,179,23,179,27,181,32,177,47,177,53,160,51,75,45,62,33,62,27,59,23,62" />
    </map>
    <map id="t47ausencias" name="t47ausencias">
        <area class="tmap" id="m47aus" shape="rect" alt="" coords="0,0,55,241" />
    </map>
    
    <img src="expediente/odontograma/jm.png" id="t47whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 242px;" />
    <img src="expediente/odontograma/jm.png" class="toverlay" usemap="#t47caries" style="width: 56px; height: 242px;" />
    
    <?php creardiente("47","jn","jo","jp","jq","jr","js","jt","ju","jv","jw","jx","jy","jz","ka","kb","gj1"); ?>
    
</div>


<div id="t46" class="tooth" style="left:150px;top:338px;">
    <map id="t46caries" class="tmap" name="t46caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m46D" shape="poly" alt="D" coords="7,107,11,110,8,119,7,128,9,133,6,139,1,132,2,115" />
        <area class="tmap" id="m46O" shape="poly" alt="O" coords="10,113,14,116,24,118,26,108,33,109,33,120,41,119,43,115,46,117,48,134,44,136,39,128,32,128,33,139,25,139,24,130,16,137,9,135,11,126,6,129" />
        <area class="tmap" id="m46M" shape="poly" alt="M" coords="48,106,43,113,47,117,48,134,47,139,53,146,56,139,54,119,51,110" />
        <area class="tmap" id="m46V" shape="poly" alt="V" coords="10,157,10,169,18,171,20,154,25,153,30,155,30,165,25,173,31,178,40,177,43,171,38,165,39,154,33,156,30,154,24,152,20,153,14,157" />
        <area class="tmap" id="m46P" shape="poly" alt="P" coords="23,72,23,93,28,90,33,94,33,71" />
        <area class="tmap" id="m46VC" shape="poly" alt="VC" coords="8,182,10,189,25,189,29,192,35,189,50,190,51,183" />
        <area class="tmap" id="m46PC" shape="poly" alt="PC" coords="11,63,25,64,29,60,34,64,49,63,51,70,7,70" />
    </map>
    <map id="t46corona" name="t46coronas">
        <area class="tmap" id="m46cor" shape="poly" alt="" coords="10,63,3,77,2,172,10,190,25,189,29,193,36,190,50,191,57,166,55,78,49,63,34,63,29,59,26,63" />
    </map>
    <map id="t46ausencias" name="t46ausencias">
        <area class="tmap" id="m46aus" shape="rect" alt="" coords="0,0,59,253" />
    </map>
    
    <img src="expediente/odontograma/kc.png" id="t46whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 60px; height: 254px;" />
    <img src="expediente/odontograma/kc.png" class="toverlay" usemap="#t37caries" style="width: 60px; height: 254px;" />
    
    <?php creardiente("46","kd","ke","kf","kg","kh","ki","kj","kk","kl","km","kn","ko","kp","kq","kr","gj1"); ?>
    
</div>


<div id="t45" class="tooth" style="left:220px;top:332px;">
    <map id="t45caries" class="tmap" name="t45caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m45D" shape="poly" alt="D" coords="6,116,9,119,6,128,7,136,2,137,1,132,3,123" />
        <area class="tmap" id="m45O" shape="poly" alt="O" coords="9,121,11,123,17,121,19,115,24,116,24,121,28,122,29,133,27,135,22,129,13,129,8,136,6,135,6,127" />
        <area class="tmap" id="m45M" shape="poly" alt="M" coords="30,116,26,119,28,126,28,133,27,137,33,139,33,128,33,120" />
        <area class="tmap" id="m45V" shape="poly" alt="V" coords="12,161,15,157,22,157,25,164,22,173,13,171" />
        <area class="tmap" id="m45P" shape="poly" alt="P" coords="17,89,17,99,20,97,23,100,24,99,26,89" />
        <area class="tmap" id="m45VC" shape="poly" alt="VC" coords="5,170,9,170,13,177,19,179,24,176,28,172,30,175,26,182,19,185,13,184,6,177" />
        <area class="tmap" id="m45PC" shape="poly" alt="PC" coords="6,84,9,86,14,81,19,81,24,86,28,85,26,78,18,75,9,78" />
    </map>
    <map id="t45corona" name="t45coronas">
        <area class="tmap" id="m45cor" shape="poly" alt="" coords="2,91,1,134,3,166,7,177,16,184,23,184,31,174,33,162,32,95,25,78,19,75,10,79" />
    </map>
    <map id="t45ausencias" name="t45ausencias">
        <area class="tmap" id="m45aus" shape="rect" alt="" coords="0,0,35,260" />
    </map>
    
    <img src="expediente/odontograma/ks.png" id="t45whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 36px; height: 261px;" />
    <img src="expediente/odontograma/ks.png" class="toverlay" usemap="#t37caries" style="width: 36px; height: 261px;" />
    
    <?php creardiente("45","kt","ku","kv","kw","kx","ky","kz","la","lb","lc","ld","le","lf","lg","lh","gj1"); ?>
    
</div>


<div id="t44" class="tooth" style="left:266px;top:338px;">
    <map id="t44caries" class="tmap" name="t44caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m44D" shape="poly" alt="D" coords="10,112,12,115,8,121,8,132,4,133,2,129,3,122,5,116" />
        <area class="tmap" id="m44O" shape="poly" alt="O" coords="12,116,23,116,25,121,25,128,21,128,19,124,14,124,10,128,7,128,8,121" />
        <area class="tmap" id="m44M" shape="poly" alt="M" coords="24,111,21,114,26,122,26,130,31,131,31,125,29,116" />
        <area class="tmap" id="m44V" shape="poly" alt="V" coords="11,153,20,153,23,159,21,167,13,167,8,160" />
        <area class="tmap" id="m44P" shape="poly" alt="P" coords="13,77,20,77,23,84,20,90,13,89,11,82" />
        <area class="tmap" id="m44VC" shape="poly" alt="VC" coords="6,169,11,169,14,173,19,173,25,168,29,168,25,174,20,179,14,178,7,174" />
        <area class="tmap" id="m44PC" shape="poly" alt="PC" coords="5,79,9,81,15,75,21,75,23,80,28,79,24,73,17,69,8,73" />
    </map>
    <map id="t44corona" name="t44coronas">
        <area class="tmap" id="m44cor" shape="poly" alt="" coords="1,86,2,163,10,176,15,179,23,179,29,169,31,151,31,90,24,73,14,70,6,75" />
    </map>
    <map id="t44ausencias" name="t44ausencias">
        <area class="tmap" id="m44aus" shape="rect" alt="" coords="0,0,33,248" />
    </map>
    
    <img src="expediente/odontograma/li.png" id="t44whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 34px; height: 249px;" />
    <img src="expediente/odontograma/li.png" class="toverlay" usemap="#t37caries" style="width: 34px; height: 249px;" />
    
    <?php creardiente("44","lj","lk","ll","lm","ln","lo","lp","lq","lr","ls","lt","lu","lv","lw","lx","gj1"); ?>
    
</div>


<div id="t43" class="tooth" style="left:310px;top:338px;">
    <map id="t43caries" class="tmap" name="t43caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m43D" shape="poly" alt="D" coords="7,81,11,85,6,106,8,114,7,131,7,143,12,154,15,164,9,167,8,159,2,148,2,98" />
        <area class="tmap" id="m43O" shape="poly" alt="O" coords="13,115,19,112,29,112,31,116,31,128,25,135,16,134,12,127" />
        <area class="tmap" id="m43M" shape="poly" alt="M" coords="31,82,28,86,33,107,34,133,32,143,27,162,31,168,35,159,38,141,38,103,35,89" />
        <area class="tmap" id="m43V" shape="poly" alt="V" coords="16,139,28,138,30,147,26,156,14,156,10,146" />
        <area class="tmap" id="m43P" shape="poly" alt="P" coords="6,107,11,106,14,99,18,109,28,108,33,106,27,84,24,79,13,81,7,97" />
        <area class="tmap" id="m43VC" shape="poly" alt="VC" coords="9,166,16,164,19,169,24,168,27,162,33,165,27,174,23,176,13,176" />
        <area class="tmap" id="m43PC" shape="poly" alt="PC" coords="6,81,12,84,15,78,23,77,28,84,33,82,28,71,18,69,10,72" />
    </map>
    <map id="t43corona" name="t43coronas">
        <area class="tmap" id="m43cor" shape="poly" alt="" coords="7,76,2,98,3,149,8,160,8,168,15,175,25,175,32,168,37,150,38,109,32,82,27,73,16,69" />
    </map>
    <map id="t43ausencias" name="t43ausencias">
        <area class="tmap" id="m43aus" shape="rect" alt="" coords="0,0,40,247" />
    </map>
    
    <img src="expediente/odontograma/ly.png" id="t43whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 41px; height: 248px;" />
    <img src="expediente/odontograma/ly.png" class="toverlay" usemap="#t37caries" style="width: 41px; height: 248px;" />
    
    <?php creardiente("43","lz","ma","mb","mc","md","me","mf","mg","mh","mi","mj","mk","ml","mm","mn","gj1"); ?>
    
</div>


<div id="t42" class="tooth" style="left:361px;top:354px;">
    <map id="t42caries" class="tmap" name="t42caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m42D" shape="poly" alt="D" coords="4,72,10,77,6,99,8,133,10,140,6,143,2,132,2,82" />
        <area class="tmap" id="m42O" shape="poly" alt="O" coords="9,107,11,99,24,99,26,108,24,120,10,119" />
        <area class="tmap" id="m42M" shape="poly" alt="M" coords="26,71,22,75,25,95,26,108,24,134,23,141,27,146,30,122,30,89" />
        <area class="tmap" id="m42V" shape="poly" alt="V" coords="11,122,22,122,24,130,22,140,11,140,8,129" />
        <area class="tmap" id="m42P" shape="poly" alt="P" coords="6,94,10,93,14,80,19,81,21,94,27,92,23,72,9,71,5,90" />
        <area class="tmap" id="m42VC" shape="poly" alt="VC" coords="6,143,10,141,15,149,19,149,23,143,28,147,24,154,18,156,8,150" />
        <area class="tmap" id="m42PC" shape="poly" alt="PC" coords="5,71,9,72,13,66,19,66,22,72,26,71,23,62,17,59,9,61" />
    </map>
    <map id="t42corona" name="t42coronas">
        <area class="tmap" id="m42cor" shape="poly" alt="" coords="1,79,7,65,13,60,20,60,26,67,29,89,29,128,26,150,22,155,14,155,6,143,1,124" />
    </map>
    <map id="t42ausencias" name="t42ausencias">
        <area class="tmap" id="m42aus" shape="rect" alt="" coords="0,0,32,215" />
    </map>
    
    <img src="expediente/odontograma/mo.png" id="t42whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 33px; height: 216px;" />
    <img src="expediente/odontograma/mo.png" class="toverlay" usemap="#t37caries" style="width: 33px; height: 216px;" />
    
    <?php creardiente("42","mp","mq","mr","ms","mt","mu","mv","mw","mx","my","mz","na","nb","nc","nd","gj1"); ?>
    
</div>


<div id="t41" class="tooth" style="left:404px;top:359px;">
    <map id="t41caries" class="tmap" name="t41caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m41D" shape="poly" alt="D" coords="5,68,9,70,5,93,6,116,9,133,4,134,1,112,1,83" />
        <area class="tmap" id="m41O" shape="poly" alt="O" coords="7,100,10,93,19,94,20,102,18,111,8,111" />
        <area class="tmap" id="m41M" shape="poly" alt="M" coords="24,68,20,72,20,132,24,133,27,108,26,83" />
        <area class="tmap" id="m41V" shape="poly" alt="V" coords="9,114,18,114,19,121,17,132,10,132,8,120" />
        <area class="tmap" id="m41P" shape="poly" alt="P" coords="5,91,10,88,12,79,15,79,16,89,22,90,20,69,8,68" />
        <area class="tmap" id="m41VC" shape="poly" alt="VC" coords="4,135,9,134,12,140,16,141,19,133,24,134,22,144,16,149,10,148,6,142" />
        <area class="tmap" id="m41PC" shape="poly" alt="PC" coords="5,66,9,67,13,63,17,63,19,67,24,67,22,59,17,55,10,56,6,61" />
    </map>
    <map id="t41corona" name="t41coronas">
        <area class="tmap" id="m41cor" shape="poly" alt="" coords="6,62,11,56,19,55,23,61,25,85,25,116,22,143,17,148,10,148,5,141,1,109,2,78" />
    </map>
    <map id="t41ausencias" name="t41ausencias">
        <area class="tmap" id="m41aus" shape="rect" alt="" coords="0,0,28,206" />
    </map>
    
    <img src="expediente/odontograma/ne.png" id="t41whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 29px; height: 207px;" />
    <img src="expediente/odontograma/ne.png" class="toverlay" usemap="#t41caries" style="width: 29px; height: 207px;" />
    
    <?php creardiente("41","nf","ng","nh","ni","nj","nk","nl","nm","nn","no","np","nq","nr","ns","nt","gj1"); ?>
    
</div>


<div id="t31" class="tooth" style="left:443px;top:359px;">
    <map id="t31caries" class="tmap" name="t31caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m31D" shape="poly" alt="D" coords="23,68,19,70,23,93,22,116,19,133,24,134,27,112,27,83" />
        <area class="tmap" id="m31O" shape="poly" alt="O" coords="21,100,18,93,9,94,8,102,10,111,20,111" />
        <area class="tmap" id="m31M" shape="poly" alt="M" coords="4,68,8,72,8,132,4,133,1,108,2,83" />
        <area class="tmap" id="m31V" shape="poly" alt="V" coords="19,114,10,114,9,121,11,132,18,132,20,120" />
        <area class="tmap" id="m31P" shape="poly" alt="P" coords="23,91,18,88,16,79,13,79,12,89,6,90,8,69,20,68" />
        <area class="tmap" id="m31VC" shape="poly" alt="VC" coords="24,135,19,134,16,140,12,141,9,133,4,134,6,144,12,149,18,148,22,142" />
        <area class="tmap" id="m31PC" shape="poly" alt="PC" coords="23,66,19,67,15,63,11,63,9,67,4,67,6,59,11,55,18,56,22,61" />
    </map>
    <map id="t31corona" name="t31coronas">
        <area class="tmap" id="m31cor" shape="poly" alt="" coords="22,62,17,56,9,55,5,61,3,85,3,116,6,143,11,148,18,148,23,141,27,109,26,78" />
    </map>
    <map id="t31ausencias" name="t31ausencias">
        <area class="tmap" id="m31aus" shape="rect" alt="" coords="0,0,28,206" />
    </map>
    
    <img src="expediente/odontograma/oa.png" id="t31whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 29px; height: 207px;" />
    <img src="expediente/odontograma/oa.png" class="toverlay" usemap="#t37caries" style="width: 29px; height: 207px;" />
    
    <?php creardiente("31","ob","oc","od","oe","of","og","oh","oi","oj","ok","ol","om","on","oo","op","gj1"); ?>
    
</div>


<div id="t32" class="tooth" style="left:482px;top:354px;">
    <map id="t32caries" class="tmap" name="t32caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m32D" shape="poly" alt="D" coords="28,72,22,77,26,99,24,133,22,140,26,143,30,132,30,82" />
        <area class="tmap" id="m32O" shape="poly" alt="O" coords="23,107,21,99,8,99,6,108,8,120,22,119" />
        <area class="tmap" id="m32M" shape="poly" alt="M" coords="6,71,10,75,7,95,6,108,8,134,9,141,5,146,2,122,2,89" />
        <area class="tmap" id="m32V" shape="poly" alt="V" coords="21,122,10,122,8,130,10,140,21,140,24,129" />
        <area class="tmap" id="m32P" shape="poly" alt="P" coords="26,94,22,93,18,80,13,81,11,94,5,92,9,72,23,71,27,90" />
        <area class="tmap" id="m32VC" shape="poly" alt="VC" coords="26,143,22,141,17,149,13,149,9,143,4,147,8,154,14,156,24,150" />
        <area class="tmap" id="m32PC" shape="poly" alt="PC" coords="27,71,23,72,19,66,13,66,10,72,6,71,9,62,15,59,23,61" />
    </map>
    <map id="t32corona" name="t32coronas">
        <area class="tmap" id="m32cor" shape="poly" alt="" coords="31,79,25,65,19,60,12,60,6,67,3,89,3,128,6,150,10,155,18,155,26,143,31,124" />
    </map>
    <map id="t32ausencias" name="t32ausencias">
        <area class="tmap" id="m32aus" shape="rect" alt="" coords="0,0,32,215" />
    </map>
    
    <img src="expediente/odontograma/pa.png" id="t32whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 33px; height: 216px;" />
    <img src="expediente/odontograma/pa.png" class="toverlay" usemap="#t37caries" style="width: 33px; height: 216px;" />
    
    <?php creardiente("32","pb","pc","pd","pe","pf","pg","ph","pi","pj","pk","pl","pm","pn","po","pp","gj1"); ?>
    
</div>



<div id="t33" class="tooth" style="left:525px;top:338px;">
    <map id="t33caries" class="tmap" name="t33caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m33D" shape="poly" alt="D" coords="34,81,30,85,35,106,33,114,34,131,34,143,29,154,26,164,32,167,33,159,39,148,39,98" />
        <area class="tmap" id="m33O" shape="poly" alt="O" coords="28,115,22,112,12,112,10,116,10,128,16,135,25,134,29,127" />
        <area class="tmap" id="m33M" shape="poly" alt="M" coords="10,82,13,86,8,107,7,133,9,143,14,162,10,168,6,159,3,141,3,103,6,89" />
        <area class="tmap" id="m33V" shape="poly" alt="V" coords="25,139,13,138,11,147,15,156,27,156,31,146" />
        <area class="tmap" id="m33P" shape="poly" alt="P" coords="35,107,30,106,27,99,23,109,13,108,8,106,14,84,17,79,28,81,34,97" />
        <area class="tmap" id="m33VC" shape="poly" alt="VC" coords="32,166,25,164,22,169,17,168,14,162,8,165,14,174,18,176,28,176" />
        <area class="tmap" id="m33PC" shape="poly" alt="PC" coords="35,81,29,84,26,78,18,77,13,84,8,82,13,71,23,69,31,72" />
    </map>
    <map id="t33corona" name="t33coronas">
        <area class="tmap" id="m33cor" shape="poly" alt="" coords="34,76,39,98,38,149,33,160,33,168,26,175,16,175,9,168,4,150,3,109,9,82,14,73,25,69" />
    </map>
    <map id="t33ausencias" name="t33ausencias">
        <area class="tmap" id="m33aus" shape="rect" alt="" coords="0,0,40,247" />
    </map>

    <img src="expediente/odontograma/qa.png" id="t33whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 41px; height: 248px;" />
    <img src="expediente/odontograma/qa.png" class="toverlay" usemap="#t37caries" style="width: 41px; height: 248px;" />

    <?php creardiente("33","qb","qc","qd","qe","qf","qg","qh","qi","qj","qk","ql","qm","qn","qo","qp","gj1"); ?>

</div>

<div id="t34" class="tooth" style="left:576px;top:338px;">
    <map id="t34caries" class="tmap" name="t34caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m34D" shape="poly" alt="D" coords="23,112,21,115,25,121,25,132,29,133,31,129,30,122,28,116" />
        <area class="tmap" id="m34O" shape="poly" alt="O" coords="21,116,10,116,8,121,8,128,12,128,14,124,19,124,23,128,26,128,25,121" />
        <area class="tmap" id="m34M" shape="poly" alt="M" coords="9,111,12,114,7,122,7,130,2,131,2,125,4,116" />
        <area class="tmap" id="m34V" shape="poly" alt="V" coords="22,153,13,153,10,159,12,167,20,167,25,160,4,116" />
        <area class="tmap" id="m34P" shape="poly" alt="P" coords="20,77,13,77,10,84,13,90,20,89,22,82" />
        <area class="tmap" id="m34VC" shape="poly" alt="VC" coords="27,169,22,169,19,173,14,173,8,168,4,168,8,174,13,179,19,178,26,174" />
        <area class="tmap" id="m34PC" shape="poly" alt="PC" coords="28,79,24,81,18,75,12,75,10,80,5,79,9,73,16,69,25,73" />
    </map>
    <map id="t34corona" name="t34coronas">
        <area class="tmap" id="m34cor" shape="poly" alt="" coords="32,86,31,163,23,176,18,179,10,179,4,169,2,151,2,90,9,73,19,70,27,75" />
    </map>
    <map id="t34ausencias" name="t34ausencias">
        <area class="tmap" id="m34aus" shape="rect" alt="" coords="0,0,33,248" />
    </map>
    
    <img src="expediente/odontograma/ra.png" id="t34whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 34px; height: 249px;" />
    <img src="expediente/odontograma/ra.png" class="toverlay" usemap="#t37caries" style="width: 34px; height: 249px;" />
    
    <?php creardiente("34","rb","rc","rd","re","rf","rg","rh","ri","rj","rk","rl","rm","rn","ro","rp","gj1"); ?>
    
</div>


<div id="t35" class="tooth" style="left:620px;top:332px;">
    <map id="t35caries" class="tmap" name="t35caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m35D" shape="poly" alt="D" coords="29,116,26,119,29,128,28,136,33,137,34,132,32,123" />
        <area class="tmap" id="m35O" shape="poly" alt="O" coords="26,121,24,123,18,121,16,115,11,116,11,121,7,122,6,133,8,135,13,129,22,129,27,136,29,135,29,127" />
        <area class="tmap" id="m35M" shape="poly" alt="M" coords="5,116,9,119,7,126,7,133,8,137,2,139,2,128,2,120" />
        <area class="tmap" id="m35V" shape="poly" alt="V" coords="23,161,20,157,13,157,10,164,13,173,22,171" />
        <area class="tmap" id="m35P" shape="poly" alt="P" coords="18,89,18,99,15,97,12,100,11,99,9,89" />
        <area class="tmap" id="m35VC" shape="poly" alt="VC" coords="30,170,26,170,22,177,16,179,11,176,7,172,5,175,9,182,16,185,22,184,29,177" />
        <area class="tmap" id="m35PC" shape="poly" alt="PC" coords="29,84,26,86,21,81,16,81,11,86,7,85,9,78,17,75,26,78" />
    </map>
    <map id="t35corona" name="t35coronas">
        <area class="tmap" id="m35cor" shape="poly" alt="" coords="33,91,34,134,32,166,28,177,19,184,12,184,4,174,2,162,3,95,10,78,16,75,25,79" />
    </map>
    <map id="t35ausencias" name="t35ausencias">
        <area class="tmap" id="m35aus" shape="rect" alt="" coords="0,0,35,260" />
    </map>
    
    <img src="expediente/odontograma/sa.png" id="t35whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 36px; height: 261px;" />
    <img src="expediente/odontograma/sa.png" class="toverlay" usemap="#t37caries" style="width: 36px; height: 261px;" />
    
    <?php creardiente("35","sb","sc","sd","se","sf","sg","sh","si","sj","sk","sl","sm","sn","so","sp","gj1"); ?>
    
</div>


<div id="t36" class="tooth" style="left:666px;top:338px;">
    <map id="t36caries" class="tmap" name="t36caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m36D" shape="poly" alt="D" coords="52,107,48,110,51,119,52,128,50,133,53,139,58,132,57,115" />
        <area class="tmap" id="m36O" shape="poly" alt="O" coords="49,113,45,116,35,118,33,108,26,109,26,120,18,119,16,115,13,117,11,134,15,136,20,128,27,128,26,139,34,139,35,130,43,137,50,135,48,126,53,129" />
        <area class="tmap" id="m36M" shape="poly" alt="M" coords="11,106,16,113,12,117,11,134,12,139,6,146,3,139,5,119,8,110" />
        <area class="tmap" id="m36V" shape="poly" alt="V" coords="49,157,49,169,41,171,39,154,34,153,29,155,29,165,34,173,28,178,19,177,16,171,21,165,20,154,26,156,29,154,35,152,39,153,45,157" />
        <area class="tmap" id="m36P" shape="poly" alt="P" coords="36,72,36,93,31,90,26,94,26,71" />
        <area class="tmap" id="m36VC" shape="poly" alt="VC" coords="51,182,49,189,34,189,30,192,24,189,9,190,8,183" />
        <area class="tmap" id="m36PC" shape="poly" alt="PC" coords="48,63,34,64,30,60,25,64,10,63,8,70,52,70" />
    </map>
    <map id="t36corona" name="t36coronas">
        <area class="tmap" id="m36cor" shape="poly" alt="" coords="49,63,56,77,57,172,49,190,34,189,30,193,23,190,9,191,2,166,4,78,10,63,25,63,30,59,33,63" />
    </map>
    <map id="t36ausencias" name="t36ausencias">
        <area class="tmap" id="m36aus" shape="rect" alt="" coords="0,0,59,253" />
    </map>
    
    <img src="expediente/odontograma/ta.png" id="t36whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 60px; height: 254px;" />
    <img src="expediente/odontograma/ta.png" class="toverlay" usemap="#t37caries" style="width: 60px; height: 254px;" />
    
    <?php creardiente("36","tb","tc","td","te","tf","tg","th","ti","tj","tk","tl","tm","tn","to","tp","gj1"); ?>
    
</div>


<div id="t37" class="tooth" style="left:736px;top:344px;">
    <map id="t37caries" class="tmap" name="t37caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m37D" shape="poly" alt="D" coords="49,104,46,107,49,115,48,126,47,130,50,136,54,130,53,109" />
        <area class="tmap" id="m37O" shape="poly" alt="O" coords="47,110,44,113,32,113,31,103,25,103,24,113,13,112,10,108,7,116,7,126,9,126,14,121,24,122,22,133,30,134,30,122,43,121,47,127,49,124,49,115" />
        <area class="tmap" id="m37M" shape="poly" alt="M" coords="8,103,11,106,7,115,7,126,8,132,4,138,1,132,3,106" />
        <area class="tmap" id="m37V" shape="poly" alt="V" coords="31,149,31,158,34,165,30,170,27,168,22,170,18,164,23,160,23,148,27,151" />
        <area class="tmap" id="m37P" shape="poly" alt="P" coords="33,87,29,85,25,87,25,67,33,67" />
        <area class="tmap" id="m37VC" shape="poly" alt="VC" coords="44,179,32,178,27,181,24,177,8,178,6,172,24,173,28,175,33,173,46,174" />
        <area class="tmap" id="m37PC" shape="poly" alt="PC" coords="46,61,32,62,28,59,23,62,11,62,8,67,25,66,27,64,32,66,48,66" />
    </map>
    <map id="t37corona" name="t37coronas">
        <area class="tmap" id="m37cor" shape="poly" alt="" coords="45,61,52,76,52,163,44,179,32,179,28,181,23,177,8,177,2,160,4,75,10,62,22,62,28,59,32,62" />
    </map>
    <map id="t37ausencias" name="t37ausencias">
        <area class="tmap" id="m37aus" shape="rect" alt="" coords="0,0,55,241" />
    </map>
    
    <img src="expediente/odontograma/ua.png" id="t37whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 242px;" />
    <img src="expediente/odontograma/ua.png" class="toverlay" usemap="#t37caries" style="width: 56px; height: 242px;" />
    
    <?php creardiente("37","ub","uc","ud","ue","uf","ug","uh","ui","uj","uk","ul","um","un","uo","up","gj1"); ?>
    
</div>


<div id="t38" class="tooth" style="left:802px;top:350px;">
    <map id="t38caries" class="tmap" name="t38caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m38D" shape="poly" alt="D" coords="49,98,45,102,46,113,43,122,47,129,51,123,52,105"  />
        <area class="tmap" id="m38O" shape="poly" alt="O" coords="45,104,41,104,38,107,34,107,33,97,27,97,26,107,17,107,14,103,11,108,11,121,14,122,18,116,26,116,25,128,32,128,34,115,43,121,47,112"  />
        <area class="tmap" id="m38M" shape="poly" alt="M" coords="10,97,14,102,10,108,10,121,13,125,7,131,2,121,5,103"  />
        <area class="tmap" id="m38V" shape="poly" alt="V" coords="33,143,29,144,26,141,25,150,21,154,23,159,29,157,35,159,37,152,34,149"  />
        <area class="tmap" id="m38P" shape="poly" alt="P" coords="33,82,28,79,23,83,22,69,33,68"  />
        <area class="tmap" id="m38VC" shape="poly" alt="VC" coords="43,172,33,171,27,173,15,169,6,170,6,164,26,167,46,167"  />
        <area class="tmap" id="m38PC" shape="poly" alt="PC" coords="41,55,28,60,17,60,13,57,6,57,5,62,17,65,28,66,43,61"  />
    </map>
    <map id="t38corona" name="t38coronas">
        <area class="tmap" id="m38cor" shape="poly" alt="" coords="49,71,41,55,27,61,18,61,12,57,6,57,2,74,4,84,4,148,7,170,15,169,25,173,37,171,43,173,50,161,51,150,50,97"  />
    </map>
    <map id="t38ausencias" name="t38ausencias">
        <area class="tmap" id="m38aus" shape="rect" alt="" coords="0,0,53,229" />
    </map>
    
    <img src="expediente/odontograma/va.png" id="t38whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 54px; height: 230px;" />
    <img src="expediente/odontograma/va.png" class="toverlay" usemap="#t38caries" style="width: 54px; height: 230px;" />
    
    <?php creardiente("38","vb","vc","vd","ve","vf","vg","vh","vi","vj","vk","vl","vm","vn","vo","vp","gj1"); ?>
</div>

<div style="position:absolute; top:600px; border-top: 2px solid #ffffff; text-align:center;color: #ffffff; font-family: sans-serif; font-weight: bolder; width:100%;">
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 53px;">4.8</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;">4.7</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;">4.6</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">4.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">4.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">4.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">4.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">4.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">3.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">3.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">3.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">3.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">3.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;">3.6</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;">3.7</div>
    <div style="padding-top:7px; display:inline-block; width: 53px;">3.8</div>
</div>
</div>
<div id="odonto_infantil" style="display:none">
<div style="border-bottom: 2px solid #ffffff; text-align:center;color: #ffffff; font-family: sans-serif; font-weight: bolder; width:100%;top:0px;position:absolute;">
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 53px;">5.8</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;">5.7</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;">5.6</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">5.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">5.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">5.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">5.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">5.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">6.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">6.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">6.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">6.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">6.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;">6.6</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;">6.7</div>
    <div style="padding-top:7px; display:inline-block; width: 53px;">2.8</div>
</div>



<div id="t55" class="tooth" style="left:190px;top:50px;">

    <map id="t55caries" class="tmap" name="t55caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m55D" shape="poly" alt="D" coords="6,101,12,105,13,122,8,129,2,118,1,105" />
        <area class="tmap" id="m55O" shape="poly" alt="O" coords="17,97,36,98,38,112,36,126,31,132,17,132,13,122,12,102" />
        <area class="tmap" id="m55M" shape="poly" alt="M" coords="40,101,46,100,46,113,42,131,35,127,38,113,38,105" />
        <area class="tmap" id="m55V" shape="poly" alt="V" coords="16,68,27,65,33,72,28,80,29,87,22,83,15,87,17,78" />
        <area class="tmap" id="m55P" shape="poly" alt="P" coords="9,149,7,151,9,164,12,168,19,168,17,155,23,154,28,156,31,153,37,153,39,157,43,157,46,152,38,145,37,153,31,153,27,148,19,148,17,143,13,146" />
        <area class="tmap" id="m55PC" shape="poly" alt="PC" coords="7,175,14,178,22,175,30,175,33,178,39,176,41,172,35,173,25,171,14,174,5,172" />
        <area class="tmap" id="m55VC" shape="poly" alt="VC" coords="8,55,4,61,45,63,42,55,28,54,23,51,16,56" />
    </map>
    <map id="t55corona" name="t55coronas">
        <area class="tmap" id="m55cor" shape="poly" alt="" coords="9,57,22,56,44,59,47,75,47,157,41,176,34,180,18,180,8,177,2,160,3,80,6,69" />
    </map>
    <map id="t55ausencias" name="t55ausencias">
        <area class="tmap" id="m55aus" shape="rect" alt="" coords="0,0,47,234" />
    </map>

    <img src="expediente/odontograma/za.png" id="t55whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 52px; height: 239px;" />
    <img src="expediente/odontograma/za.png" class="toverlay" usemap="#t55caries" style="width: 52px; height: 239px;" />

    <?php creardiente("55","zb","zc","zd","ze","zf","zg","zh","zi","zj","zk","zl","zm","zn","zo","zp","gj1");?>



</div>


<div id="t54" class="tooth" style="left:245px;top:35px;">
    <map id="t54caries" class="tmap" name="t54caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m54D" shape="poly" alt="D" coords="7,112,12,118,13,147,8,150,4,143,3,119" />
        <area class="tmap" id="m54O" shape="poly" alt="O" coords="7,124,16,126,20,123,17,113,23,110,33,113,30,124,36,126,40,119,42,123,40,136,36,135,31,135,30,143,23,142,24,142,23,148,16,145,12,139,6,140" />
        <area class="tmap" id="m54M" shape="poly" alt="M" coords="47,112,41,117,38,143,43,150,46,140,50,117" />
        <area class="tmap" id="m54V" shape="poly" alt="V" coords="19,96,19,89,14,82,21,77,32,79,35,88,28,90,28,98,24,95" />
        <area class="tmap" id="m54P" shape="poly" alt="P" coords="11,160,14,176,33,175,32,164,22,158" />
        <area class="tmap" id="m54VC" shape="poly" alt="VC" coords="6,65,24,66,26,63,32,67,44,66,46,73,18,71,2,72" />
        <area class="tmap" id="m54PC" shape="poly" alt="PC" coords="4,187,8,193,22,190,38,192,44,188,46,182" />
    </map>
    <map id="t54corona" name="t54coronas">
        <area class="tmap" id="m54cor" shape="poly" alt="" coords="7,65,24,66,26,63,32,67,44,66,49,92,44,103,50,115,43,150,50,166,46,189,37,192,21,191,7,194,0,177,2,165,8,160,7,150,2,143,1,119,11,107,9,97,1,89,0,71" />
    </map>
    <map id="t54ausencias" name="t54ausencias">
        <area class="tmap" id="m54aus" shape="rect" alt="" coords="0,0,51,258" />
    </map>

    <img src="expediente/odontograma/zq.png" id="t54whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 263px;" />
    <img src="expediente/odontograma/zq.png" class="toverlay" usemap="#t54caries" style="width: 56px; height: 263px;" />

    <?php creardiente("54","zr","zs","zt","zu","zv","zw","zx","zy","zz","ya","yb","yc","yd","ye","yf","gj1"); ?>

</div>

<div id="t53" class="tooth" style="left:310px;top:32px;">
    <map id="t53caries" class="tmap" name="t53caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m53D" shape="poly" alt="D" coords="6,95,11,103,8,116,5,119,5,144,10,156,12,170,9,174,1,160,2,108"  />
        <area class="tmap" id="m53O" shape="poly" alt="O" coords="13,121,18,117,29,117,35,125,35,139,29,146,18,146,13,140,12,131"  />
        <area class="tmap" id="m53M" shape="poly" alt="M" coords="41,96,36,102,39,114,42,122,42,142,39,151,36,170,39,178,46,155,45,112"  />
        <area class="tmap" id="m53V" shape="poly" alt="V" coords="19,95,29,94,34,103,29,112,17,112,14,101"  />
        <area class="tmap" id="m53P" shape="poly" alt="P" coords="8,151,15,156,21,144,32,145,35,152,40,159,34,173,28,172,19,178,8,164,6,154"  />
        <area class="tmap" id="m53VC" shape="poly" alt="VC" coords="10,87,13,90,19,84,24,82,31,85,38,88,34,80,26,76,15,79"  />
        <area class="tmap" id="m53PC" shape="poly" alt="PC" coords="11,179,16,187,24,190,32,188,39,179,33,177,30,183,22,183,15,176"  />
    </map>
    <map id="t53corona" name="t53coronas">
        <area class="tmap" id="m53cor" shape="poly" alt="" coords="1,106,11,84,20,77,31,77,37,85,45,116,45,159,39,183,27,189,16,187,10,179,1,158,2,127"  />
    </map>
    <map id="t53ausencias" name="t53ausencias">
        <area class="tmap" id="m53aus" shape="rect" alt="" coords="0,0,48,265" />
    </map>

    <img src="expediente/odontograma/cc.png" id="t53whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 49px; height: 266px;" />
    <img src="expediente/odontograma/cc.png" class="toverlay" usemap="#t53caries" style="width: 49px; height: 266px;" />

    <?php creardiente("53","cd","cf","ch","cj","cl","cn","cp","ce","cg","ci","ck","cm","co","cq","cr","gj1"); ?>

</div>


<div id="t52" class="tooth" style="left:362px;top:57px;">
    <map id="t52caries" class="tmap" name="t52caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m52D" shape="poly" alt="D" coords="5,74,9,79,7,91,8,99,5,114,7,127,10,137,7,144,3,134,2,87" />
        <area class="tmap" id="m52O" shape="poly" alt="O" coords="9,104,11,99,25,99,28,106,28,114,22,118,9,117,8,107" />
        <area class="tmap" id="m52M" shape="poly" alt="M" coords="29,73,25,79,27,89,28,113,28,134,31,142,33,141,34,116,33,85" />
        <area class="tmap" id="m52V" shape="poly" alt="V" coords="13,79,21,79,25,87,21,94,11,94,9,85" />
        <area class="tmap" id="m52P" shape="poly" alt="P" coords="6,121,9,121,13,130,19,133,24,127,26,119,29,120,29,135,23,147,12,141,6,129" />
        <area class="tmap" id="m52VC" shape="poly" alt="VC" coords="6,71,11,70,14,65,21,65,26,70,31,71,25,61,17,59,10,63"  />
        <area class="tmap" id="m52PC" shape="poly" alt="PC" coords="8,144,12,144,18,149,23,150,28,145,32,145,32,150,26,155,18,155,11,150" />
    </map>
    <map id="t52corona" name="t52coronas">
        <area class="tmap" id="m52cor" shape="poly" alt="" coords="2,79,8,66,19,60,27,64,31,74,33,95,33,125,32,146,29,152,24,155,14,153,5,140,1,125"  />
    </map>
    <map id="t52ausencias" name="t52ausencias">
        <area class="tmap" id="m52aus" shape="rect" alt="" coords="0,0,36,216" />
    </map>

    <img src="expediente/odontograma/cs.png" id="t52whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 37px; height: 217px;" />
    <img src="expediente/odontograma/cs.png" class="toverlay" usemap="#t52caries" style="width: 37px; height: 217px;" />

    <?php creardiente("52","ct","cv","cx","cz","db","dd","df","cu","cw","cy","da","dc","de","dg","dh","gj1"); ?>

</div>


<div id="t51" class="tooth" style="left:409px;top:50px;">
    <map id="t51caries" class="tmap" name="t51caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m51D" shape="poly" alt="D" coords="6,85,10,90,8,104,8,119,9,137,11,145,10,152,2,137,1,98" />
        <area class="tmap" id="m51O" shape="poly" alt="O" coords="11,111,16,105,32,105,35,115,34,122,17,125,10,119" />
        <area class="tmap" id="m51M" shape="poly" alt="M" coords="37,83,33,89,35,101,36,113,37,130,34,143,39,149,41,135,40,99" />
        <area class="tmap" id="m51V" shape="poly" alt="V" coords="16,84,28,84,32,92,28,101,14,101,11,92" />
        <area class="tmap" id="m51P" shape="poly" alt="P" coords="8,127,15,135,19,139,29,139,33,124,38,125,35,146,32,151,17,152,10,143,6,130" />
        <area class="tmap" id="m51VC" shape="poly" alt="VC" coords="9,79,14,78,19,72,28,72,33,76,38,78,36,70,29,66,20,66,13,70" />
        <area class="tmap" id="m51PC" shape="poly" alt="PC" coords="9,150,15,151,21,157,27,158,32,156,35,152,39,151,38,157,32,164,24,165,16,160,12,155" />
    </map>
    <map id="t51corona" name="t51coronas">
        <area class="tmap" id="m51cor" shape="poly" alt="" coords="1,98,10,74,19,66,32,67,38,76,41,106,42,140,37,157,31,164,20,163,8,149,1,127" />
    </map>
    <map id="t51ausencias" name="t51ausencias">
        <area class="tmap" id="m51aus" shape="rect" alt="" coords="0,0,44,230" />
    </map>

    <img src="expediente/odontograma/di.png" id="t51whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 45px; height: 231px;" />
    <img src="expediente/odontograma/di.png" class="toverlay" usemap="#t51caries" style="width: 45px; height: 231px;" />

    <?php creardiente("51","dj","dl","dn","dp","dr","dt","dv","dk","dm","do","dq","ds","du","dw","dx","gj1"); ?>

</div>


<div id="t61" class="tooth" style="left:464px;top:50px;">
    <map id="t61caries" class="tmap" name="t61caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m61D" shape="poly" alt="D" coords="39,85,35,90,37,104,37,119,36,137,34,145,35,152,43,137,44,98" />
        <area class="tmap" id="m61O" shape="poly" alt="O" coords="34,111,29,105,13,105,10,115,11,122,28,125,35,119" />
        <area class="tmap" id="m61M" shape="poly" alt="M" coords="8,83,12,89,10,101,9,113,8,130,11,143,6,149,4,135,5,99" />
        <area class="tmap" id="m61V" shape="poly" alt="V" coords="29,84,17,84,13,92,17,101,31,101,34,92" />
        <area class="tmap" id="m61P" shape="poly" alt="P" coords="37,127,30,135,26,139,16,139,12,124,7,125,10,146,13,151,28,152,35,143,39,130" />
        <area class="tmap" id="m61VC" shape="poly" alt="VC" coords="36,79,31,78,26,72,17,72,12,76,7,78,9,70,16,66,25,66,32,70" />
        <area class="tmap" id="m61PC" shape="poly" alt="PC" coords="36,150,30,151,24,157,18,158,13,156,10,152,6,151,7,157,13,164,21,165,29,160,33,155" />
    </map>
    <map id="t61corona" name="t61coronas">
        <area class="tmap" id="m61cor" shape="poly" alt="" coords="44,98,35,74,26,66,13,67,7,76,4,106,3,140,8,157,14,164,25,163,37,149,44,127" />
    </map>
    <map id="t61ausencias" name="t61ausencias">
        <area class="tmap" id="m61aus" shape="rect" alt="" coords="0,0,44,230" />
    </map>

    <img src="expediente/odontograma/dy.png" id="t61whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 45px; height: 231px;" />
    <img src="expediente/odontograma/dy.png" class="toverlay" usemap="#t61caries" style="width: 45px; height: 231px;" />

    <?php creardiente("61","dz","eb","ed","ef","eh","ej","el","ea","ec","ee","eg","ei","ek","em","en","gj1"); ?>

</div>


<div id="t62" class="tooth" style="left:511px;top:57px;">
    <map id="t62caries" class="tmap" name="t62caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m62D" shape="poly" alt="D" coords="32,74,28,79,30,91,29,99,32,114,30,127,27,137,30,144,34,134,35,87" />
        <area class="tmap" id="m62O" shape="poly" alt="O" coords="28,104,26,99,12,99,9,106,9,114,15,118,28,117,29,107" />
        <area class="tmap" id="m62M" shape="poly" alt="M" coords="8,73,12,79,10,89,9,113,9,134,6,142,4,141,3,116,4,85" />
        <area class="tmap" id="m62V" shape="poly" alt="V" coords="24,79,16,79,12,87,16,94,26,94,28,85" />
        <area class="tmap" id="m62P" shape="poly" alt="P" coords="31,121,28,121,24,130,18,133,13,127,11,119,8,120,8,135,14,147,25,141,31,129" />
        <area class="tmap" id="m62VC" shape="poly" alt="VC" coords="31,71,26,70,23,65,16,65,11,70,6,71,12,61,20,59,27,63"  />
        <area class="tmap" id="m62PC" shape="poly" alt="PC" coords="29,144,25,144,19,149,14,150,9,145,5,145,5,150,11,155,19,155,26,150" />
    </map>
    <map id="t62corona" name="t62coronas">
        <area class="tmap" id="m62cor" shape="poly" alt="" coords="35,79,29,66,18,60,10,64,6,74,4,95,4,125,5,146,8,152,13,155,23,153,32,140,36,125"  />
    </map>
    <map id="t62ausencias" name="t62ausencias">
        <area class="tmap" id="m62aus" shape="rect" alt="" coords="0,0,36,216" />
    </map>

    <img src="expediente/odontograma/eo.png" id="t62whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 37px; height: 217px;" />
    <img src="expediente/odontograma/eo.png" class="toverlay" usemap="#t62caries" style="width: 37px; height: 217px;" />

    <?php creardiente("62","ep","er","et","ev","ex","ez","fb","eq","es","eu","ew","ey","fa","fc","fd","gj1"); ?>

</div>


<div id="t63" class="tooth" style="left:558px;top:32px;">
    <map id="t63caries" class="tmap" name="t63caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m63D" shape="poly" alt="D" coords="43,95,38,103,41,116,44,119,44,144,39,156,37,170,40,174,48,160,47,108" />
        <area class="tmap" id="m63O" shape="poly" alt="O" coords="36,121,31,117,20,117,14,125,14,139,20,146,31,146,36,140,37,131" />
        <area class="tmap" id="m63M" shape="poly" alt="M" coords="8,96,13,102,10,114,7,122,7,142,10,151,13,170,10,178,3,155,4,112" />
        <area class="tmap" id="m63V" shape="poly" alt="V" coords="30,95,20,94,15,103,20,112,32,112,35,101" />
        <area class="tmap" id="m63P" shape="poly" alt="P" coords="41,151,34,156,28,144,17,145,14,152,9,159,15,173,21,172,30,178,41,164,43,154" />
        <area class="tmap" id="m63VC" shape="poly" alt="VC" coords="39,87,36,90,30,84,25,82,18,85,11,88,15,80,23,76,34,79" />
        <area class="tmap" id="m63PC" shape="poly" alt="PC" coords="38,179,33,187,25,190,17,188,10,179,16,177,19,183,27,183,34,176" />
    </map>
    <map id="t63corona" name="t63coronas">
        <area class="tmap" id="m63cor" shape="poly" alt="" coords="48,106,38,84,29,77,18,77,12,85,4,116,4,159,10,183,22,189,33,187,39,179,48,158,47,127" />
    </map>
    <map id="t63ausencias" name="t63ausencias">
        <area class="tmap" id="m63aus" shape="rect" alt="" coords="0,0,48,265" />
    </map>

    <img src="expediente/odontograma/fe.png" id="t63whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 49px; height: 266px;" />
    <img src="expediente/odontograma/fe.png" class="toverlay" usemap="#t63caries" style="width: 49px; height: 266px;" />

    <?php creardiente("63","ff","fh","fj","fl","fn","fp","fr","fg","fi","fk","fm","fo","fq","fs","ft","gj1"); ?>

</div>


<div id="t64" class="tooth" style="left:614px;top:35px;">
    <map id="t64caries" class="tmap" name="t64caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m64D" shape="poly" alt="D" coords="48,112,43,118,42,147,47,150,51,143,52,119" />
        <area class="tmap" id="m64O" shape="poly" alt="O" coords="48,124,39,126,35,123,38,113,32,110,22,113,25,124,19,126,15,119,13,123,15,136,19,135,24,135,25,143,32,142,31,142,32,148,39,145,43,139,49,140" />
        <area class="tmap" id="m64M" shape="poly" alt="M" coords="8,112,14,117,17,143,12,150,9,140,5,117" />
        <area class="tmap" id="m64V" shape="poly" alt="V" coords="36,96,36,89,41,82,34,77,23,79,20,88,27,90,27,98,31" />
        <area class="tmap" id="m64P" shape="poly" alt="P" coords="44,160,41,176,22,175,23,164,33,158" />
        <area class="tmap" id="m64PC" shape="poly" alt="PC" coords="51,187,47,193,33,190,17,192,11,188,9,182" />
        <area class="tmap" id="m64VC" shape="poly" alt="VC" coords="49,65,31,66,29,63,23,67,11,66,9,73,37,71,53,72" />
    </map>
    <map id="t64corona" name="t64coronas">
        <area class="tmap" id="m64cor" shape="poly" alt="" coords="48,65,31,66,29,63,23,67,11,66,6,92,11,103,5,115,12,150,5,166,9,189,18,192,34,191,48,194,55,177,53,165,47,160,48,150,53,143,54,119,44,107,46,97,54,89,55,71" />
    </map>
    <map id="t64ausencias" name="t64ausencias">
        <area class="tmap" id="m64aus" shape="rect" alt="" coords="0,0,51,258" />
    </map>

    <img src="expediente/odontograma/hq.png" id="t64whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 263px;" />
    <img src="expediente/odontograma/hq.png" class="toverlay" usemap="#t64caries" style="width: 56px; height: 263px;" />

    <?php creardiente("64","hr","hs","ht","hu","hv","hw","hx","hy","hz","ia","ib","ic","id","ie","if","gj1"); ?>

</div>


<div id="t65" class="tooth" style="left:670px;top:50px;">
    <map id="t65caries" class="tmap" name="t65caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m65D" shape="poly" alt="D" coords="40,101,46,100,46,113,42,131,35,127,38,113,38,105" />
        <area class="tmap" id="m65O" shape="poly" alt="O" coords="17,97,36,98,38,112,36,126,31,132,17,132,13,122,12,102" />
        <area class="tmap" id="m65M" shape="poly" alt="M" coords="6,101,12,105,13,122,8,129,2,118,1,105" />
        <area class="tmap" id="m65V" shape="poly" alt="V" coords="16,68,27,65,33,72,28,80,29,87,22,83,15,87,17,78" />
        <area class="tmap" id="m65P" shape="poly" alt="P" coords="9,149,7,151,9,164,12,168,19,168,17,155,23,154,28,156,31,153,37,153,39,157,43,157,46,152,38,145,37,153,31,153,27,148,19,148,17,143,13,146" />
        <area class="tmap" id="m65PC" shape="poly" alt="PC" coords="7,175,14,178,22,175,30,175,33,178,39,176,41,172,35,173,25,171,14,174,5,172" />
        <area class="tmap" id="m65VC" shape="poly" alt="VC" coords="8,55,4,61,45,63,42,55,28,54,23,51,16,56" />
    </map>
    <map id="t65corona" name="t65coronas">
        <area class="tmap" id="m65cor" shape="poly" alt="" coords="9,57,22,56,44,59,47,75,47,157,41,176,34,180,18,180,8,177,2,160,3,80,6,69" />
    </map>
    <map id="t65ausencias" name="t65ausencias">
        <area class="tmap" id="m65aus" shape="rect" alt="" coords="0,0,47,234" />
    </map>

    <img src="expediente/odontograma/ig.png" id="t65whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 52px; height: 239px;" />
    <img src="expediente/odontograma/ig.png" class="toverlay" usemap="#t65caries" style="width: 52px; height: 239px;" />

    <?php creardiente("65","ih","ii","ij","ik","il","im","in","io","ip","iq","ir","is","it","iu","iv","gj1"); ?>

</div>


<div id="m85" class="tooth" style="left:192px;top:350px;">
    <map id="m85caries" class="tmap" name="m85caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m85D" shape="poly" alt="D" coords="4,98,8,102,7,113,10,122,6,129,2,123,1,105"  />
        <area class="tmap" id="m85O" shape="poly" alt="O" coords="8,104,12,104,15,107,19,107,20,97,26,97,27,107,36,107,39,103,42,108,42,121,39,122,35,116,27,116,28,128,21,128,19,115,10,121,6,112"  />
        <area class="tmap" id="m85M" shape="poly" alt="M" coords="43,97,39,102,43,108,43,121,40,125,46,131,51,121,48,103"  />
        <area class="tmap" id="m85V" shape="poly" alt="V" coords="20,143,24,144,27,141,28,150,32,154,30,159,24,157,18,159,16,152,19,149"  />
        <area class="tmap" id="m85P" shape="poly" alt="P" coords="20,82,25,79,30,83,31,69,20,68"  />
        <area class="tmap" id="m85VC" shape="poly" alt="VC" coords="10,172,20,171,26,173,38,169,47,170,47,164,27,167,7,167"  />
        <area class="tmap" id="m85PC" shape="poly" alt="PC" coords="12,55,25,60,36,60,40,57,47,57,48,62,36,65,25,66,10,61"  />
    </map>
    <map id="m85corona" name="m85coronas">
        <area class="tmap" id="m85cor" shape="poly" alt="" coords="4,71,12,55,26,61,35,61,41,57,47,57,51,74,49,84,49,148,46,170,38,169,28,173,16,171,10,173,3,161,2,150,3,97"  />
    </map>
    <map id="m85ausencias" name="m85ausencias">
        <area class="tmap" id="m85aus" shape="rect" alt="" coords="0,0,53,229" />
    </map>

    <img src="expediente/odontograma/iw.png" id="m85whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 54px; height: 230px;" />
    <img src="expediente/odontograma/iw.png" class="toverlay" usemap="#m85caries" style="width: 54px; height: 230px;" />

    <?php creardiente("85","ix","iy","iz","ja","jb","jc","jd","je","jf","jg","jh","ji","jj","jk","jl","gj1"); ?>

</div>


<div id="m84" class="tooth" style="left:245px;top:344px;">
    <map id="m84caries" class="tmap" name="m84caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m84D" shape="poly" alt="D" coords="6,104,9,107,6,115,7,126,8,130,5,136,1,130,2,109" />
        <area class="tmap" id="m84O" shape="poly" alt="O" coords="8,110,11,113,23,113,24,103,30,103,31,113,42,112,45,108,48,116,48,126,46,126,41,121,31,122,33,133,25,134,25,122,12,121,8,127,6,124,6,115" />
        <area class="tmap" id="m84M" shape="poly" alt="M" coords="47,103,44,106,48,115,48,126,47,132,51,138,54,132,52,106" />
        <area class="tmap" id="m84V" shape="poly" alt="V" coords="24,149,24,158,21,165,25,170,28,168,33,170,37,164,32,160,32,148,28,151" />
        <area class="tmap" id="m84P" shape="poly" alt="P" coords="22,87,26,85,30,87,30,67,22,67" />
        <area class="tmap" id="m84VC" shape="poly" alt="VC" coords="11,179,23,178,28,181,31,177,47,178,49,172,31,173,27,175,22,173,9,174" />
        <area class="tmap" id="m84PC" shape="poly" alt="PC" coords="9,61,23,62,27,59,32,62,44,62,47,67,30,66,28,64,23,66,7,66" />
    </map>
    <map id="m84corona" name="m84coronas">
        <area class="tmap" id="m84cor" shape="poly" alt="" coords="10,61,3,76,3,163,11,179,23,179,27,181,32,177,47,177,53,160,51,75,45,62,33,62,27,59,23,62" />
    </map>
    <map id="m84ausencias" name="m84ausencias">
        <area class="tmap" id="m84aus" shape="rect" alt="" coords="0,0,55,241" />
    </map>

    <img src="expediente/odontograma/jm.png" id="m84whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 242px;" />
    <img src="expediente/odontograma/jm.png" class="toverlay" usemap="#m84caries" style="width: 56px; height: 242px;" />

    <?php creardiente("84","jn","jo","jp","jq","jr","js","jt","ju","jv","jw","jx","jy","jz","ka","kb","gj1"); ?>

</div>



<div id="m83" class="tooth" style="left:310px;top:338px;">
    <map id="m83caries" class="tmap" name="m83caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m83D" shape="poly" alt="D" coords="7,81,11,85,6,106,8,114,7,131,7,143,12,154,15,164,9,167,8,159,2,148,2,98" />
        <area class="tmap" id="m83O" shape="poly" alt="O" coords="13,115,19,112,29,112,31,116,31,128,25,135,16,134,12,127" />
        <area class="tmap" id="m83M" shape="poly" alt="M" coords="31,82,28,86,33,107,34,133,32,143,27,162,31,168,35,159,38,141,38,103,35,89" />
        <area class="tmap" id="m83V" shape="poly" alt="V" coords="16,139,28,138,30,147,26,156,14,156,10,146" />
        <area class="tmap" id="m83P" shape="poly" alt="P" coords="6,107,11,106,14,99,18,109,28,108,33,106,27,84,24,79,13,81,7,97" />
        <area class="tmap" id="m83VC" shape="poly" alt="VC" coords="9,166,16,164,19,169,24,168,27,162,33,165,27,174,23,176,13,176" />
        <area class="tmap" id="m83PC" shape="poly" alt="PC" coords="6,81,12,84,15,78,23,77,28,84,33,82,28,71,18,69,10,72" />
    </map>
    <map id="m83corona" name="m83coronas">
        <area class="tmap" id="m83cor" shape="poly" alt="" coords="7,76,2,98,3,149,8,160,8,168,15,175,25,175,32,168,37,150,38,109,32,82,27,73,16,69" />
    </map>
    <map id="m83ausencias" name="m83ausencias">
        <area class="tmap" id="m83aus" shape="rect" alt="" coords="0,0,40,247" />
    </map>

    <img src="expediente/odontograma/ly.png" id="m83whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 41px; height: 248px;" />
    <img src="expediente/odontograma/ly.png" class="toverlay" usemap="#m74caries" style="width: 41px; height: 248px;" />

    <?php creardiente("83","lz","ma","mb","mc","md","me","mf","mg","mh","mi","mj","mk","ml","mm","mn","gj1"); ?>

</div>


<div id="m82" class="tooth" style="left:361px;top:354px;">
    <map id="m82caries" class="tmap" name="m82caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m82D" shape="poly" alt="D" coords="4,72,10,77,6,99,8,133,10,140,6,143,2,132,2,82" />
        <area class="tmap" id="m82O" shape="poly" alt="O" coords="9,107,11,99,24,99,26,108,24,120,10,119" />
        <area class="tmap" id="m82M" shape="poly" alt="M" coords="26,71,22,75,25,95,26,108,24,134,23,141,27,146,30,122,30,89" />
        <area class="tmap" id="m82V" shape="poly" alt="V" coords="11,122,22,122,24,130,22,140,11,140,8,129" />
        <area class="tmap" id="m82P" shape="poly" alt="P" coords="6,94,10,93,14,80,19,81,21,94,27,92,23,72,9,71,5,90" />
        <area class="tmap" id="m82VC" shape="poly" alt="VC" coords="6,143,10,141,15,149,19,149,23,143,28,147,24,154,18,156,8,150" />
        <area class="tmap" id="m82PC" shape="poly" alt="PC" coords="5,71,9,72,13,66,19,66,22,72,26,71,23,62,17,59,9,61" />
    </map>
    <map id="m82corona" name="m82coronas">
        <area class="tmap" id="m82cor" shape="poly" alt="" coords="1,79,7,65,13,60,20,60,26,67,29,89,29,128,26,150,22,155,14,155,6,143,1,124" />
    </map>
    <map id="m82ausencias" name="m82ausencias">
        <area class="tmap" id="m82aus" shape="rect" alt="" coords="0,0,32,215" />
    </map>

    <img src="expediente/odontograma/mo.png" id="m82whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 33px; height: 216px;" />
    <img src="expediente/odontograma/mo.png" class="toverlay" usemap="#m74caries" style="width: 33px; height: 216px;" />

    <?php creardiente("82","mp","mq","mr","ms","mt","mu","mv","mw","mx","my","mz","na","nb","nc","nd","gj1"); ?>

</div>


<div id="m81" class="tooth" style="left:419px;top:359px;">
    <map id="m81caries" class="tmap" name="m81caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m81D" shape="poly" alt="D" coords="5,68,9,70,5,93,6,116,9,133,4,134,1,112,1,83" />
        <area class="tmap" id="m81O" shape="poly" alt="O" coords="7,100,10,93,19,94,20,102,18,111,8,111" />
        <area class="tmap" id="m81M" shape="poly" alt="M" coords="24,68,20,72,20,132,24,133,27,108,26,83" />
        <area class="tmap" id="m81V" shape="poly" alt="V" coords="9,114,18,114,19,121,17,132,10,132,8,120" />
        <area class="tmap" id="m81P" shape="poly" alt="P" coords="5,91,10,88,12,79,15,79,16,89,22,90,20,69,8,68" />
        <area class="tmap" id="m81VC" shape="poly" alt="VC" coords="4,135,9,134,12,140,16,141,19,133,24,134,22,144,16,149,10,148,6,142" />
        <area class="tmap" id="m81PC" shape="poly" alt="PC" coords="5,66,9,67,13,63,17,63,19,67,24,67,22,59,17,55,10,56,6,61" />
    </map>
    <map id="m81corona" name="m81coronas">
        <area class="tmap" id="m81cor" shape="poly" alt="" coords="6,62,11,56,19,55,23,61,25,85,25,116,22,143,17,148,10,148,5,141,1,109,2,78" />
    </map>
    <map id="m81ausencias" name="m81ausencias">
        <area class="tmap" id="m81aus" shape="rect" alt="" coords="0,0,28,206" />
    </map>

    <img src="expediente/odontograma/ne.png" id="m81whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 29px; height: 207px;" />
    <img src="expediente/odontograma/ne.png" class="toverlay" usemap="#m81caries" style="width: 29px; height: 207px;" />

    <?php creardiente("81","nf","ng","nh","ni","nj","nk","nl","nm","nn","no","np","nq","nr","ns","nt","gj1"); ?>

</div>


<div id="m71" class="tooth" style="left:460px;top:359px;">
    <map id="m71caries" class="tmap" name="m71caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m71D" shape="poly" alt="D" coords="23,68,19,70,23,93,22,116,19,133,24,134,27,112,27,83" />
        <area class="tmap" id="m71O" shape="poly" alt="O" coords="21,100,18,93,9,94,8,102,10,111,20,111" />
        <area class="tmap" id="m71M" shape="poly" alt="M" coords="4,68,8,72,8,132,4,133,1,108,2,83" />
        <area class="tmap" id="m71V" shape="poly" alt="V" coords="19,114,10,114,9,121,11,132,18,132,20,120" />
        <area class="tmap" id="m71P" shape="poly" alt="P" coords="23,91,18,88,16,79,13,79,12,89,6,90,8,69,20,68" />
        <area class="tmap" id="m71VC" shape="poly" alt="VC" coords="24,135,19,134,16,140,12,141,9,133,4,134,6,144,12,149,18,148,22,142" />
        <area class="tmap" id="m71PC" shape="poly" alt="PC" coords="23,66,19,67,15,63,11,63,9,67,4,67,6,59,11,55,18,56,22,61" />
    </map>
    <map id="m71corona" name="m71coronas">
        <area class="tmap" id="m71cor" shape="poly" alt="" coords="22,62,17,56,9,55,5,61,3,85,3,116,6,143,11,148,18,148,23,141,27,109,26,78" />
    </map>
    <map id="m71ausencias" name="m71ausencias">
        <area class="tmap" id="m71aus" shape="rect" alt="" coords="0,0,28,206" />
    </map>

    <img src="expediente/odontograma/oa.png" id="m71whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 29px; height: 207px;" />
    <img src="expediente/odontograma/oa.png" class="toverlay" usemap="#m74caries" style="width: 29px; height: 207px;" />

    <?php creardiente("71","ob","oc","od","oe","of","og","oh","oi","oj","ok","ol","om","on","oo","op","gj1"); ?>

</div>


<div id="m72" class="tooth" style="left:512px;top:354px;">
    <map id="m72caries" class="tmap" name="m72caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m72D" shape="poly" alt="D" coords="28,72,22,77,26,99,24,133,22,140,26,143,30,132,30,82" />
        <area class="tmap" id="m72O" shape="poly" alt="O" coords="23,107,21,99,8,99,6,108,8,120,22,119" />
        <area class="tmap" id="m72M" shape="poly" alt="M" coords="6,71,10,75,7,95,6,108,8,134,9,141,5,146,2,122,2,89" />
        <area class="tmap" id="m72V" shape="poly" alt="V" coords="21,122,10,122,8,130,10,140,21,140,24,129" />
        <area class="tmap" id="m72P" shape="poly" alt="P" coords="26,94,22,93,18,80,13,81,11,94,5,92,9,72,23,71,27,90" />
        <area class="tmap" id="m72VC" shape="poly" alt="VC" coords="26,143,22,141,17,149,13,149,9,143,4,147,8,154,14,156,24,150" />
        <area class="tmap" id="m72PC" shape="poly" alt="PC" coords="27,71,23,72,19,66,13,66,10,72,6,71,9,62,15,59,23,61" />
    </map>
    <map id="m72corona" name="m72coronas">
        <area class="tmap" id="m72cor" shape="poly" alt="" coords="31,79,25,65,19,60,12,60,6,67,3,89,3,128,6,150,10,155,18,155,26,143,31,124" />
    </map>
    <map id="m72ausencias" name="m72ausencias">
        <area class="tmap" id="m72aus" shape="rect" alt="" coords="0,0,32,215" />
    </map>

    <img src="expediente/odontograma/pa.png" id="m72whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 33px; height: 216px;" />
    <img src="expediente/odontograma/pa.png" class="toverlay" usemap="#m74caries" style="width: 33px; height: 216px;" />

    <?php creardiente("72","pb","pc","pd","pe","pf","pg","ph","pi","pj","pk","pl","pm","pn","po","pp","gj1"); ?>

</div>

<div id="m73" class="tooth" style="left:558px;top:338px;">
    <map id="m73caries" class="tmap" name="m73caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m73D" shape="poly" alt="D" coords="34,81,30,85,35,106,33,114,34,131,34,143,29,154,26,164,32,167,33,159,39,148,39,98" />
        <area class="tmap" id="m73O" shape="poly" alt="O" coords="28,115,22,112,12,112,10,116,10,128,16,135,25,134,29,127" />
        <area class="tmap" id="m73M" shape="poly" alt="M" coords="10,82,13,86,8,107,7,133,9,143,14,162,10,168,6,159,3,141,3,103,6,89" />
        <area class="tmap" id="m73V" shape="poly" alt="V" coords="25,139,13,138,11,147,15,156,27,156,31,146" />
        <area class="tmap" id="m73P" shape="poly" alt="P" coords="35,107,30,106,27,99,23,109,13,108,8,106,14,84,17,79,28,81,34,97" />
        <area class="tmap" id="m73VC" shape="poly" alt="VC" coords="32,166,25,164,22,169,17,168,14,162,8,165,14,174,18,176,28,176" />
        <area class="tmap" id="m73PC" shape="poly" alt="PC" coords="35,81,29,84,26,78,18,77,13,84,8,82,13,71,23,69,31,72" />
    </map>
    <map id="m73corona" name="m73coronas">
        <area class="tmap" id="m73cor" shape="poly" alt="" coords="34,76,39,98,38,149,33,160,33,168,26,175,16,175,9,168,4,150,3,109,9,82,14,73,25,69" />
    </map>
    <map id="m73ausencias" name="m73ausencias">
        <area class="tmap" id="m73aus" shape="rect" alt="" coords="0,0,40,247" />
    </map>

    <img src="expediente/odontograma/qa.png" id="m73whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 41px; height: 248px;" />
    <img src="expediente/odontograma/qa.png" class="toverlay" usemap="#m74caries" style="width: 41px; height: 248px;" />

    <?php creardiente("73","qb","qc","qd","qe","qf","qg","qh","qi","qj","qk","ql","qm","qn","qo","qp","gj1"); ?>

</div>


<div id="m74" class="tooth" style="left:610px;top:344px;">
    <map id="m74caries" class="tmap" name="m74caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m74D" shape="poly" alt="D" coords="49,104,46,107,49,115,48,126,47,130,50,136,54,130,53,109" />
        <area class="tmap" id="m74O" shape="poly" alt="O" coords="47,110,44,113,32,113,31,103,25,103,24,113,13,112,10,108,7,116,7,126,9,126,14,121,24,122,22,133,30,134,30,122,43,121,47,127,49,124,49,115" />
        <area class="tmap" id="m74M" shape="poly" alt="M" coords="8,103,11,106,7,115,7,126,8,132,4,138,1,132,3,106" />
        <area class="tmap" id="m74V" shape="poly" alt="V" coords="31,149,31,158,34,165,30,170,27,168,22,170,18,164,23,160,23,148,27,151" />
        <area class="tmap" id="m74P" shape="poly" alt="P" coords="33,87,29,85,25,87,25,67,33,67" />
        <area class="tmap" id="m74VC" shape="poly" alt="VC" coords="44,179,32,178,27,181,24,177,8,178,6,172,24,173,28,175,33,173,46,174" />
        <area class="tmap" id="m74PC" shape="poly" alt="PC" coords="46,61,32,62,28,59,23,62,11,62,8,67,25,66,27,64,32,66,48,66" />
    </map>
    <map id="m74corona" name="m74coronas">
        <area class="tmap" id="m74cor" shape="poly" alt="" coords="45,61,52,76,52,163,44,179,32,179,28,181,23,177,8,177,2,160,4,75,10,62,22,62,28,59,32,62" />
    </map>
    <map id="m74ausencias" name="m74ausencias">
        <area class="tmap" id="m74aus" shape="rect" alt="" coords="0,0,55,241" />
    </map>

    <img src="expediente/odontograma/ua.png" id="m74whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 56px; height: 242px;" />
    <img src="expediente/odontograma/ua.png" class="toverlay" usemap="#m74caries" style="width: 56px; height: 242px;" />

    <?php creardiente("74","ub","uc","ud","ue","uf","ug","uh","ui","uj","uk","ul","um","un","uo","up","gj1"); ?>

</div>


<div id="t75" class="tooth" style="left:665px;top:350px;">
    <map id="t75caries" class="tmap" name="t75caries" style="position:relative; z-index: 999;">
        <area class="tmap" id="m75D" shape="poly" alt="D" coords="49,98,45,102,46,113,43,122,47,129,51,123,52,105"  />
        <area class="tmap" id="m75O" shape="poly" alt="O" coords="45,104,41,104,38,107,34,107,33,97,27,97,26,107,17,107,14,103,11,108,11,121,14,122,18,116,26,116,25,128,32,128,34,115,43,121,47,112"  />
        <area class="tmap" id="m75M" shape="poly" alt="M" coords="10,97,14,102,10,108,10,121,13,125,7,131,2,121,5,103"  />
        <area class="tmap" id="m75V" shape="poly" alt="V" coords="33,143,29,144,26,141,25,150,21,154,23,159,29,157,35,159,37,152,34,149"  />
        <area class="tmap" id="m75P" shape="poly" alt="P" coords="33,82,28,79,23,83,22,69,33,68"  />
        <area class="tmap" id="m75VC" shape="poly" alt="VC" coords="43,172,33,171,27,173,15,169,6,170,6,164,26,167,46,167"  />
        <area class="tmap" id="m75PC" shape="poly" alt="PC" coords="41,55,28,60,17,60,13,57,6,57,5,62,17,65,28,66,43,61"  />
    </map>
    <map id="t75corona" name="t75coronas">
        <area class="tmap" id="m75cor" shape="poly" alt="" coords="49,71,41,55,27,61,18,61,12,57,6,57,2,74,4,84,4,148,7,170,15,169,25,173,37,171,43,173,50,161,51,150,50,97"  />
    </map>
    <map id="t75ausencias" name="t75ausencias">
        <area class="tmap" id="m75aus" shape="rect" alt="" coords="0,0,53,229" />
    </map>

    <img src="expediente/odontograma/va.png" id="t75whole" style="position: relative; z-index:0; left: 0px; top:0px; width: 54px; height: 230px;" />
    <img src="expediente/odontograma/va.png" class="toverlay" usemap="#t75caries" style="width: 54px; height: 230px;" />

    <?php creardiente("75","vb","vc","vd","ve","vf","vg","vh","vi","vj","vk","vl","vm","vn","vo","vp","gj1"); ?>
</div>

<div style="position:absolute; top:600px; border-top: 2px solid #ffffff; text-align:center;color: #ffffff; font-family: sans-serif; font-weight: bolder; width:100%;">
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 53px;"></div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;"></div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;"></div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">8.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">8.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">8.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">8.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">8.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">7.1</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 45px;">7.2</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 55px;">7.3</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 43px;">7.4</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 40px;">7.5</div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 65px;"></div>
    <div style="border-right: 2px solid #ffffff; padding-top:7px; display:inline-block; width: 57px;"></div>
    <div style="padding-top:7px; display:inline-block; width: 53px;"></div>
</div>
</div>
<input type="hidden" name="odontograma" id="odontogramainput" value="" />


</div>
<div id="toothinfo"></div>