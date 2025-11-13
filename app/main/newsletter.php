<?php
if(isset($_POST['email'])){
    include("../db.php");
    $email = mysql_real_escape_string(utf8_decode($_POST['email']));
    $fecha = date('Y-m-d H:i:s');
    $sql = mysqli_query("SELECT email FROM newsletter") or die(echo_json("error","No fue posible agregar a $email a la base de datos."));
    $rows = mysql_num_rows($sql);
    if ($rows==0){
    mysqli_query("INSERT INTO newsletter (email,fecha) VALUES ('$email','$fecha')")
        or die(echo_json("error","No fue posible agregar a $email a la base de datos."));
    echo echo_json("ok",htmlentities($email));
    }else{
        echo echo_json("error","Ya existe <i>$email</i> en nuestra base de datos.");
    }
}
?>