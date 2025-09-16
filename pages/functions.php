<?php 
    function auth() {
        if(!(isset($_SESSION['username'])  && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'subadmin' ||$_SESSION['role'] == 'user' ))){
            header("Location: http://localhost/Task%205/auth/login.php");
        }else{

        }
    } 
?>