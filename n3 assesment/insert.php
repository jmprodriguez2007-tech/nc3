<?php
include("db.php");

if (isset($_POST['product_id']) && isset($_POST['user']) && isset($_POST['contact'])) {
    
    // Sanitize inputs
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $user       = mysqli_real_escape_string($conn, $_POST['user']);
    $contact    = mysqli_real_escape_string($conn, $_POST['contact']);
    $qty        = (int)$_POST['qty']; // Gawing integer para sa math

    // 1. Kunin muna ang presyo at current stock
    $result = mysqli_query($conn, "SELECT price, stock_quantity FROM products WHERE product_id = '$product_id'");
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        $price = $product['price'];
        $current_stock = $product['stock_quantity'];
        $totalprice = $price * $qty;

        // 2. Check kung sapat ang stock
        if ($current_stock >= $qty) {
            
            // 3. I-update ang stock (Bawasan)
            $new_stock = $current_stock - $qty;
            mysqli_query($conn, "UPDATE products SET stock_quantity = '$new_stock' WHERE product_id = '$product_id'");

            // 4. I-insert ang order (Nilagyan ko ng comma yung query mo)
            $sql = "INSERT INTO orders (product_id, customer_name, contact_number, quantity, totalprice) 
                    VALUES ('$product_id', '$user', '$contact', '$qty', '$totalprice')";

            if (mysqli_query($conn, $sql)) {
                echo "<script>
                        alert('Order Placed Successfully! Total: ₱" . number_format($totalprice, 2) . "');
                        window.location.href='lio.php';
                      </script>";
            } else {
                echo "Error sa Order: " . mysqli_error($conn);
            }
        } else {
            echo "<script>
                    alert('Insufficient Stock! Only " . $current_stock . " left.');
                    window.location.href='lio.php';
                  </script>";
        }
    }
} else {
    header("Location: lio.php");
}

mysqli_close($conn);
?>