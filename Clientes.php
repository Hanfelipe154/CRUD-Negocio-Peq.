<?php include_once "encabezado.php" ?>
<?php
include_once "base_de_datos.php";
$sentencia = $base_de_datos->query("SELECT * FROM cliente;");
$cliente = $sentencia->fetchAll(PDO::FETCH_OBJ);
?>

	<div class="col-xs-12">
		<h1>Clientes</h1>
		<div>
			<a class="btn btn-success" href="./formulariocliente.php">Nuevo <i class="fa fa-plus"></i></a>
		</div>
		<br>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>ID</th>
					<th>Genero</th>
					<th>Nombre</th>
					<th>Telefono</th>
					<th>Dirección</th>
                    <th>Editar</th>
					<th>Eliminar</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($cliente as $cliente){ ?>
				<tr>
					<td><?php echo $cliente->ID_CLI ?></td>
					<td><?php echo $cliente->GEN_GEN ?></td>
					<td><?php echo $cliente->NOM_CLI ?></td>
					<td><?php echo $cliente->TEL_CLI ?></td>
					<td><?php echo $cliente->DIR_CLI ?></td>
					<td><a class="btn btn-warning" href="<?php echo "editarCli.php?ID_CLI=" . $cliente->ID_CLI?>"><i class="fa fa-edit"></i></a></td>
					<td><a class="btn btn-danger" href="<?php echo "eliminarCli.php?ID_CLI=" . $cliente->ID_CLI?>"><i class="fa fa-trash"></i></a></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
<?php include_once "pie.php" ?>