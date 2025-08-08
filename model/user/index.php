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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Bienvenido señ@r <?php echo $fila['nombres']; ?> <?php echo $fila['tip_user']; ?></h1>
</body>

</html>