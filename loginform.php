<?php
$title = 'Login';
require __DIR__ . '/includes/header.php';
?>
<main class="container flex-grow-1 py-4">
  <h1 class="h3 mb-4">Login</h1>
  <form class="col-md-6 col-lg-4" action="login.php" method="post" autocomplete="on">
    <div class="mb-3">
      <label class="form-label" for="email">Email</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password">Password</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary">Log in</button>
  </form>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
