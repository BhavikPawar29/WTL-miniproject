<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "../verify_logged_out.php";
	// session_start();

	$error = "";

	if(isset($_POST['l_login']))
	{
		$user = $_POST['l_user'];
		$pass = sha1($_POST['l_pass']);
		$query = $con->prepare("SELECT id FROM librarian WHERE username = ? AND password = ?;");
		$query->bind_param("ss", $user, $pass);
		$query->execute();
		$result = $query->get_result();
		if(mysqli_num_rows($result) != 1) {
			$error = "Invalid username/password combination";
		} else {
			$row = mysqli_fetch_array($result);
			$_SESSION['type'] = "librarian";
			$_SESSION['id'] = $row[0];
			$_SESSION['username'] = $user;
			header('Location: home.php');
			exit();
		}
	}
?>

<?php require "../header.php"; ?>

<html>
	<head>
		<title>Librarian Login</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css">
		<link rel="stylesheet" type="text/css" href="css/index_style.css">
	</head>
	<body>
		<form class="cd-form" method="POST" action="#">

		<legend>Librarian Login</legend>

			<?php if($error): ?>
			<div class="error-message" id="error-message">
				<p id="error"><?php echo $error; ?></p>
			</div>
			<?php endif; ?>

			<div class="icon">
				<input class="l-user" type="text" name="l_user" placeholder="Username" required />
			</div>

			<div class="icon">
				<input class="l-pass" type="password" name="l_pass" placeholder="Password" required />
			</div>

			<input type="submit" value="Login" name="l_login"/>

		</form>
	</body>
</html>