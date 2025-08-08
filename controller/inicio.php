<?php
session_start();
require_once("../db/conection.php");

$db = new Database();

$con = $db->conectar();


if ($_POST["inicio"]) {


   $nombre = $_POST["usuario"];
   $contra = $_POST["clave"];

   $sql = $con->prepare("SELECT * FROM tip_user WHERE user = '$nombre' AND contraseña = '$contra'");
   $sql->execute();
   $fila = $sql->fetch();

   if ($fila) {

      $_SESSION['doc_user'] = $fila['documento'];
      $_SESSION['tipo'] = $fila['id_tip_user'];


      if ($_SESSION['tipo'] == 1) {
         header("Location: ../model/admin/index.php");
         exit();
      }

      if ($_SESSION['tipo'] == 2) {
         header("Location: ../model/user/index.php");
         exit();
      }

      if ($_SESSION['tipo'] == 3) {
         header("Location: ../model/funcionario/index.php");
         exit();
      }
   }
   else {
      echo('Usuario o contraseña incorrecto');
}}
