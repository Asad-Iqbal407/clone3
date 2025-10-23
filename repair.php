<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/functions.php';
require_login();

$errors = [];
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    check_csrf();
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $collection = (int)($_POST['collection'] ?? 0);
    $desc  = trim($_POST['description'] ?? '');

    if ($brand==='' || $model==='' || $desc==='') $errors[] = 'Please fill required fields.';

    $p1 = $p2 = $p3 = null;
    if (!$errors) {
      $p1 = handle_image_upload($_FILES['picture1'] ?? [], true);
      $p2 = handle_image_upload($_FILES['picture2'] ?? [], false);
      $p3 = handle_image_upload($_FILES['picture3'] ?? [], false);

      $st = $pdo->prepare("INSERT INTO repair_requests (user_id,brand,model,collection_service,description,picture1,picture2,picture3) VALUES (?,?,?,?,?,?,?,?)");
      $st->execute([
        $_SESSION['user']['id'], $brand, $model, $collection, $desc, $p1, $p2, $p3
      ]);
      $success = "Repair request submitted! Ticket #".$pdo->lastInsertId();
    }
  } catch (Throwable $e) {
    $errors[] = $e->getMessage();
  }
}

require __DIR__.'/includes/header.php';
?>

<div class="breadcrumbs"><a href="index.php">Repair</a> › Create Ticket</div>

<section class="card">
  <h1>Book a Repair</h1>
  <p class="note">Logged in as <?=e($_SESSION['user']['email'])?>. Upload up to 3 pictures of the issue.</p>

  <?php if ($success): ?>
    <p class="note" style="color:green"><?=e($success)?></p>
  <?php endif; ?>
  <?php if ($errors): ?>
    <ul class="note" style="color:#e53935"><?php foreach ($errors as $e){ echo "<li>".e($e)."</li>"; } ?></ul>
  <?php endif; ?>

  <form method="post" enctype="multipart/form-data" data-validate>
    <?php csrf_field(); ?>
    <div class="form-grid">
      <div class="form-group">
        <label>Cellphone Brand *</label>
        <input name="brand" required placeholder="Ex.: Apple" value="<?=e($_POST['brand'] ?? '')?>">
      </div>
      <div class="form-group">
        <label>Cellphone Model *</label>
        <input name="model" required placeholder="Ex.: iPhone 12 Pro Max" value="<?=e($_POST['model'] ?? '')?>">
      </div>
      <div class="form-group">
        <label>Collection Service *</label>
        <div>
          <label><input type="radio" name="collection" value="1" <?=isset($_POST['collection']) && $_POST['collection']=='1'?'checked':''?>> Yes</label>
          <label style="margin-left:16px"><input type="radio" name="collection" value="0" <?=!isset($_POST['collection']) || $_POST['collection']=='0'?'checked':''?>> No</label>
        </div>
      </div>
    </div>

    <div class="form-grid">
      <div class="form-group">
        <label>Picture 1 *</label>
        <input type="file" name="picture1" accept="image/*" required>
      </div>
      <div class="form-group">
        <label>Picture 2</label>
        <input type="file" name="picture2" accept="image/*">
      </div>
      <div class="form-group">
        <label>Picture 3</label>
        <input type="file" name="picture3" accept="image/*">
      </div>
    </div>

    <div class="form-group">
      <label>Problem Description *</label>
      <textarea name="description" required placeholder="Describe the problem..."><?=e($_POST['description'] ?? '')?></textarea>
    </div>

    <div class="form-actions">
      <button class="btn"><i class="fa-solid fa-paper-plane"></i> Submit Request</button>
    </div>
  </form>
</section>

<?php include __DIR__.'/includes/footer.php'; ?>