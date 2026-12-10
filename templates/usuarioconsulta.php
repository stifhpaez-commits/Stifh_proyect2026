<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CONSULTA - USUARIOS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href=https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTlTYUn8XeAcxQz7yGzVeGZBjaonEF15sdFYCZqoveSRA&s=10" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../css/estilo1.css">
</head>
<body>
    <?php
    include ("conexion.php");
    /*USUARIOS ACTIVOS*/
    $sql = "SELECT * FROM clientes where estado =1";//busca todos los registros habilitados
$activos =mysqli_query($conexion,$sql);

/* USUARIOS INACTIVOS */
$sql ="SELECT * FROM clientes where estado =0";//busca todos los registros inhabilitados
$desactivos =mysqli_query($conexion,$sql);
?>

<!-- MENÚ DE NAVEGACIÓN -->
<nav>

    <div class="logo">
        <img src="../imagenes/logo.png" alt="Postres Deliciosos">

        <div class="logo-texto">
            <h1>STARK MOVIL</h1>
            <p>Lindo movil</p>
        </div>
    </div>

    <ul>
        <li><a href="index.php">Inicio</a></li>
        <li><a href="inicio.php">Iniciar Sesión</a></li>
        <li><a href="registro.php">Registrarse</a></li>
    </ul>

</nav>
<!--USUARIOS ACTIVOS-->
<h2>LISTADO USUARIOS ACTIVOS </h2>
<div class="contenedor-nuevo">
    <a href="registrousuario.php" class="btn-nuevo"> + Nuevo Usuario </a>
</div>
<div class="contenedor-nuevo">
    <table class="tabla-usuarios">
    <thead>
        <tr>
            <th>CODIGO </th>
            <th>NOMBRE </th>
            <th>CORREO ELECTRONICO </th>
            <th> ACCIONES </th>
        </tr>
    </thead>
    <tbody>
        <?php
        while($row=mysqli_fetch_assoc($activos))
        {
            ?>
            <tr>
                <td><?php echo $row["cod_cliente"];?></td>
                <td><?php echo $row["nombre"];?></td>
                <td><?php echo $row["correo_electronico"];?></td>
                <td>
                    <a href="usuario_editar.php?id=<?php echo $row['cod_cliente'];?>"> EDITAR</a>
                    <a href="usuario_eliminar.php?id=<?php echo $row['cod_cliente'];?>">DESACTIVAR</a>
                    <a href="usuariodetallado.php?id=<?php echo $row['cod_cliente'];?>">DETALLADO</a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
        </div>
<!--USUARIOS INACTIVOS-->
<h2>LISTADO USUARIOS INACTIVOS </h2>
<div class="contenedor-tabla">
    <table class="tabla-usuarios">
    <thead>
        <tr>
            <th>CODIGO </th>
            <th>NOMBRE </th>
            <th>CORREO ELECTRONICO </th>
            <th> ACCIONES </th>
        </tr>
    </thead>
    <tbody>
        <?php
        while($row=mysqli_fetch_assoc($desactivos))
        {
            ?>
            <tr>
                <td><?php echo $row["cod_cliente"];?></td>
                <td><?php echo $row["nombre"];?></td>
                <td><?php echo $row["correo_electronico"];?></td>
                <td>
                    
                    <a href="usuario_activar.php?id=<?php echo $row["cod_cliente"];?>">ACTIVAR</a>
                
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
        </div>


</body>
</html>
