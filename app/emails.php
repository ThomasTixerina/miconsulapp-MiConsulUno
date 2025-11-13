<?php
// wait a second to simulate a some latency
include ("db.php");
if (isset($_GET['email']))
{
    //Prevent SQL injections
    
    $email = mysql_real_escape_string($_GET['email']);
    $result = mysqli_query("SELECT * FROM users WHERE email = '" . $email . "'");
    if (mysql_num_rows($result) > 0)
    {
        echo "false";
    } else {
        echo "true";
    }

}

?>