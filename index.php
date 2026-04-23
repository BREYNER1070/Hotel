<?php
    session_start();
    require_once "controller/controllerBase.php";
    require_once "config/config.php";
    require_once "models/conexion.php";

    $controllerBase = new ControllerBase();

    if (isset($_GET['action'])) {

        if ($_GET['action'] == "getFormRegisterUser") {
            $controllerBase->verPaginaInicio("view/html/auth/register.php");
        }
        if ($_GET['action'] == "registerUser") {
            $controllerBase->registerUser();
        }
        if ($_GET['action'] == "getFormLoginUser") {
            $controllerBase->verPaginaInicio("view/html/auth/login.php");
        }
        if ($_GET['action'] == "loginUser") {
            $controllerBase->loginUser();
        }
        if ($_GET['action'] == "logoutUser") {
            $controllerBase->logoutUser();
        }
        if ($_GET['action'] == "nombre") {
            $controllerBase->verPaginaInicio("view/html/nombre.php");

        }
        if ($_GET['action'] == "home") {
            $controllerBase->verPaginaInicio("view/html/home.php");
        }
    } else {
        $controllerBase->verPaginaInicio("view/html/home.php");
    }
?>
