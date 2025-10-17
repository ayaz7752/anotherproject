<?php
require 'config.php';
if(!is_logged_in()) { header('Location: login.php'); exit; }
$user = current_user($pdo);

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['deliver_book'])){
  $book = trim($_POST['deliver_book']);
  $format = $_POST['format'] ?? 'softcopy';
  $addr = trim($_POST['postal_address'] ?? '');
  $contact = trim($_POST['contact_number'] ?? '');
  if($book && $addr){
    $pdo->prepare('INSERT INTO orders (user_id,book_name,format_type,postal_address,contact_number,status) VALUES (?,?,?,?,?,?)')->execute([$user['id'],$book,$format,$addr,$contact,'on the way']);
    header('Content-Type: application/json'); echo json_encode(['status'=>'ok']); exit;
  } else {
    header('Content-Type: application/json'); echo json_encode(['status'=>'error','message'=>'Please fill required fields']); exit;
  }
}

$books = [];
for($i=1;$i<=50;$i++) $books[] = 'Member Book #'.$i;
$discounts = array_map(function($x){ return rand(5,60); }, range(1,50));
?><!doctype html><html><head><meta charset="utf-8"><title>Member Collection • Bookly</title><link rel="stylesheet" href="style.css"></head><body><script src="bg.js"></script><div class="container"><header><img src="assets/icons/logo.png" class="logo"><h1>Bookly Pro</h1></header><h2>Member Collection — Best Picks</h2><div class="grid" style="margin-top:18px"><?php foreach($books as $i=>$name): ?><div class="panel book-card fade-in"><img src="https://picsum.photos/seed/m<?=($i+1)?>/400/600"><h4 style="margin-top:8px"><?=htmlspecialchars($name)?></h4><p class="small">Discount: <?=$discounts[$i]?>% off</p><div style="display:flex;gap:8px;margin-top:8px"><a class="btn btn-primary" href="#">View</a><button class="btn" onclick="openDelivery('<?=htmlspecialchars($name)?>')">Home Delivery</button></div></div><?php endforeach; ?></div></div>

<!-- Delivery Modal (JS) -->
<div id="deliveryModal" class="modal-backdrop" style="display:none;">
  <div class="modal">
    <h3>Home Delivery</h3>
    <form id="deliveryForm">
      <label class="small">Book Name</label>
      <select name="deliver_book" id="deliver_book"><option value="">-- Select --</option><?php foreach($books as $mb) echo '<option>'.htmlspecialchars($mb).'</option>'; ?></select>
      <label class="small">Format</label>
      <select name="format"><option value="hardcopy">Hardcopy</option><option value="softcopy" selected>Softcopy</option><option value="cd">CD</option></select>
      <label class="small">Postal Address</label>
      <textarea name="postal_address" required style="min-height:120px"></textarea>
      <label class="small">Contact Number</label>
      <input type="text" name="contact_number" placeholder="03xx-xxxxxxx">
      <div class="center-row" style="margin-top:12px">
        <button type="submit" class="btn btn-primary">Confirm Delivery</button>
        <button type="button" class="btn" id="cancelBtn">Cancel</button>
      </div>
    </form>
  </div>
</div>

<div id="successModal" class="modal-backdrop" style="display:none;"><div class="modal" style="max-width:420px;text-align:center"><div class="success-check">✓</div><h3>Your order is on the way!</h3><a class="btn btn-primary" href="books.php">Back to Books</a></div></div>

<script>
function openDelivery(book){ document.getElementById('deliver_book').value = book; document.getElementById('deliveryModal').style.display='flex'; document.body.style.overflow='hidden'; }
document.getElementById('cancelBtn').addEventListener('click', function(){ document.getElementById('deliveryModal').style.display='none'; document.body.style.overflow='auto'; });

document.getElementById('deliveryForm').addEventListener('submit', function(e){ e.preventDefault(); var form = e.currentTarget; var data = new FormData(form); fetch(window.location.href, {method:'POST', body: data, headers:{'X-Requested-With':'XMLHttpRequest'}}).then(r=>r.json()).then(j=>{ if(j.status==='ok'){ document.getElementById('deliveryModal').style.display='none'; document.getElementById('successModal').style.display='flex'; } else alert(j.message||'Error'); }).catch(err=>alert('Request failed'));
});
</script>

</body></html>