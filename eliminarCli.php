<?php
if(!isset($_GET["ID_CLI"])) exit();
$ID_CLI = $_GET["ID_CLI"];
include_once "base_de_datos.php";
$sentencia = $base_de_datos->prepare("DELETE FROM cliente WHERE ID_CLI = ?;");
$resultado = $sentencia->execute([$ID_CLI]);
if($resultado === TRUE){
	header("Location: ./Clientes.php");
	exit;
}
else echo "Algo salió mal";
?>