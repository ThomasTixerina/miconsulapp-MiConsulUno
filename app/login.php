<?php
//error_reporting(0);

include("db.php"); 
if (isset($_POST['username']) && isset($_POST['password'])) {
    $isloggedin = false;
    $isloggedin = user_login($_POST['username'], $_POST['password']);
    if ($isloggedin=="true"){
        header('Location: index.php?a=loggedin');
    }else{
        header('Location: index.php?a=wronglogin');
    }
} 

?>