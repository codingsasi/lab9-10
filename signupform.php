<?php
$title = 'Sign up';
require __DIR__ . '/includes/header.php';
$err = isset($_GET['err']) ? (string) $_GET['err'] : '';
$errMsg = [
    'db' => 'Cannot connect to the database. Check MySQL is running and PHP has the pdo_mysql extension.',
    'match' => 'Passwords did not match.',
    'email' => 'Invalid email address.',
    'dupe' => 'That username or email is already registered.',
    'save' => 'Could not save your account. Check the server logs or database setup.',
];
?>
<main class="container flex-grow-1 py-4">
  <h1 class="h3 mb-4">Create account</h1>
  <?php if ($err !== '' && isset($errMsg[$err])): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($errMsg[$err]); ?></div>
  <?php endif; ?>
  <form class="row g-3 col-lg-10" action="signup.php" method="post" id="signupForm" autocomplete="on">
    <div class="col-md-6">
      <label class="form-label" for="first_name">First name</label>
      <input type="text" class="form-control" id="first_name" name="first_name" required>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="last_name">Last name</label>
      <input type="text" class="form-control" id="last_name" name="last_name" required>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="username">Username</label>
      <input type="text" class="form-control" id="username" name="username" required>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="email">Email</label>
      <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="col-md-6">
      <label class="form-label" for="password">Password</label>
      <input type="password" class="form-control" id="password" name="password" required minlength="8">
    </div>
    <div class="col-md-6">
      <label class="form-label" for="confirm_password">Confirm password</label>
      <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="8">
      <div class="invalid-feedback" id="pwMatchFeedback">Passwords must match.</div>
    </div>
    <div class="col-12">
      <label class="form-label" for="address">Address</label>
      <input type="text" class="form-control" id="address" name="address" required>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="city">City</label>
      <input type="text" class="form-control" id="city" name="city" required>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="province">Province</label>
      <input type="text" class="form-control" id="province" name="province" required>
    </div>
    <div class="col-md-4">
      <label class="form-label" for="postal_code">Postal code</label>
      <input type="text" class="form-control" id="postal_code" name="postal_code" required>
    </div>
    <div class="col-12">
      <button type="submit" class="btn btn-primary" id="signupSubmit">Register</button>
    </div>
  </form>
</main>
<script src="js/passwordcheck.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
