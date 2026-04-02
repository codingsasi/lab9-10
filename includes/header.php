<?php
if (!isset($title)) {
    $title = 'Lab 9–10';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($title); ?></title>
  <link rel="stylesheet" href="css/style.css">
  <?php /* Slide example: <link rel="icon" href="img/algomau.png" type="image/png"> */ ?>
</head>
<body class="site-body d-flex flex-column min-vh-100">
  <header class="site-header border-bottom bg-body-tertiary">
    <nav class="navbar navbar-expand-lg navbar-light bg-body-tertiary">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Site</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
          aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
          <div class="navbar-nav me-auto mb-2 mb-lg-0">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="labsolutions.php">Lab Solutions</a>
            <a class="nav-link" href="signupform.php">Sign up</a>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary btn-sm" href="loginform.php">Login</a>
            <a class="btn btn-primary btn-sm" href="signupform.php">Sign up</a>
            <a class="btn btn-outline-secondary btn-sm" href="logout.php">Logout</a>
          </div>
        </div>
      </div>
    </nav>
  </header>
