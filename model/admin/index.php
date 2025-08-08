<?php
session_start();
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



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Bienvenido señ@r <?php echo $fila['nombres']; ?> <?php echo $fila['tip_user']; ?></h1>

    <form method="post">
        <input type="submit" value="Cerrar Sesion" name="btnclose">

    </form>

    <a href="create_tu.php">Tipo usuario</a>
    <a href="create_us.php">Usuarios</a>


</body>
</html>