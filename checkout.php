<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$session_id = session_id();

$stmt = $conn->prepare("
    SELECT c.*, b.title, b.download_url,
           CASE c.format
             WHEN 'ebook' THEN b.price_ebook
             WHEN 'paperback' THEN b.price_paperback
             WHEN 'hardcover' THEN b.price_hardcover
             ELSE b.price
           END AS price
    FROM cart c
    JOIN books b ON c.book_id = b.book_id
    WHERE " . ($user_id ? "c.user_id = ?" : "c.session_id = ?")
);
$user_id ? $stmt->bind_param("i", $user_id) : $stmt->bind_param("s", $session_id);
$stmt->execute();
$result = $stmt->get_result();

$cart_items = [];
$total = 0;
$has_ebook = false;
while ($row = $result->fetch_assoc()) {
    $row['subtotal'] = $row['price'] * $row['quantity'];
    $total += $row['subtotal'];
    if ($row['format'] === 'ebook') $has_ebook = true;
    $cart_items[] = $row;
}

// Order placement
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'];
    $name = $_POST['name']; $email = $_POST['email']; $phone = $_POST['phone'];
    $address = $_POST['address'] ?? ''; $city = $_POST['city'] ?? ''; $state = $_POST['state'] ?? ''; $pincode = $_POST['pincode'] ?? '';

    $stmt = $conn->prepare("INSERT INTO orders (user_id, session_id, total_amount, name, email, address, city, state, pincode, phone, payment_method) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isdssssssss", $user_id, $session_id, $total, $name, $email, $address, $city, $state, $pincode, $phone, $payment_method);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    foreach ($cart_items as $item) {
        $oi = $conn->prepare("INSERT INTO order_items (order_id, book_id, format, quantity, price) VALUES (?, ?, ?, ?, ?)");
        $oi->bind_param("iisid", $order_id, $item['book_id'], $item['format'], $item['quantity'], $item['price']);
        $oi->execute();
    }

    $ebooks = [];
    $ebook_stmt = $conn->prepare("
        SELECT b.title, b.download_url FROM order_items oi
        JOIN books b ON oi.book_id = b.book_id
        WHERE oi.order_id = ? AND oi.format = 'ebook'
    ");
    $ebook_stmt->bind_param("i", $order_id);
    $ebook_stmt->execute();
    $result = $ebook_stmt->get_result();
    while ($e = $result->fetch_assoc()) $ebooks[] = $e;

    $conn->query($user_id ? "DELETE FROM cart WHERE user_id = $user_id" : "DELETE FROM cart WHERE session_id = '$session_id'");

    header('Content-Type: application/json');
    echo json_encode(['success'=>true, 'ebooks'=>$ebooks]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background-color: #f5ebdc; /* Warmer light beige background */
}
.checkout-container .bg-white {
    background-color: #faebd7 !important; /* Antique white - slightly warmer beige */
    border: 1px solid #d4b483; /* Light brown border */
}
.btn-success {
    background-color: #8B4513; /* Brown color for buttons */
    border-color: #8B4513;
}
.btn-success:hover {
    background-color: #A0522D; /* Darker brown on hover */
    border-color: #A0522D;
}
.list-group-item {
    background-color: #fff8f0; /* Warmer off-white for list items */
}
.modal-content {
    background-color: #faebd7; /* Matching the form background */
}
@media (min-width: 768px){
  .checkout-container { display: flex; gap: 30px; }
}
.checkout-heading {
    color: #5C4033; /* Dark brown color */
}
.btn-beige {
    background-color: #f8f4e9; /* Matching your form background */
    border-color: #d4b483; /* Light brown border */
    color: #5C4033; /* Dark brown text for contrast */
}
.btn-beige:hover {
    background-color: #e8d9b5; /* Slightly darker beige on hover */
    border-color: #c4a46b;
}
</style>
</head>
<body>
<div class="container py-5" style="background-color:white;">
<h2 class="mb-4 checkout-heading">Checkout</h2>
<?php if (!$cart_items): ?><div class="alert alert-info">Your cart is empty.</div>
<?php else: ?>
<div class="checkout-container">
<!-- Left: Form -->
<form id="checkoutForm" class="bg-white p-4 rounded shadow-sm flex-fill" style="min-width:300px;">
<div class="mb-3"><label>Name</label><input name="name" class="form-control" required></div>
<div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>

<?php if (!$has_ebook): ?>
<div class="mb-3"><label>Address</label><textarea name="address" class="form-control" required></textarea></div>
<div class="mb-3"><label>City</label><input name="city" class="form-control" required></div>
<div class="mb-3"><label>State</label><input name="state" class="form-control" required></div>
<div class="mb-3"><label>Pincode</label><input name="pincode" class="form-control" required></div>
<?php endif; ?>

<div class="mb-3"><label>Phone</label><input name="phone" class="form-control" required></div>

<div class="mb-3"><label>Payment Method</label>
<?php if (!$has_ebook): ?>
<div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="COD" checked> COD</div>
<?php endif; ?>
<div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="UPI" <?= $has_ebook ? 'checked' : '' ?>> UPI</div>
<div class="form-check"><input class="form-check-input" type="radio" name="payment_method" value="Card"> Credit/Debit</div>
</div>

<div id="upiField" class="mb-3" style="display:none;"><label>UPI ID</label><input name="upi_id" class="form-control"></div>
<div id="cardFields" style="display:none;">
<div class="mb-3"><label>Card Number</label><input name="card_number" class="form-control"></div>
<div class="mb-3"><label>CVV</label><input name="cvv" class="form-control"></div>
<div class="mb-3"><label>PIN</label><input name="pin" class="form-control"></div>
</div>

<button class="btn btn-success w-100">Place Order</button>
</form>

<!-- Right: Order Summary -->
<div class="bg-white p-4 rounded shadow-sm flex-fill" style="min-width:300px;">
<h5>Order Summary</h5>
<ul class="list-group mb-3">
<?php foreach ($cart_items as $item): ?>
<li class="list-group-item d-flex justify-content-between">
<?= htmlspecialchars($item['title']) ?> (<?= htmlspecialchars($item['format']) ?>)
<span>₹<?= number_format($item['subtotal'],2) ?></span>
</li>
<?php endforeach; ?>
<li class="list-group-item d-flex justify-content-between fw-bold"><span>Total</span><span>₹<?= number_format($total,2) ?></span></li>
</ul>
</div>
</div>
<?php endif; ?>
</div>

<div class="modal fade" id="orderSuccessModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content text-center"><div class="modal-body" id="orderSuccessBody"></div></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleFields(){
const pay = document.querySelector('input[name="payment_method"]:checked')?.value;
document.getElementById('upiField').style.display = (pay==='UPI') ? 'block' : 'none';
document.getElementById('cardFields').style.display = (pay==='Card') ? 'block' : 'none';
}
document.querySelectorAll('input[name="payment_method"]').forEach(el => el.addEventListener('change', toggleFields)); toggleFields();

document.getElementById('checkoutForm')?.addEventListener('submit', async function(e){
e.preventDefault();
const res = await fetch('checkout.php', {method:'POST',body:new FormData(this)});
const data = await res.json();
if(data.success){
let msg = '<h5 style="color:green;">🎉 Order placed!</h5>';
if(data.ebooks?.length){
msg+='<hr><h6>Download your eBooks:</h6>';
data.ebooks.forEach(b=>{
    msg+=`<a href="${b.download_url}" class="btn btn-beige btn-sm m-1" download onclick="window.downloadStarted = true;">${b.title}</a>`;
});
}
document.getElementById('orderSuccessBody').innerHTML = msg;
const m=new bootstrap.Modal('#orderSuccessModal', {backdrop: 'static', keyboard: false});
m.show();

// Only redirect if no eBooks to download
if(!data.ebooks?.length) {
    setTimeout(()=>{m.hide();location.href='index.php'},7000);
} else {
    // Check every second if download has started
    const checkDownload = setInterval(() => {
        if(window.downloadStarted) {
            clearInterval(checkDownload);
            setTimeout(()=>{m.hide();location.href='index.php'},2000);
        }
    }, 1000);
}
}else alert('Order Failed');
});

// Track if any download button was clicked
window.downloadStarted = false;
</script>
</body>
</html>