<?php
require_once 'db.php';
$status = '';
if (isset($_GET['sent'])) {
    $status = 'Thank you! Your submission was received and we’ll review it soon.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name   = trim($_POST['name'] ?? '');
    $email  = trim($_POST['email'] ?? '');
    $kind   = $_POST['kind'] ?? '';
    $title  = trim($_POST['title'] ?? '');
    $region = trim($_POST['region'] ?? '');
    $ingr   = trim($_POST['ingredients'] ?? '');
    $method = trim($_POST['method'] ?? '');

    if ($name === '' || $title === '' || $region === '' || strlen($method) < 20
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || !in_array($kind, ['recipe', 'suggestion'], true)) {
        $status = 'Please complete all required fields and try again.';
    } else {
        $query = $conn->prepare("INSERT INTO recipe_submissions (name, email, kind, title, region, ingredients, method) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $query->bind_param('sssssss', $name, $email, $kind, $title, $region, $ingr, $method);
        if ($query->execute()) {
            $conn->close();
            header('Location: submit.php?sent=1'); // avoids double-submit on refresh
            exit;
        }
        $status = 'Sorry, something went wrong. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#31462f">
  <title>Share a recipe — Gathered Table</title>
  <meta name="description" content="Gathered Table: generous, home-style Ecuadorian recipes from the coast, the Andes and the Amazon.">
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="logo" href="index.html" aria-label="Gathered Table, home"><img src="images/logo.svg" alt="" width="36" height="36">Gathered Table</a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks"><span></span></button>
    <nav class="nav-links" id="navLinks" aria-label="Main"><a href="recipes.html">Recipes</a><a href="about.html">About</a><a href="submit.php" aria-current="page">Share a recipe</a><a href="contact.php">Contact</a></nav>
  </div>
</header>
<main>
<div class="container"><div class="page-hero"><div class="eyebrow">Join the table</div><h1>Share a recipe or a suggestion</h1>
<p>Have a family recipe, or an Ecuadorian dish you’d like to see? Tell us below. Fields marked <span class="req" style="color:var(--red)">*</span> are required.</p></div>
<div class="form-wrap"><form class="vform" method="POST" action="submit.php" data-native aria-label="Recipe submission form">
<div class="form-row"><div><label for="name">Your name <span class="req" aria-hidden="true">*</span></label><input id="name" name="name" required aria-required="true" aria-describedby="name-err" type="text" autocomplete="name"><p class="err" id="name-err" role="alert"></p></div><div><label for="email">Email <span class="req" aria-hidden="true">*</span></label><input id="email" name="email" required aria-required="true" aria-describedby="email-err" type="email" autocomplete="email"><p class="err" id="email-err" role="alert"></p></div></div>
<fieldset aria-describedby="kind-err"><legend>I want to <span class="req" aria-hidden="true">*</span></legend><div class="radios"><label><input type="radio" id="kind" name="kind" value="recipe" required> Submit a recipe</label><label><input type="radio" id="kind2" name="kind" value="suggestion"> Suggest a dish</label></div><p class="err" id="kind-err" role="alert"></p></fieldset>
<div class="form-row"><div><label for="title">Dish name <span class="req" aria-hidden="true">*</span></label><input id="title" name="title" required aria-required="true" aria-describedby="title-err" type="text" placeholder="e.g. Fritada"><p class="err" id="title-err" role="alert"></p></div>
<div><label for="region">Region <span class="req" aria-hidden="true">*</span></label><select id="region" name="region" required aria-required="true" aria-describedby="region-err"><option value="">Choose a region</option><option>Costa (coast)</option><option>Sierra (Andes)</option><option>Oriente (Amazon)</option><option>Galápagos</option></select><p class="err" id="region-err" role="alert"></p></div></div>
<div><label for="ingredients">Ingredients</label><textarea id="ingredients" name="ingredients" aria-describedby="ingredients-err ingredients-hint" data-min="10" maxlength="1000"></textarea><p class="hint" id="ingredients-hint">One per line. Recommended if you’re submitting a recipe.</p><p class="err" id="ingredients-err" role="alert"></p></div>
<div><label for="method">Method or notes <span class="req" aria-hidden="true">*</span></label><textarea id="method" name="method" required aria-required="true" aria-describedby="method-err method-hint" data-min="20" maxlength="1500"></textarea><p class="hint" id="method-hint">Tell us how it’s made, or why you’d like to see it.</p><p class="err" id="method-err" role="alert"></p></div>
<button class="btn btn-primary" type="submit">Send submission</button>
<p class="form-status" role="status" tabindex="-1"><?= htmlspecialchars($status) ?></p></form></div></div>
</main>
<footer class="footer">
  <div class="container footer-grid">
    <div><h3>Gathered Table</h3><p>Ecuadorian recipes for the people who make your table feel like home.</p></div>
    <div><h4>Explore</h4><a href="recipes.html">Recipes</a><a href="about.html">About</a><a href="submit.php">Share a recipe</a><a href="contact.php">Contact</a></div>
    <div><h4>Follow</h4><a href="https://instagram.com">Instagram</a><a href="https://pinterest.com">Pinterest</a></div>
    <div><h4>From the kitchen</h4><p>“Cook with the season. Serve with generosity.”</p></div>
  </div>
  <div class="container footer-bottom">© 2026 Gathered Table. Built as a static HTML/CSS/JS school project.</div>
</footer>
<script src="js/main.js"></script>
</body>
</html>
