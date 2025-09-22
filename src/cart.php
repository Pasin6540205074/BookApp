<?php
session_start();

// ✅ ลบสินค้า
if (isset($_GET['remove'])) {
    $removeId = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$removeId])) {
        unset($_SESSION['cart'][$removeId]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // รีindex array
    }
    header("Location: cart.php");
    exit;
}

// ✅ ชำระเงิน (clear cart)
if (isset($_POST['checkout'])) {
    $_SESSION['cart'] = [];
    echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'success',
                title: '✅ ชำระเงินสำเร็จ',
                text: 'ขอบคุณที่สั่งซื้อหนังสือกับเรา!',
                confirmButtonColor: '#667eea'
            }).then(() => {
                window.location = 'index.php';
            });
        }
    </script>";
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>🛒 ตะกร้าสินค้า</title>
    <link rel="stylesheet" href="style.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container cart-container">
        <h2>🛒 ตะกร้าสินค้า</h2>
        <?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) { ?>
            <form method="post">
                <table class="cart-table">
                    <tr>
                        <th>รูปภาพ</th>
                        <th>ชื่อหนังสือ</th>
                        <th>ผู้แต่ง</th>
                        <th>ราคา</th>
                        <th>จัดการ</th>
                    </tr>
                    <?php
                    $total = 0;
                    foreach ($_SESSION['cart'] as $index => $item) {
                        echo "
                        <tr>
                            <td><img src='".$item['cover_image']."' width='80' style='border-radius:8px;'></td>
                            <td>".$item['title']."</td>
                            <td>".$item['author']."</td>
                            <td class='book-price'>฿".$item['price']."</td>
                            <td><a href='cart.php?remove=$index' class='btn-primary' style='background:#e74c3c;'>ลบ</a></td>
                        </tr>";
                        $total += $item['price'];
                    }
                    ?>
                    <tr>
                        <td colspan="3"><b>รวมทั้งหมด</b></td>
                        <td class="book-price">฿<?php echo $total; ?></td>
                        <td></td>
                    </tr>
                </table>
                <br>
                <button type="submit" name="checkout" class="btn-primary" style="background:#27ae60;">💳 ชำระเงิน</button>
            </form>
        <?php } else { ?>
            <p>❌ ไม่มีสินค้าในตะกร้า</p>
        <?php } ?>
    </div>
</body>
</html>
