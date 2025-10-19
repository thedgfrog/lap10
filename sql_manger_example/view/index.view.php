<?php
session_start();
require_once("../controller/modify_product.controller.php");
$controller=new Controller();
$product=$controller->search($_GET['name'] ?? '', $_GET['cat'] ?? '', $_GET['min'] ?? 0, $_GET['max'] ?? 9999999);

// foreach ($product as $p){
//     echo "<p>" . $p->getProductName() . " - $" . $p->getPrice() . "</p>";
// }
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm sản phẩm</title>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/css/bootstrap.min.css">
</head>
<body class="p-4">

<div class="container">
    <h2 class="mb-4 text-primary">Tìm kiếm sản phẩm</h2>

    <!-- FORM TÌM KIẾM -->
    <form method="get" class="row g-2 mb-4">
        <div class="col-md-3">
            <input type="text" name="name" class="form-control" placeholder="Tên sản phẩm" 
                   value="<?= htmlspecialchars($_GET['name'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <input type="text" name="cat" class="form-control" placeholder="Tên danh mục" 
                   value="<?= htmlspecialchars($_GET['cat'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <input type="number" name="min" class="form-control" placeholder="Giá thấp nhất" 
                   value="<?= htmlspecialchars($_GET['min'] ?? 0) ?>">
        </div>
        <div class="col-md-2">
            <input type="number" name="max" class="form-control" placeholder="Giá cao nhất" 
                   value="<?= htmlspecialchars($_GET['max'] ?? 9999999) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Tìm</button>
        </div>
    </form>

    <!-- HIỂN THỊ KẾT QUẢ -->
    <div class="row">
        <?php if (!empty($product)): ?>
            <?php foreach ($product as $p): ?>
                <div class="col-md-4 mb-3">
                    <div class="card p-3 shadow-sm">
                        <h5><?= htmlspecialchars($p->getProduct_name()) ?></h5>
                        <p class="text-muted">Giá: $<?= htmlspecialchars($p->getPrice()) ?></p>
                        <p class="text-secondary">Danh mục: <?= htmlspecialchars($p->getCategory_name()) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-danger">Không tìm thấy sản phẩm phù hợp!</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>