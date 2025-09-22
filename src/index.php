<?php
session_start();
include 'connect_db.php';

$search = isset($_GET['search']) ? $_GET['search'] : "";
$sql = "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%'";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ร้านหนังสือออนไลน์</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <header>
        <div class="logo">
            <i class="fas fa-book-open"></i>
            <h1>ร้านหนังสือออนไลน์</h1>
        </div>
        <div class="search-section">
            <form method="get" class="search-container">
                <input type="text" name="search" class="search-input" placeholder="ค้นหาหนังสือ..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
            </form>
            <a href="cart.php" class="cart-link">
                <i class="fas fa-shopping-cart"></i> 
                <span>ตะกร้า</span>
                <div class="cart-count"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></div>
            </a>
        </div>
    </header>

    <div class="book-grid">
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "
                <div class='book-card'>
                    <div class='book-image'><img src='".$row['cover_image']."' alt='".$row['title']."'></div>
                    <div class='book-content'>
                        <h3 class='book-title'>".$row['title']."</h3>
                        <p class='book-author'>ผู้เขียน: ".$row['author']."</p>
                        <div class='book-price'>฿".$row['price']."</div>
                        <a href='book.php?id=".$row['id']."' class='btn-primary'>ดูรายละเอียด</a>
                    </div>
                </div>";
            }
        } else {
            echo "<p>ไม่พบหนังสือ</p>";
        }
        ?>
    </div>
</div>

<!-- Floating Add Book Button -->
<a href="add_book.php" class="floating-btn">
    <i class="fas fa-plus"></i>
</a>

</body>
</html>
