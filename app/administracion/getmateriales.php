<?php
    include ("../db.php");
    $sql = mysqli_query("SELECT practica_id FROM users WHERE username = '".$_SESSION["username"]."' AND  password = '".$_SESSION["password"]."'") or die();
    $row = mysql_fetch_assoc($sql);
    $practica_id = $row["practica_id"];
    if (empty($practica_id)) die();
    
    $sql = mysqli_query("SELECT * FROM materiales WHERE practica_id='$practica_id' AND eliminado='' ORDER BY categoria,material");
    if ($sql){
        $sqlcat = mysqli_query("SELECT * FROM cat_materiales WHERE practica_id='$practica_id'");
        if ($sqlcat){
            $categorias = array();
            while ($rowcat = mysql_fetch_assoc($sqlcat)){
                $categorias[$rowcat["id"]] = utf8_encode($rowcat["categoria"]);
            }
        }
        ?>
        <?php
        $categoria = "";
        while ($row = mysql_fetch_assoc($sql)){
            if ($categoria<>$row["categoria"]){
                $categoria = $row["categoria"];
                echo '<optgroup label="'.$categorias[$row["categoria"]].'">';
            }
            echo "<option title='".utf8_encode($row["material"])."' value='".utf8_encode($row["id"])."'>".utf8_encode($row["material"])."</option>";
        }
    }
?>