<?php
if(isset($_GET['id']))
{
    $id = htmlspecialchars_decode($_GET['id']);
    include("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username='".$_SESSION["username"]."' AND password='".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    
    $sql = mysqli_query("SELECT * FROM users WHERE id='$id' AND practica_id='$practica_id'");
    if ($sql && mysql_num_rows($sql)>0){
        $row = mysql_fetch_assoc($sql);
        echo htmlentities($row["apellidop"]).' '.htmlentities($row["apellidom"]).', '.htmlentities($row["nombre"]);

    }
}
?>