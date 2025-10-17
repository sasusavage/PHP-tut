<?php

$serverName = 'localhost';
$userName = 'root';
$password = 'nbaSavage123';
$dbName = 'lecture4_registration';
$conn = null;

function getDbConnection(): mysqli
{
	global $serverName, $userName, $password, $dbName, $conn;

	if ($conn instanceof mysqli) {
		return $conn;
	}

	$conn = mysqli_connect($serverName, $userName, $password);

	if (!$conn) {
		throw new RuntimeException('Connection failed: ' . mysqli_connect_error());
	}

	$createDbQuery = "CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
	if (!mysqli_query($conn, $createDbQuery)) {
		throw new RuntimeException('Database creation failed: ' . mysqli_error($conn));
	}

	if (!mysqli_select_db($conn, $dbName)) {
		throw new RuntimeException('Could not select database: ' . mysqli_error($conn));
	}

	$createTableQuery = <<<SQL
CREATE TABLE IF NOT EXISTS registrations (
	id INT AUTO_INCREMENT PRIMARY KEY,
	firstname VARCHAR(100) NOT NULL,
	lastname VARCHAR(100) NOT NULL,
	dob DATE NOT NULL,
	region VARCHAR(100) NOT NULL,
	hometown VARCHAR(150) NOT NULL,
	created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_unicode_ci
SQL;

	if (!mysqli_query($conn, $createTableQuery)) {
		throw new RuntimeException('Table creation failed: ' . mysqli_error($conn));
	}

	return $conn;
}

function closeDbConnection(): void
{
	global $conn;
	if ($conn instanceof mysqli) {
		mysqli_close($conn);
		$conn = null;
	}
}
?>
