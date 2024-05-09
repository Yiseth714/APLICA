<?php
	$a = $_POST['cod']; 
	require 'x.php';

	$select= mysqli_query($conexion, "SELECT * FROM qr2 WHERE id = '$a'");
	$reg=mysqli_fetch_array($select);

	if (! isset($reg['id'])) {
		echo "mal";
		return;
	}

	if ($reg['id']==$a) {
		echo $reg['id'];
	}else{
		echo "mal";
	}

?>
