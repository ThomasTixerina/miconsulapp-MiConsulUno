<?php
// wait a second to simulate a some latency
include ("db.php");
if (isset($_GET['username']))
{
    //Prevent SQL injections
    
    $username = mysql_real_escape_string($_GET['username']);
    $result = mysqli_query("SELECT * FROM users WHERE username = '" . $username . "'");
    if (mysql_num_rows($result) > 0)
    {
        echo "false";
    } else {
        echo "true";
    }

}
/*$un = $_REQUEST['username'];
if($un && $un <> "emmanuel")
	echo "true";
else
    echo "false";
    */
?>