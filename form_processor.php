<?php
require_once __DIR__ . '/dbConnection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
	header('Location: user_registration.php');
	exit();
}

try {
	$conn = getDbConnection();
} catch (RuntimeException $e) {
	http_response_code(500);
	echo '<h1>Database Error</h1>';
	echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
	echo '<p><a href="user_registration.php">Back to registration form</a></p>';
	exit();
}

$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$dob = $_POST['dob'] ?? '';
$region = trim($_POST['region'] ?? '');
$hometown = trim($_POST['hometown'] ?? '');

if ($firstname === '' || $lastname === '' || $dob === '' || $region === '' || $hometown === '') {
	closeDbConnection();
	echo '<h1>Missing Information</h1>';
	echo '<p>Please fill in all required fields.</p>';
	echo '<p><a href="user_registration.php">Back to registration form</a></p>';
	exit();
}

$insertSql = 'INSERT INTO registrations (firstname, lastname, dob, region, hometown, created_at) VALUES (?, ?, ?, ?, ?, NOW())';
$stmt = mysqli_prepare($conn, $insertSql);

if (!$stmt) {
	closeDbConnection();
	http_response_code(500);
	echo '<h1>Registration Failed</h1>';
	echo '<p>' . htmlspecialchars(mysqli_error($conn), ENT_QUOTES, 'UTF-8') . '</p>';
	echo '<p><a href="user_registration.php">Try again</a></p>';
	exit();
}

mysqli_stmt_bind_param($stmt, 'sssss', $firstname, $lastname, $dob, $region, $hometown);

if (!mysqli_stmt_execute($stmt)) {
	$error = mysqli_stmt_error($stmt);
	mysqli_stmt_close($stmt);
	closeDbConnection();
	http_response_code(500);
	echo '<h1>Registration Failed</h1>';
	echo '<p>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
	echo '<p><a href="user_registration.php">Try again</a></p>';
	exit();
}

mysqli_stmt_close($stmt);
closeDbConnection();

?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registration Success</title>
	<style>
		body {
			font-family: Arial, sans-serif;
			background: #f5f7fb;
			display: flex;
			justify-content: center;
			align-items: center;
			min-height: 100vh;
			margin: 0;
		}
		.card {
			background: #fff;
			border-radius: 8px;
			box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
			padding: 32px;
			max-width: 420px;
			text-align: center;
		}
		h1 {
			color: #2e7d32;
			margin-bottom: 16px;
		}
		p {
			margin: 8px 0;
			color: #37474f;
		}
		a {
			display: inline-block;
			margin-top: 20px;
			padding: 10px 18px;
			background: #1976d2;
			color: #fff;
			text-decoration: none;
			border-radius: 4px;
		}
		a:hover {
			background: #125a9c;
		}
	</style>
</head>
<body>
	<div class="card">
		<h1>Registration Successful</h1>
		<p>Thank you, <?php echo htmlspecialchars($firstname . ' ' . $lastname, ENT_QUOTES, 'UTF-8'); ?>.</p>
		<p><strong>Region:</strong> <?php echo htmlspecialchars($region, ENT_QUOTES, 'UTF-8'); ?></p>
		<p><strong>Hometown:</strong> <?php echo htmlspecialchars($hometown, ENT_QUOTES, 'UTF-8'); ?></p>
		<a href="user_registration.php">Register another user</a>
	</div>
</body>
</html>
