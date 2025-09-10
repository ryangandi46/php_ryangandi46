<?php
// soal2.php
session_start();

function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 1) {
        $_SESSION['nama'] = trim($_POST['nama'] ?? '');
        if ($_SESSION['nama'] === '') { $error = 'Nama wajib diisi.'; $step = 1; }
        else { $step = 2; }
    } elseif ($step === 2) {
        $_SESSION['umur'] = trim($_POST['umur'] ?? '');
        if ($_SESSION['umur'] === '' || !ctype_digit($_SESSION['umur'])) {
            $error = 'Umur harus berupa angka.'; $step = 2;
        } else { $step = 3; }
    } elseif ($step === 3) {
        $_SESSION['hobi'] = trim($_POST['hobi'] ?? '');
        if ($_SESSION['hobi'] === '') { $error = 'Hobi wajib diisi.'; $step = 3; }
        else { $step = 4; }
    }
}

$boxCss = 'style="width:360px;border:1px solid #555;padding:16px;margin:12px 0;font-family:Arial,Helvetica,sans-serif"';
$labelCss = 'style="display:inline-block;width:110px;font-weight:bold"';
$inputCss = 'style="padding:6px;width:180px"';
$btnCss   = 'style="padding:8px 14px;margin-top:16px"';
?>
<!doctype html>
<html lang="id">
<head><meta charset="utf-8"><title>Soal 2</title></head>
<body>
<h2>SOAL 2</h2>

<?php if ($error): ?>
<div style="color:#b00020;font-weight:bold"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($step === 1): ?>
<div <?= $boxCss ?>>
  <form method="post">
    <label <?= $labelCss ?>>Nama Anda :</label>
    <input type="text" name="nama" value="<?= e($_SESSION['nama'] ?? '') ?>" <?= $inputCss ?> autofocus>
    <br>
    <button type="submit" <?= $btnCss ?>>SUBMIT</button>
    <input type="hidden" name="step" value="1">
  </form>
</div>

<?php elseif ($step === 2): ?>
<div <?= $boxCss ?>>
  <form method="post">
    <label <?= $labelCss ?>>Umur Anda :</label>
    <input type="text" name="umur" value="<?= e($_SESSION['umur'] ?? '') ?>" <?= $inputCss ?> autofocus>
    <br>
    <button type="submit" <?= $btnCss ?>>SUBMIT</button>
    <input type="hidden" name="step" value="2">
  </form>
</div>

<?php elseif ($step === 3): ?>
<div <?= $boxCss ?>>
  <form method="post">
    <label <?= $labelCss ?>>Hobi Anda :</label>
    <input type="text" name="hobi" value="<?= e($_SESSION['hobi'] ?? '') ?>" <?= $inputCss ?> autofocus>
    <br>
    <button type="submit" <?= $btnCss ?>>SUBMIT</button>
    <input type="hidden" name="step" value="3">
  </form>
</div>

<?php elseif ($step === 4): ?>
<div <?= $boxCss ?>>
  <div><strong>Nama:</strong> <?= e($_SESSION['nama'] ?? '-') ?></div>
  <div><strong>Umur:</strong> <?= e($_SESSION['umur'] ?? '-') ?></div>
  <div><strong>Hobi:</strong> <?= e($_SESSION['hobi'] ?? '-') ?></div>
</div>
<?php endif; ?>

</body>
</html>
