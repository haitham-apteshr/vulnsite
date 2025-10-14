<?php
session_start();

$FAIL_MSG = "Incorrect username or password"; // Hydra will look for this exact string on failure

// Hardcoded credentials for the simulation:
$VALID_USER = "admin";
$VALID_PASS = "trustno1";

if (isset($_POST['username'], $_POST['password'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    if ($u === $VALID_USER && $p === $VALID_PASS) {
        $_SESSION['loggedin'] = true;
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $error = $FAIL_MSG;
    }
}

if (!empty($_SESSION['loggedin'])) {
    header('Location: admin_dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Admin Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header><h1>Admin Login</h1></header>
  
  <main>
    <?php if (!empty($error)): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <form method="post" action="admin.php">
      <label>Username:<br><input name="username"></label><br>
      <label>Password:<br><input name="password" type="password"></label><br>
      <button type="submit" name="Login">Login</button>
    </form>
   
    
    <p style="text-align: center; margin-top: 20px;">
      <a href="index.html" style="color: #d4145a; text-decoration: none;">← Retour</a>
    </p>
  </main>
  
 
</body>
</html>
