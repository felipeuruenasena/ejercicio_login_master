<?php
session_start();
require_once("db/conection.php");
$db = new Database();
$con = $db->conectar();




$doc = $_SESSION['doc_user'] ?? NULL;
$sql = $con->prepare("SELECT * FROM user
 INNER JOIN id_tip_user 
 ON user.id_tip_user = id_tip_user.id_tip_user 
 WHERE user.documento = :doc");


$sql->bindParam(':doc', $doc, PDO::PARAM_STR);
$sql->execute();
$fila = $sql->fetch();

?>

<?php
if(isset($_POST["validar"]))

    $cedula=   $_POST['documento'];
    $nombre=   $_POST['name'];
    $usuario=  $_POST['usuario'];
    $clave=    $_POST['contraseña'];
    $idusu=    $_POST['idusu'];


    $sql = $con -> prepare (query: "SELECT * FROM user WHERE user='$usuario' OR documento = $cedula");
    $sql -> execute();
    $fila = $sql -> fetchAll(mode: PDO::FETCH_ASSOC);
    if ($fila) {
        echo '<script>alert ("usuario o documento existe//cambielos//");</script>';
        echo '<script>window.location="index.html"</script>';
    }

else 
    if ($cedula == "" || $nombre == "" || $usuario == "" || $clave == "" || $idusu == "") 
    

    {
        echo '<script>alert ("EXISTEN DATOS VACIOS");</script>';
        echo '<script>window.location="index.html"</script>';
    }

else
    $inserSQL = $con->prepare(query: "INSERT INTO 
        user(cedula,nombres,user,password,id,_tip_user)
        values('$cedula','$nombre','$usuario','$clave','$idusu') ");
    $inserSQL->execute();
        echo '<script>alert ("REGISTRO EXITOSO");</script>';
        echo '<script>window.location="index.html"</script>';
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Formulario Registrar | CAEC</title>
    <link rel="stylesheet" href="controller/css/style.css">
    
</head>

<body onload="form1.usuario.focus()">
    

    <div class="login-box">
        <!--crea una caja imaginaria-->
        <img src="controller/image/logo.png" class="avatar" alt="Avatar Image">

        <!--insertamos una imagen-->
        <h1>registarse</h1>
        <!--Inserta titulo-->
        
        <form method="POST" name="form1" id="form1" autocomplete="off">
            <!--crea formularios-->


            <!-- etiqueta lo que se le muestra el usuario -->
            <input type="number" name="documento" id="documento" placeholder="ingrese su documento">
            <!-- Caja de texto donde el usuario digite texto -->
            <input type="text" name="name" id="name" placeholder="nombres completos">

            <input type="text" name="usuario" id="usuario" placeholder="Digite Usuario">

            <input type="password" name="contraseña" id="contraseña" placeholder="digite Contraseña">

        

            <select name="idusu">

            <option value="">seleccione uno</option>
            <?php
            $control = $con->prepare (query: "SELECT * FROM id_tip_user");
            $control -> execute();
            while ($fila = $control->fetch(mode: PDO::FETCH_ASSOC))
            {
                echo "<option value=" .$fila['id_tip_user'] . ">"  .$fila['tip_user'].    "</option>";
            }
            ?>

            </select>

            <input type="submit" name="ini"  value="Validar">

            

        </form>
    </div>
</body>

</html>
