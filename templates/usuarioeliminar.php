<?php
include("conexion.Php"); 

//validar si se recibe el codigo del usuario
if(isset($_GET["id"]))
{
    $id=$_GET["id"];
    // modificar el estado del usuario de activo(1) a inactivo (0)
    $sql="update clientes set estado = 0  where cod_cliente='$id'";
    $resultado=mysqli_query($conexion,$sql);
    if($resultado)
    {
        echo "<script> alert ('Usuario desactivado correctamente');
        window.location='usuarioconsulta.php';</script>";
    }
    else
    {
        echo "Error al desactivar al usuario :".mysqli_error($conexion);
    }
}
else
{
    echo "No se recibe el código del usuario";
}
