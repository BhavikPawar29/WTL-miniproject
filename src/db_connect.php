<?php
	$host = getenv('DB_HOST') ?: 'localhost';
	$user = getenv('DB_USER') ?: 'root';
	$pass = getenv('DB_PASS') ?: '';
	$name = getenv('DB_NAME') ?: 'library_db';

	$con = mysqli_connect($host, $user, $pass, $name);
	if(!$con)
		die("ERROR: Couldn't connect to database");
?>