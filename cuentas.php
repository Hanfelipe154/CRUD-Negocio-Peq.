<?php include_once "encabezado.php" ?>
<?php
include_once "base_de_datos.php";

?>

	<div class="col-xs-12">
		<h1>Cuentas</h1>
		<br>
        <form method="post" action="">
            <label for="gastos">Gastos :</label>
            <input class="form-control" name="gastos" required type="number" id="gastos" placeholder="Gastos de la Pulpa">

            <label for="costos">Costos :</label>
            <input class="form-control" name="costos" required type="number" id="costos" placeholder="Precio de Compra">

            <label for="venta">Venta :</label>
            <input class="form-control" name="venta" required type="number" id="venta" placeholder="Precio Venta">

            <label for="pedidos">Pedidos :</label>
            <input class="form-control" name="pedidos" required type="number" id="pedidos" placeholder="Total pedidos vendidos">

            <br><br><input class="btn btn-info" type="submit" value="Calcular" name="Calcular">
        </form>
		
	</div>
    <div class="col-xs-12">
    <br>
    <?php
                if(isset($_POST["Calcular"])){
                
                    $gastos=$_POST["gastos"];
                    $costos=$_POST["costos"];
                    $venta=$_POST["venta"];
                    $pedidos=$_POST["pedidos"];

                    $pasivos=$gastos+$costos;
                    $activos=$venta+$pedidos;
                    $ganancias=$activos-$pasivos;
                    
                    if ($activos>$pasivos){
                        echo "Con una venta total de: $$activos, se tuvo una ganancia de: $$ganancias";
                    }else{
                        echo "Con una venta total de: $$activos, se tuvo una perdida: $$ganancias.";
                    }
                }
        ?>
    </div>
<?php include_once "pie.php" ?>