<?php
	$a = $_POST['cod']; 
	require 'x.php';

	$stmt = $conexion->prepare("SELECT * FROM qr2 WHERE id = ?");
	$stmt->execute(array($a));
	$reg = $stmt->fetch(PDO::FETCH_ASSOC);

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
