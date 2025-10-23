<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/functions.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    check_csrf();

    $first = trim($_POST['first_name'] ?? '');
    $last  = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $nif   = trim($_POST['nif'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $conf  = $_POST['confirm'] ?? '';

    if ($first === '' || $last === '' || $email === '' || $pass === '') $errors[] = 'Please fill all required fields.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
    if (strlen($pass) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($pass !== $conf) $errors[] = 'Passwords do not match.';

    if (!$errors) {
      // unique email
      $st = $pdo->prepare("SELECT id FROM users WHERE email = ?");
      $st->execute([$email]);
      if ($st->fetch()) $errors[] = 'Email already in use.';
    }

    if (!$errors) {
      $hash = password_hash($pass, PASSWORD_DEFAULT);
      $ins = $pdo->prepare("INSERT INTO users (first_name,last_name,email,phone,nif,password_hash) VALUES (?,?,?,?,?,?)");
      $ins->execute([$first,$last,$email,$phone,$nif,$hash]);

      $id = $pdo->lastInsertId();
      $_SESSION['user'] = [
        'id' => $id,
        'first_name' => $first,
        'last_name' => $last,
        'email' => $email
      ];
      set_flash('ok', 'Account created. Welcome!');
      header('Location: index.php');
      exit;
    }
  } catch (Throwable $e) {
    $errors[] = $e->getMessage();
  }
}

require __DIR__.'/includes/header.php';
?>
<div class="breadcrumbs"><a href="index.php">Account</a> › Register</div>

<section class="card">
  <h1>Register Account</h1>
  <p>If you already have an account with us, please login at the <a href="login.php">login page</a>.</p>

  <?php if ($msg = get_flash('ok')): ?>
    <p class="note" style="color:green"><?=e($msg)?></p>
  <?php endif; ?>
  <?php if ($errors): ?>
    <ul class="note" style="color:#e53935"><?php foreach ($errors as $e){ echo "<li>".e($e)."</li>"; } ?></ul>
  <?php endif; ?>

  <form method="post" data-validate>
    <?php csrf_field(); ?>
    <h3>Your Personal Details</h3>
    <div class="form-grid">
      <div class="form-group">
        <label>First Name *</label>
        <input name="first_name" required value="<?=e($_POST['first_name'] ?? '')?>" placeholder="First Name">
      </div>
      <div class="form-group">
        <label>Last Name *</label>
        <input name="last_name" required value="<?=e($_POST['last_name'] ?? '')?>" placeholder="Last Name">
      </div>
      <div class="form-group">
        <label>E‑Mail *</label>
        <input type="email" name="email" required value="<?=e($_POST['email'] ?? '')?>" placeholder="E-Mail">
      </div>
      <div class="form-group">
        <label>Telephone</label>
        <input name="phone" value="<?=e($_POST['phone'] ?? '')?>" placeholder="Telephone">
      </div>
      <div class="form-group">
        <label>NIF</label>
        <input name="nif" value="<?=e($_POST['nif'] ?? '')?>" placeholder="NIF">
      </div>
    </div>

    <h3>Your Password</h3>
    <div class="form-grid">
      <div class="form-group">
        <label>Password *</label>
        <input type="password" name="password" required placeholder="Password">
      </div>
      <div class="form-group">
        <label>Confirm Password *</label>
        <input type="password" name="confirm" required placeholder="Confirm Password">
      </div>
    </div>

    <div class="form-actions">
      <button class="btn">Continue</button>
    </div>
  </form>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>