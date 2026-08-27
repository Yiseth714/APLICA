<?php
	$envFile = __DIR__ . '/../.env';
	$env = [];
	if (is_readable($envFile)) {
		foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
			$line = trim($line);
			if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
				continue;
			}
			list($key, $value) = explode('=', $line, 2);
			$value = trim($value);
			if (strlen($value) > 1 && $value[0] === '"' && substr($value, -1) === '"') {
				$value = substr($value, 1, -1);
			}
			$env[trim($key)] = $value;
		}
	}

	$dbHost = isset($env['DB_HOST']) ? $env['DB_HOST'] : 'aws-0-us-west-2.pooler.supabase.com';
	$dbPort = isset($env['DB_PORT']) ? $env['DB_PORT'] : '5432';
	$dbName = isset($env['DB_DATABASE']) ? $env['DB_DATABASE'] : 'postgres';
	$dbUser = isset($env['DB_USERNAME']) ? $env['DB_USERNAME'] : 'postgres.ydfrjscwutsbtusedgbt';
	$dbPass = isset($env['DB_PASSWORD']) ? $env['DB_PASSWORD'] : '';
	$dbSsl  = isset($env['DB_SSLMODE']) ? $env['DB_SSLMODE'] : 'require';

	try {
		$conexion = new PDO(
			"pgsql:host={$dbHost};port={$dbPort};dbname={$dbName};sslmode={$dbSsl}",
			$dbUser,
			$dbPass,
			array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
		);
	} catch (PDOException $e) {
		die('Error de conexion a la base de datos: ' . $e->getMessage());
	}
