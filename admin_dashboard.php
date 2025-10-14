<?php
session_start();
if (empty($_SESSION['loggedin'])) {
    header('Location: admin.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header><h1>Admin Dashboard</h1></header>
  
  <main>
    <div class="hero">
      <h2>Bienvenue, admin</h2>
      <p>Vous êtes connecté au panneau d'administration.</p>
      <p style="margin-top: 30px;">
        <a href="logout.php" style="background: linear-gradient(135deg, #d4145a 0%, #e91e63 100%); color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block;">Logout</a>
      </p>
    </div>
  </main>
  

</body>
</html>
