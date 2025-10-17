<?php
require 'config.php';
if (!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user($pdo);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $book_name = trim($_POST['book_name'] ?? '');
  $author_name = trim($_POST['author_name'] ?? '');
  if (!isset($_FILES['pdf']) || $_FILES['pdf']['error'] !== UPLOAD_ERR_OK) {
    $message = 'Please select a PDF file.';
  } else {
    $f = $_FILES['pdf'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    if ($ext !== 'pdf') {
      $message = 'Only PDF files are allowed.';
    } else {
      $uploads_dir = __DIR__ . '/uploads';
      if (!is_dir($uploads_dir)) mkdir($uploads_dir, 0777, true);
      $newname = time() . '_' . bin2hex(random_bytes(6)) . '.pdf';
      if (move_uploaded_file($f['tmp_name'], $uploads_dir . '/' . $newname)) {
        $stmt = $pdo->prepare('INSERT INTO books (user_id, book_name, author_name, filename, original_name) VALUES (?,?,?,?,?)');
        $stmt->execute([$user['id'], $book_name ?: 'Untitled', $author_name ?: 'Unknown', $newname, $f['name']]);
        header('Location: upload.php');
        exit;
      } else {
        $message = 'Upload failed - check folder permissions.';
      }
    }
  }
}

$stmt = $pdo->prepare('SELECT * FROM books WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$mybooks = $stmt->fetchAll();
?><!doctype html><html><head><meta charset="utf-8"><title>Upload • Bookly Pro</title><link rel="stylesheet" href="style.css"></head><body><script src="bg.js"></script><div class="container"><header><img src="assets/icons/logo.png" class="logo"><h1>Bookly Pro</h1></header><div class="upload-box panel fade-in"><h2>Upload a Book (PDF only)</h2><p class="small">Please upload PDF files. Maximum file size depends on your PHP settings.</p><?php if($message): ?><p class="message"><?=htmlspecialchars($message)?></p><?php endif; ?><form method="post" enctype="multipart/form-data" style="display:grid;gap:10px;margin-top:12px"><input name="author_name" placeholder="Author name" required><input name="book_name" placeholder="Book name" required><input type="file" name="pdf" accept="application/pdf" required><div class="center-row" style="margin-top:6px"><button class="btn btn-primary" type="submit">Upload PDF</button></div></form></div><h2 style="text-align:center;margin-top:18px">My Uploaded Books</h2><div class="grid"><?php if(count($mybooks)===0) echo '<p style="text-align:center;color:rgba(255,255,255,0.75)">No uploaded books yet.</p>'; foreach($mybooks as $b): ?><div class="book-card panel fade-in"><img src="https://picsum.photos/seed/my<?=$b['id']?>/600/800" alt="cover"><h4 style="margin-top:10px"><?=htmlspecialchars($b['book_name'])?></h4><p class="small"><?=htmlspecialchars($b['author_name'])?></p><div style="display:flex;gap:8px;margin-top:8px"><a class="btn btn-primary" href="view.php?id=<?=$b['id']?>" target="_blank">View</a><a class="btn" href="delete.php?id=<?=$b['id']?>" onclick="return confirm('Delete this book?')">Delete</a></div></div><?php endforeach; ?></div></div></body></html>