<?php
include("../db.php");
?>
<?php
$sql = mysqli_query("SELECT practica_id,cargo,id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
$row = mysql_fetch_assoc($sql);
$practica_id = $row["practica_id"];
$cargo_id = $row["cargo"];
$user_id = $row["id"];
$limit=30;
$q=htmlspecialchars_decode($_REQUEST['q']);
$cp=htmlspecialchars_decode($_REQUEST['id']);
    if (empty($practica_id)) die();
    if ($sql){
        $query = "SELECT *
          FROM `colonias`
          WHERE colonia LIKE cp='%$q%'";

        $resultset=mysqli_query($query);

        $suggestions = array();
        while ($row = mysql_fetch_assoc($resultset)) {
               $suggestions[]=$row['cp'].'|'.$row['cp'];
        }

        //only return $limit suggestions
        if(count($suggestions > $limit))
        {
            $suggestions = array_slice($suggestions, 0,$limit);
        }
       echo implode("\n",$suggestions);
    }

   echo "12|ddd"

?>