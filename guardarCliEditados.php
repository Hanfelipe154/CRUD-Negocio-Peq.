<?php

#Salir si alguno de los datos no está presente
if(
	!isset($_POST["NOM_CLI"]) || 
	!isset($_POST["TEL_CLI"]) || 
	!isset($_POST["DIR_CLI"]) || 
	!isset($_POST["GEN_GEN"]) ||
	!isset($_POST["ID_CLI"])  
) exit();

#Si todo va bien, se ejecuta esta parte del código...

include_once "base_de_datos.php";
$ID_CLI = $_POST["ID_CLI"];
$NOM_CLI = $_POST["NOM_CLI"];
$TEL_CLI = $_POST["TEL_CLI"];
$DIR_CLI = $_POST["DIR_CLI"];
$GEN_GEN = $_POST["GEN_GEN"];


$sentencia = $base_de_datos->prepare("UPDATE cliente SET NOM_CLI = ?, TEL_CLI = ?, DIR_CLI = ?, GEN_GEN = ? WHERE ID_CLI = ?;");
$resultado = $sentencia->execute([$NOM_CLI, $TEL_CLI, $DIR_CLI, $GEN_GEN, $ID_CLI]);

if($resultado === TRUE){
	header("Location: ./Clientes.php");
	exit;
}
else echo "Algo salió mal. Por favor verifica que la tabla exista, así como el ID del producto";
?>