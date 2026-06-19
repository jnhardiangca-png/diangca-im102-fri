
<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $supplier_id = $_POST['supplier_id'];

    $stmt = $conn->prepare("
        INSERT INTO products
        (name, description, price, stock, category_id, supplier_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssdiii",
        $name,
        $description,
        $price,
        $stock,
        $category_id,
        $supplier_id
    );

    $stmt->execute();

    header("Location: index.php");
    exit;
}

$genres = $conn->query("
    SELECT id, name
    FROM categories
    ORDER BY name
");

$publishers = $conn->query("
    SELECT id, name
    FROM suppliers
    ORDER BY name
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add products</title>
    <link rel="stylesheet" href="add_edit.css">
</head>
<body>

<div class="form-container">

    <h2> Add New Products</h2>

    <form method="POST">

        <div class="form-group">
            <label>products Title</label>
            <input
                type="text"
                name="name"
                placeholder="Enter book title"
                required
            >
        </div>

        <div class="form-group">
            <label>products Description</label>
            <textarea
                name="description"
                placeholder="Enter book description"
                required
            ></textarea>
        </div>

        <div class="form-group">
            <label>products Cost</label>
            <input
                type="number"
                step="0.01"
                name="price"
                placeholder="0.00"
                required
            >
        </div>

        <div class="form-group">
            <label>Available products</label>
            <input
                type="number"
                name="stock"
                placeholder="Enter number of products"
                required
            >
        </div>

        <div class="form-group">
            <label>Genre</label>
            <select name="category_id" required>
                <option value="">-- Select Genre --</option>

                <?php while ($genre = $genres->fetch_assoc()): ?>
                    <option value="<?= $genre['id'] ?>">
                        <?= htmlspecialchars($genre['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Publisher</label>
            <select name="supplier_id" required>
                <option value="">-- Select Publisher --</option>

                <?php while ($publisher = $publishers->fetch_assoc()): ?>
                    <option value="<?= $publisher['id'] ?>">
                        <?= htmlspecialchars($publisher['name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="button-group">

            <button type="submit" class="btn">
                Save  product
            </button>

            <a href="index.php" class="btn btn-secondary">
                Cancel
            </a>

        </div>
    </form>
</div>

</body>
</html>
```
