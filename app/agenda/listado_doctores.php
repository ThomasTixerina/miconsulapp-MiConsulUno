<?php
include("../db.php");
include("../codigos.php");
?>
<?php
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
$user_id = $row["id"];
$limit=45;
$q=htmlspecialchars_decode($_REQUEST['q']);
$listsucursal=htmlspecialchars_decode($_REQUEST['listsucursal']);
    if (empty($practica_id)) die();
    if ($sql){

    $sql = mysqli_query("SELECT * FROM ospos_sucursales WHERE practica_id='$practica_id' and id in ($listsucursal)");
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
    if($id_empleados=='') die();
    
     $likes=multilike("CONCAT(nombre,' ',apellidop,' ',apellidom)",$q);
    
        $query = "SELECT  id, CONCAT(nombre,' ',apellidop,' ',apellidom) AS nombrecompleto FROM users 
WHERE $likes  and practica_id='$practica_id' and id in ($id_empleados) ";
        $resultset=mysqli_query($query);

        $suggestions = array();
        $suggestions[]='todos|todos';
        while ($row = mysql_fetch_assoc($resultset)) {
//               $suggestions[]=  $row['colonia']."({$row['municipio']})".'|'.$row['id']."_({$row['cp']})";
               $text=  $row['nombrecompleto'].'|'.$row['id'];
              $text= iconv(mb_detect_encoding($text, mb_detect_order(), true), "UTF-8", $text);
               $suggestions[]=$text;
        }

        //only return $limit suggestions
        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }
       echo implode("\n",$suggestions);
    }


?>