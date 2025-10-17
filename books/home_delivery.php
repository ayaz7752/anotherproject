<?php
require 'config.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user($pdo);
$err = ''; $success = false; $saved_addr = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $book_name = trim($_POST['book_name'] ?? '');
  $format = $_POST['format'] ?? '';
  $postal = trim($_POST['postal_address'] ?? '');
  $contact = trim($_POST['contact_number'] ?? '');
  if ($book_name && $format && $postal) {
    $stmt = $pdo->prepare('INSERT INTO orders (user_id, book_name, format_type, postal_address, contact_number, status) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$user['id'], $book_name, $format, $postal, $contact, 'booked']);
    $success = true;
    $saved_addr = $postal;
  } else {
    $err = 'Please select a book, format and enter postal address.';
  }
}

$stmt = $pdo->prepare('SELECT book_name FROM books WHERE user_id = ? ORDER BY created_at DESC LIMIT 50');
$stmt->execute([$user['id']]);
$books = $stmt->fetchAll(PDO::FETCH_COLUMN);
if (count($books) === 0) { for ($i=1;$i<=20;$i++) $books[] = 'Member Book #'.$i; }
?><!doctype html><html><head><meta charset="utf-8"><title>Home Delivery • Bookly Pro</title><link rel="stylesheet" href="style.css"></head><body><script src="bg.js"></script><?php if($success): ?>
  <div class="full-overlay">
    <div class="overlay-card">
      <div class="check-anim">✓</div>
      <h2 style="margin-top:18px">Your order is booked! Thank you ❤️</h2>
      <p class="small" style="margin-top:6px">We will deliver to: <strong><?=htmlspecialchars($saved_addr)?></strong></p>
      <div style="margin-top:14px" class="center-row"><a class="btn btn-primary" href="books.php">Back to Books</a></div>
    </div>
  </div>
<?php else: ?>
<div class="container"><?php if($err) echo '<p style="color:#ffdede;text-align:center">'.htmlspecialchars($err).'</p>'; ?><div class="panel" style="max-width:720px;margin:40px auto"><h2 style="margin-top:0">Home Delivery</h2><p class="small">Fill delivery details below and we'll handle the rest.</p><form method="post" style="display:grid;gap:12px;margin-top:12px"><label class="small">Book Name</label><select name="book_name" required><option value="">-- Select Book --</option><?php foreach($books as $b) echo '<option>'.htmlspecialchars($b).'</option>'; ?></select><label class="small">Format</label><select name="format" required><option value="hardcopy">Hardcopy</option><option value="softcopy">Softcopy (PDF)</option><option value="cd">CD/DVD</option></select><label class="small">Postal Address</label><textarea name="postal_address" required style="min-height:120px"></textarea><label class="small">Contact Number</label><input type="text" name="contact_number" placeholder="03xx-xxxxxxx"><div class="center-row" style="margin-top:8px"><button class="btn btn-primary" type="submit">Confirm Delivery</button> <a class="btn" href="books.php">Cancel</a></div></form></div></div><?php endif; ?></body></html>