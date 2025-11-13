<?php
// wait a second to simulate a some latency
include ("db.php");
if (isset($_GET['nombre']) && isset($_GET['apellidop']))
{
    //Prevent SQL injections
    
    $nombre = mysql_real_escape_string($_GET['nombre']);
    $apellidop = mysql_real_escape_string($_GET['apellidop']);
    $result = mysqli_query("SELECT * FROM ospos_expedientes WHERE nombre = '" . $nombre . "' AND apellidop = '" . $apellidop . "'");
    if (mysql_num_rows($result) > 0)
    {
        echo "false";
    } else {
        echo "true";
    }

}

?>