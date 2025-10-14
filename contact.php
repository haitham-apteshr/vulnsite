<?php
// contact.php - very simple email handler (no real email send)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    // For simulation we simply show a thank you page.
    echo "<!doctype html><html><head><meta charset='utf-8'><title>Merci</title>";
    echo "<link rel='stylesheet' href='styles.css'></head><body>";
    echo "<header><h1>Cosmétiques & Maquillage</h1></header>";
    echo "<nav><a href='index.html'>Accueil</a> | <a href='catalog.html'>Catalogue</a> | <a href='contact.html'>Contact</a></nav>";
    echo "<main><div class='hero'>";
    echo "<h2>Merci, $name</h2>";
    echo "<p>Nous avons reçu votre message :</p>";
    echo "<p style='background: #f5f5f5; padding: 20px; border-radius: 8px; margin: 20px 0;'>$message</p>";
    echo "<p><a href='index.html' style='background: linear-gradient(135deg, #d4145a 0%, #e91e63 100%); color: white; padding: 12px 30px; text-decoration: none; border-radius: 25px; display: inline-block;'>Retour à l'accueil</a></p>";
    echo "</div></main>";
    echo "<footer><small>&copy; 2025 Cosmétiques</small></footer>";
    echo "</body></html>";
} else {
    header('Location: index.html');
    exit;
}
?>
