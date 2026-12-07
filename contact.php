<?php
require_once 'db.php';
$status = '';
if (isset($_GET['sent'])) {
    $status = 'Thanks! Your message was sent.';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['cname'] ?? '');
    $email = trim($_POST['cemail'] ?? '');
    $msg   = trim($_POST['cmsg'] ?? '');

    if ($name === '' || strlen($msg) < 10 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $status = 'Please complete all required fields and try again.';
    } else {
        $query = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
        $query->bind_param('sss', $name, $email, $msg);
        if ($query->execute()) {
            $conn->close();
            header('Location: contact.php?sent=1');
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
  <title>Contact — Gathered Table</title>
  <meta name="description" content="Gathered Table: generous, home-style Ecuadorian recipes from the coast, the Andes and the Amazon.">
  <link rel="icon" href="images/logo.svg" type="image/svg+xml">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
  <div class="container nav">
    <a class="logo" href="index.html" aria-label="Gathered Table, home"><img src="images/logo.svg" alt="" width="36" height="36">Gathered Table</a>
    <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="navLinks"><span></span></button>
    <nav class="nav-links" id="navLinks" aria-label="Main"><a href="recipes.html">Recipes</a><a href="about.html">About</a><a href="submit.php">Share a recipe</a><a href="contact.php" aria-current="page">Contact</a></nav>
  </div>
</header>
<main>
<div class="container"><div class="page-hero"><div class="eyebrow">Say hello</div><h1>We’d love to hear what’s cooking.</h1><p>Questions, feedback or a recipe request? Send a note.</p></div>
<div class="form-wrap"><form class="vform" method="POST" action="contact.php" data-native aria-label="Contact form">
<div class="form-row"><div><label for="cname">Your name <span class="req" aria-hidden="true">*</span></label><input id="cname" name="cname" required aria-required="true" aria-describedby="cname-err" type="text" autocomplete="name"><p class="err" id="cname-err" role="alert"></p></div><div><label for="cemail">Email <span class="req" aria-hidden="true">*</span></label><input id="cemail" name="cemail" required aria-required="true" aria-describedby="cemail-err" type="email" autocomplete="email"><p class="err" id="cemail-err" role="alert"></p></div></div>
<div><label for="cmsg">Message <span class="req" aria-hidden="true">*</span></label><textarea id="cmsg" name="cmsg" required aria-required="true" aria-describedby="cmsg-err" data-min="10" maxlength="800"></textarea><p class="err" id="cmsg-err" role="alert"></p></div>
<button class="btn btn-primary" type="submit">Send message</button><p class="form-status" role="status" tabindex="-1"><?= htmlspecialchars($status) ?></p></form></div>
<section class="faq prose" style="margin-bottom:56px"><h2>Before you write</h2><details><summary>Can I substitute an ingredient?</summary><p>Yes. Each recipe has a notes section with swaps for ingredients that are hard to find outside Ecuador.</p></details><details><summary>How do I submit my own recipe?</summary><p>Use the Share a recipe page. We review every submission.</p></details><details><summary>Do you reply to every message?</summary><p>We try to reply within a few days.</p></details></section></div>
<section class="newsletter">
  <div class="container newsletter-inner">
    <div><div class="eyebrow">From the kitchen</div><h2>A delicious note, every other Sunday.</h2><p>One Ecuadorian recipe, one story, and a few pantry tips.</p></div>
    <form class="signup vform" method="post" action="newsletter.php" data-endpoint="newsletter.php" data-success="Thanks for signing up! Check your inbox soon.">
      <label class="sr" for="nl-email" style="position:absolute;left:-999px">Your email address</label>
      <input id="nl-email" name="email" type="email" placeholder="Your email address" autocomplete="email" required aria-describedby="nl-email-err">
      <button type="submit">Get the note</button>
      <p class="err" id="nl-email-err" role="alert"></p>
      <p class="form-status" role="status" tabindex="-1"></p>
    </form>
  </div>
</section>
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
