<?php
if(!isset($_GET["ID_CLI"])) exit();
$ID_CLI = $_GET["ID_CLI"];
include_once "base_de_datos.php";
$sentencia = $base_de_datos->prepare("SELECT * FROM cliente WHERE ID_CLI = ?;");
$sentencia->execute([$ID_CLI]);
$cliente = $sentencia->fetch(PDO::FETCH_OBJ);
if($cliente === FALSE){
	echo "¡No existe algún cliente con ese ID!";
	exit();
}

?>
<?php include_once "encabezado.php" ?>
	<div class="col-xs-12">
		<h1>Editar cliente con el ID <?php echo $cliente->ID_CLI; ?></h1>
		<form method="post" action="guardarCliEditados.php">
			<input type="hidden" name="ID_CLI" value="<?php echo $cliente->ID_CLI; ?>">
	
			<label for="NOM_CLI">Nombre del Cliente:</label>
			<input value="<?php echo $cliente->NOM_CLI ?>" class="form-control" name="NOM_CLI" required type="text" id="NOM_CLI" placeholder="Escribe el Nombre y Apellido">

			<label for="TEL_CLI">Telefono:</label>
			<input value="<?php echo $cliente->TEL_CLI ?>" class="form-control" name="TEL_CLI" required type="number" id="Tel_cli" placeholder="Escriba el Telefono">
			
			<label for="DIR_CLI">Direccion:</label>
			<input value="<?php echo $cliente->DIR_CLI ?>" class="form-control" name="DIR_CLI" required type="text" id="DIR_CLI" placeholder="Escriba la Dirección">

			<label for="GEN_GEN">Genero:</label>
			<select value="<?php echo $cliente->GEN_GEN ?>" name="GEN_GEN" class="form-control" required id="GEN_GEN">
				<option>Masculino</option>
				<option>Femenino</option>
			</select>
			<!--<input value=" ?php echo $cliente->GEN_GEN ?>" class="form-control" name="precioCompra" required type="number" id="precioCompra" placeholder="Precio de compra">-->

			<br><br><input class="btn btn-info" type="submit" value="Guardar">
			<a class="btn btn-warning" href="./Clientes.php">Cancelar</a>
		</form>
	</div>
<?php include_once "pie.php" ?>