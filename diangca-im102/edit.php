<?php
include 'config.php';
$id = (int)$_GET['id'];

$product = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM products WHERE id = $id"
    )
);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];

    mysqli_query(
        $conn,
        "UPDATE products SET
            name='$name',
            description='$description',
            price='$price',
            stock='$stock',
            category_id='$category_id',
            supplier_id='$supplier_id'
        WHERE id='$id'"
    );

    header("Location: index.php");
    exit();
}

$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY name"
);

$suppliers = mysqli_query(
    $conn,
    "SELECT * FROM suppliers ORDER BY name"
);

$message = "";
?>

<!DOCTYPE html>

<html>
<head>
    <title>Edit Products</title>
    <link rel="stylesheet" href="add_edit.css">
</head>
<body>

<div class="form-container">

```
<h2>Edit Products</h2>

<form method="POST">

    <div class="form-group">
        <label>Products Title</label>
        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($product['name']) ?>"
            required
        >
    </div>

    <div class="form-group">
        <label>Products Description</label>
        <textarea
            name="description"
            required
        ><?= htmlspecialchars($product['description']) ?></textarea>
    </div>

    <div class="form-group">
        <label>Products Cost</label>
        <input
            type="number"
            step="0.01"
            name="price"
            value="<?= $product['price'] ?>"
            required
        >
    </div>

    <div class="form-group">
        <label>Available Products</label>
        <input
            type="number"
            name="stock"
            value="<?= $product['stock'] ?>"
            required
        >
    </div>

    <div class="form-group">
        <label>Genre</label>
        <select name="category_id" required>
            <option value="">-- Select Genre --</option>

            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                <option
                    value="<?= $cat['id'] ?>"
                    <?= ($cat['id'] == $product['category_id']) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($cat['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Publisher</label>
        <select name="supplier_id" required>
            <option value="">-- Select Publisher --</option>

            <?php while ($sup = mysqli_fetch_assoc($suppliers)): ?>
                <option
                    value="<?= $sup['id'] ?>"
                    <?= ($sup['id'] == $product['supplier_id']) ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($sup['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="button-group">
        <button type="submit" class="btn">
            Save Products
        </button>

        <a href="index.php" class="btn btn-secondary">
            Cancel
        </a>
    </div>
</form>
```

</div>

</body>
</html>
