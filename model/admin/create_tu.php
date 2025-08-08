<?php
session_start(); //inicia la sesion y verifica los datos del usuario logueado
require_once("../../db/conection.php");
$db = new Database();
$con = $db->conectar();




$doc = $_SESSION['doc_user'];
$sql = $con->prepare("SELECT * FROM user
 INNER JOIN id_tip_user 
 ON user.id_tip_user = id_tip_user.id_tip_user 
 WHERE user.documento = $doc");


$sql->execute();
$fila = $sql->fetch();

?>

<?php
if(isset($_POST['btnclose'])){
    session_destroy();
    header('location: ../../index.html');
}
?>

<?php
if(isset($_POST['guardar'])){
    $tp = $_POST['tp'];
    
    $sql = $con -> prepare("SELECT * FROM tip_user WHERE tip_user = $tp"
    );

    $sql -> execute();
    $fila = $sql -> fetch();

    if ($fila){
        echo 'scripalert' ("DATOS VACIOS, POR FAVOR DILIGENCIE");
    }
    else {

    };

    if ($tp == ""){
        // echo <script>alert("Datos vacios")</script>
        
    }

    else {
        $insert = $con->prepare("INSERT INTO tip_user(tip_user) VALUES ($tp)");
    }
        
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h5>Modulo de creacion de roles <?php echo $fila['nombres']; ?> <?php echo $fila['tip_user']; ?></h5>
    <form method="post">
        <input type="submit" value="Cerrar Sesion" name="btnclose">
    </form>

    <table border="2">
        <form action="" method="post" name="save_tu" autocomplete="off">
            <h2>Registro tipos de usuario</h2>
            <input type="text" name="tp" placeholder="Ingrese tipo de usuario" style="text-transform: uppercase;">
            
            <input type="submit" name="guardar" value="Guardar">
        </form>


    </table>
</body>
</html>