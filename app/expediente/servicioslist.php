<?php 

include("../db.php");

$q=htmlspecialchars_decode($_REQUEST['q']);

//$q = strtolower($_GET["term"]);
$return = array();

$sql = mysqli_query("SELECT practica_id FROM users
WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    if ($sql){
        $query = "SELECT *
          FROM `ospos_items`
          WHERE `practica_id`= '$practica_id' AND name LIKE '%$q%' AND `deleted`=0";

        $resultset=mysqli_query($query);
        $suggestions = array();
        while ($row = mysql_fetch_assoc($resultset)) {
//               $suggestions[]=  $row['colonia']."({$row['municipio']})".'|'.$row['id']."_({$row['cp']})";
               $text=  $row['name']." $ {$row['unit_price']} ".'|'.$row['item_id']."_{$row['unit_price']}";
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