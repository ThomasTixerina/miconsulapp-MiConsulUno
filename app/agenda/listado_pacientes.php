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
$limit=65;
$q=htmlspecialchars_decode($_REQUEST['q']);
    if (empty($practica_id)) die();
    if ($sql){
        $likes=multilike("CONCAT(nombre,' ',apellidop,' ',apellidom)",$q);
        $query = "SELECT  id, CONCAT(nombre,' ',apellidop,' ',apellidom) AS nombrecompleto FROM ospos_expedientes 
WHERE $likes  and practica_id='$practica_id'  ";

        $resultset=mysqli_query($query);

        $suggestions = array();
        $suggestions[]='todos|todos';
//        $suggestions[]=$_REQUEST['listsucursal'] .'|0';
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