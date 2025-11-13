<?php
include("db.php"); 
    function user_login_admin ($username, $password) {
        //take the username and prevent SQL injections
        $username = mysql_real_escape_string($username);
        $password = ($password);
        //begin the query
        $sql = mysqli_query("SELECT * FROM users WHERE username = '".$username."' AND password = '".$password."' LIMIT 1") or die(mysql_error());
        
        //check to see how many rows were returned
        $rows = mysql_num_rows($sql);
        $row = mysql_fetch_assoc($sql);

        $sql = mysqli_query("SELECT * FROM practica WHERE id='".$row["practica_id"]."'");
        $rowscon = mysql_num_rows($sql);
        $rowcon = mysql_fetch_assoc($sql);
        if ($rows<=0 || $rowscon<=0){
            return false;
        }else{
            //have them logged in
            session_start();
            $_SESSION["username"] = $username;
            $_SESSION["password"] = $password;
            $_SESSION["userid"] = $row["id"];
            $_SESSION["nombre"] = $row["nombre"];
            $_SESSION["apellidop"] = $row["apellidop"];
            $_SESSION["practica_id"] = $row["practica_id"];
            $_SESSION["genero"] = $row["genero"];
            $_SESSION["consultorio"] = $rowcon["nombre"];
            return true;
        }
    }




if (isset($_POST['username']) && isset($_POST['password'])) {
    $isloggedin = false;
    $isloggedin = user_login_admin($_POST['username'], $_POST['password']);
    if ($isloggedin=="true"){
        header('Location: index.php?a=loggedin');
    }
} 

?>

                    <form id="logintopnav" action="login-admin.php" method="POST" name="logintopnav" class="form-inline">
                        <div class="loginParts">
            			<input name="username" type="text" class="input-small loginParts" value="Nombre de usuario" onblur="if(this.value=='') this.value='Nombre de usuario'" onfocus="if(this.value =='Nombre de usuario' ) this.value=''" /></div>
                        <div class="loginParts">
            			<input name="password" type="password" class="input-small loginParts" value="Clave" onblur="if(this.value=='') this.value='clave'" onfocus="if(this.value =='Clave' ) this.value=''" /></div>
            			<div class="loginParts"><input class="btn btn-mini" type="submit" value="Ingresar" /></div>
                    </form>