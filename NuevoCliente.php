<?php
#Salir si alguno de los datos no está presente
if(!isset($_POST["ID_CLI"]) || !isset($_POST["NOM_CLI"]) || !isset($_POST["TEL_CLI"]) || !isset($_POST["DIR_CLI"]) || !isset($_POST["GEN_GEN"])) exit();

#Si todo va bien, se ejecuta esta parte del código...

include_once "base_de_datos.php";
$ID_CLI = $_POST["ID_CLI"];
$NOM_CLI = $_POST["NOM_CLI"];
$TEL_CLI = $_POST["TEL_CLI"];
$DIR_CLI = $_POST["DIR_CLI"];
$GEN_GEN = $_POST["GEN_GEN"];

$sentencia = $base_de_datos->prepare("INSERT INTO cliente(ID_CLI, NOM_CLI, TEL_CLI, DIR_CLI, GEN_GEN) VALUES (?, ?, ?, ?, ?);");
$resultado = $sentencia->execute([$ID_CLI, $NOM_CLI, $TEL_CLI, $DIR_CLI, $GEN_GEN]);

if($resultado === TRUE){
	header("Location: ./Clientes.php");
	exit;
}
else echo "Algo salió mal. Por favor verifica que la tabla exista";


?>
<?php include_once "pie.php" ?>