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
$limit=100;
$q=htmlspecialchars_decode($_REQUEST['q']);
    if (empty($practica_id)) die();
    if ($sql){
        $multi=multilike(' colonia ',$q);
        
        $query = "SELECT * FROM `colonias` WHERE $multi";

        $resultset=mysqli_query($query);

        $suggestions = array();
        while ($row = mysql_fetch_assoc($resultset)) {
//               $suggestions[]=  $row['colonia']."({$row['municipio']})".'|'.$row['id']."_({$row['cp']})";
               $text=  $row['colonia']."({$row['municipio']})".'|'.$row['id']."_{$row['cp']}";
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