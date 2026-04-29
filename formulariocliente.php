<?php include_once "encabezado.php" ?>

<div class="col-xs-12">
	<h1>Nuevo Cliente</h1>
	<form method="post" action="NuevoCliente.php">
		<label for="ID_CLI">Id :</label>
		<input class="form-control" name="ID_CLI" required type="text" id="ID_CLI" placeholder="Escribe el código">

		<label for="NOM_CLI">Nombre y Apellido:</label>
		<input class="form-control" name="NOM_CLI" required type="text" id="NOM_CLI" placeholder="Nombre y Apellido del cliente">

		<label for="TEL_CLI">Telefono :</label>
		<input class="form-control" name="TEL_CLI" required type="number" id="TEL_CLI" placeholder="Telefono">

		<label for="DIR_CLI">Direccion :</label>
		<input class="form-control" name="DIR_CLI" required type="text" id="DIR_CLI" placeholder="Dirección">

        <label for="GEN_GEN">Genero :</label>
		<select class="form-control" name="GEN_GEN" type="text" required type="text" id="GEN_GEN" placeholder="Masculino o Femenino">
			<option>Masculino</option>
			<option>Femenino</option>
			<option>Empresa	</option>
		</select>
        <!--<input class="form-control" name="GEN_GEN" type="text" required type="text" id="GEN_GEN" placeholder="Masculino o Femenino">-->
		
		<br><br><input class="btn btn-info" type="submit" value="Guardar">
	</form>
</div>
<?php include_once "pie.php" ?>