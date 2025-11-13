<?php
defined('_JEXEC') or die;
    ?>
    <script type="text/javascript">
    $(document).ready(function() {
        //$("body").queryLoader2({percentage:true, backgroundColor:"#336699"});
        $('.edit').editable('administracion/update.php', {style:'inherit',indicator:'Actualizando...',tooltip:'Click para actualizar...',onblur:'submit'});
//        $('.edit_area').editable('administracion/update.php', {type:'textarea',indicator:'Actualizando...',tooltip:'Click para actualizar...',submit:'OK',cancel:'X'});
        $('.edit_area').editable('administracion/update.php', {type:'wysiwyg',indicator:'Actualizando...',tooltip:'Click para actualizar...',onblur    : 'ignore',submit:'OK',cancel:'X'});
        $('.edit_archivo').editable('administracion/update.php',
            {type:'ajaxupload',indicator:'Actualizando...',tooltip:'Click para actualizar...',submit:'OK',cancel:'X'});
    });
    </script>

<?php
    include("db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    if ($sql){
        $sql = mysqli_query("SELECT * FROM practica WHERE id='$practica_id'");
        $row = mysql_fetch_assoc($sql);
    
?>

    <div id="diveditsucursalplaceholder">
        <div id="diveditsucursal">
            <form id="formeditsucursal" method="post">
                <table style="margin-left:20px;">
                    <tr><th style="padding:5px;" class="adminth">Nombre comercial o raz&oacute;n social:</th>
                    <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2" class="edit" id="nombre"><?php echo utf8_encode($row["nombre"]); ?></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">RFC:</th>
                    <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2" class="edit" id="rfc"><?php echo utf8_encode($row["rfc"]); ?></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Direcci&oacute;n principal:</th>
                    <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2" class="edit" id="direccion"><?php echo utf8_encode($row["direccion"]); ?></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Tel&eacute;fono:</th>
                    <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2" class="edit" id="telefono"><?php echo utf8_encode($row["telefono"]); ?></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Logo:</th>
                    <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2">
                        <?php echo ($row["logo"]==''?'':'<img src="img/'.$row["logo"].'" border="0" width="50%" >') ;?>

                    </td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Archivo:</th>
                    <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2" class="edit_archivo" id="logo">
                        <?php echo $row["logo"]; ?></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Plan:</th>
                        <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2" class="edit_area" id="plan"><?php echo ($row["plan"]); ?></td>
                    </tr>
                    <tr><th style="padding:5px;" class="adminth">Ticket:</th>
                        <td style="padding:5px;border:1px solid black;background-color:#ddd;" colspan="2" class="edit_area" id="ticket"><?php echo ($row["ticket"]); ?></td>
                    </tr>

                </table>
            </form>
        </div>
        <div id="saveeditsucursal" class="btn btn-primary btn-mini" style="display:none;">Guardar</div>
    </div>

<script type="text/javascript">$("a[data-toggle=popover]").clickover({html:true}).click(function(e){e.preventDefault()});</script>

        <SCRIPT language="JavaScript" type="text/JavaScript">



            /* This function is called when user selects file in file dialog */
            function jsUpload(upload_field)
            {
                // this is just an example of checking file extensions
                // if you do not need extension checking, remove
                // everything down to line
                // upload_field.form.submit();

                var re_text = /\.gif|\.png|\.jpg|\.bmp|\.pic/i;

                var filename = upload_field.value;

                /* Checking file type */
                if (filename.search(re_text) == -1)
                {
                    alert("El archivo no es de la extension valida, las extensiones validas son(gif, jpg, png, bmp)");
                    if(upload_field.name=="file"){
                        document.getElementById("file").value="";
                    }else {
                        document.getElementById("file2").value="";
                    }

                    return false;
                } else {

                    if(upload_field.name=="file"){
                        var fn = document.getElementById("file").value;
                    }else {
                        var fn = document.getElementById("file2").value;
                    }
                    if (fn == ""){

                        if(upload_field.name=="file"){
                            document.getElementById("filename").value = "";
                        }else {
                            document.getElementById("filename2").value = "";
                        }

                    } else {
                        var filename = fn.match(/[\/|\\\\]([^\\\\\/]+)$/);
                        if (filename==null)
                            filename = fn; //opera...
                        else
                            filename = filename[1];
                    }

                    if(upload_field.name=="file"){
                        document.getElementById("filename").value = filename;
                    }else {
                        document.getElementById("filename2").value = filename;
                    }


                }
                return true;
            }


        </SCRIPT>
    <?php } ?>