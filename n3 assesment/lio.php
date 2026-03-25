<?php
include("db.php"); // Connection variable $conn
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lio shop | Products</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="bootstrap/js/bootstrap.bundle.min.js"></script>

    <style>
 :root { --leafy-green: #28a745; }

body { background-color: #ffffff; font-family: 'Segoe UI', Arial, sans-serif; }

header { background-color: #e6f4ea; border-bottom: 2px solid var(--leafy-green); padding: 12px; text-align: center; }

header .logo img { max-height: 55px; width: auto; max-width: 90%; object-fit: contain; }

.product-card { 
    border: 1px solid #ddd; 
    border-radius: 16px; 
    background: #e6f4ea; 
    height: 100%; 
    display: flex; 
    flex-direction: column; 
    padding: 6px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.img-wrapper { 
    width: 100%; 
    height: 170px; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    overflow: hidden; 
    background-color: #fff; 
    padding: 12px; 
    border-radius: 12px;
}

.img-wrapper img { max-width: 100%; max-height: 100%; object-fit: contain; }

.card-body { padding: 10px 12px; flex-grow: 1; border-radius: 12px; }

.product-name { 
    font-weight: 600; 
    font-size: 0.9rem; 
    height: 42px; 
    overflow: hidden; 
    display: -webkit-box; 
    -webkit-line-clamp: 2; 
    -webkit-box-orient: vertical; 
    line-height: 1.3; 
    margin-bottom: 6px; 
}

.product-price { color: var(--leafy-green); font-weight: bold; font-size: 1.05rem; display: block; margin-bottom: 4px; }

.stock-label { font-size: 0.75rem; color: #28a745; margin-bottom: 8px; display: block; }

.btn-buy { 
    background-color: var(--leafy-green); 
    color: #ffffff; 
    border-radius: 18px; 
    font-weight: 600; 
    border: none; 
    padding: 7px; 
    font-size: 0.85rem; 
}

.btn-buy:hover { background-color: #1e7e34; color: #ffffff; }

.modal-content { border-radius: 14px; padding: 5px; }

.modal-img-container { text-align: center; margin-bottom: 12px; }

.modal-img-container img { max-height: 170px; max-width: 100%; object-fit: contain; }

.total-box { 
    background-color: #2e7d32; 
    border: 1px solid #1b5e20; 
    padding: 12px; 
    text-align: center; 
    border-radius: 10px;
}

@media (max-width: 576px) {
    .img-wrapper { height: 130px; }
    .product-name { font-size: 0.8rem; height: 34px; }
}
    </style>
</head>

<body>

<header>
    <div class="logo"><img src="pics/watsons7170-removebg-preview.png" alt="Logo"></div>
    <nav>
        <b>
            Products
        </b>
    </nav>
</header>

<div class="container mt-4 mb-5">
    <div class="row g-2 g-md-3">

    <?php
    $sql = "SELECT * FROM products";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $is_out_of_stock = ($row['stock_quantity'] <= 0);
    ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card">
                <div class="img-wrapper">
                    <img src="images/<?= $row['product_image'] ?>" alt="Product">
                </div>
                <div class="card-body">
                    <span class="product-name"><?= $row['product_name'] ?></span>
                    <span class="product-price">₱<?= number_format($row['price'], 2) ?></span>
                    <span class="stock-label">Stock: <?= $row['stock_quantity'] ?></span>
                    <button class="btn btn-buy w-100" data-bs-toggle="modal" data-bs-target="#order-<?= $row['product_id'] ?>" <?= $is_out_of_stock ? 'disabled' : '' ?>>
                        <?= $is_out_of_stock ? 'SOLD OUT' : 'BUY NOW' ?>
                    </button>
                </div>
            </div>

            <div class="modal fade" id="order-<?= $row['product_id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">Order Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="modal-img-container">
                                <img src="images/<?= $row['product_image'] ?>" alt="Product">
                            </div>
                            <div class="text-center mb-3">
                                <h5 class="fw-bold mb-0"><?= $row['product_name'] ?></h5>
                                <small class="text-muted">Stock Available: <?= $row['stock_quantity'] ?></small>
                            </div>

                            <form action="insert.php" method="post" onsubmit="return validateStock(<?= $row['product_id'] ?>)">
                                <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                                <input type="hidden" id="base-price-<?= $row['product_id'] ?>" value="<?= $row['price'] ?>">

                                <div class="row g-2">
                                    <div class="col-12">
                                        <label class="form-label small fw-bold">QUANTITY</label>
                                        <div class="input-group">
                                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(<?= $row['product_id'] ?>, -1)">-</button>
                                            <input type="number" class="form-control text-center fw-bold" id="qty-<?= $row['product_id'] ?>" name="qty" value="1" min="1" max="<?= $row['stock_quantity'] ?>" oninput="updateTotal(<?= $row['product_id'] ?>)">
                                            <button type="button" class="btn btn-outline-secondary" onclick="changeQty(<?= $row['product_id'] ?>, 1)">+</button>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <input type="text" class="form-control" name="user" placeholder="Name" required>
                                    </div>
                                    <div class="col-12">
                                        <input type="tel" class="form-control" name="contact" placeholder="Contact Number" pattern="[0-9]*" inputmode="numeric" onkeypress="return event.charCode >= 48 && event.charCode <= 57" required>
                                    </div>
                                    <div class="col-12">
                                        <textarea class="form-control" name="address" rows="2" placeholder="Address" required></textarea>
                                    </div>

                                    <div class="col-12 mt-2">
                                        <div class="total-box">
                                            <span class="text-muted small d-block">TOTAL PRICE</span>
                                            <span class="fs-3 fw-bold">₱<span id="display-total-<?= $row['product_id'] ?>"><?= number_format($row['price'], 2) ?></span></span>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-buy w-100 mt-3 py-3">CONFIRM ORDER</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
    </div>
</div>

<script>
function updateTotal(id) {
    const price = parseFloat(document.getElementById(`base-price-${id}`).value);
    const qtyInput = document.getElementById(`qty-${id}`);
    const maxStock = parseInt(qtyInput.getAttribute('max'));
    let qty = parseInt(qtyInput.value);

    if (qty > maxStock) {
        alert("Only " + maxStock + " units available.");
        qty = maxStock;
        qtyInput.value = maxStock;
    }
    if (isNaN(qty) || qty < 1) qty = 0;
    const total = (price * qty).toLocaleString('en-US', { minimumFractionDigits: 2 });
    document.getElementById(`display-total-${id}`).innerText = total;
}

function changeQty(id, delta) {
    const qtyInput = document.getElementById(`qty-${id}`);
    const maxStock = parseInt(qtyInput.getAttribute('max'));
    let newVal = (parseInt(qtyInput.value) || 1) + delta;
    if (newVal < 1) newVal = 1;
    if (newVal > maxStock) newVal = maxStock;
    qtyInput.value = newVal;
    updateTotal(id);
}

function validateStock(id) {
    const qty = parseInt(document.getElementById(`qty-${id}`).value);
    return (qty > 0 && !isNaN(qty));
}
</script>

</body>
</html>