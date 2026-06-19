
<?php
include 'config.php';

$id = (int)$_GET['id'];

mysqli_query($conn, "DELETE FROM products WHERE id = $id");

header("Location: index.php");
exit();
?>
<?php
include 'config.php';

$id = (int)$_GET['id'];

$product = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT p.*, c.name AS category
         FROM products p
         JOIN categories c ON p.category_id = c.id
         WHERE p.id = $id"
    )
);

if(isset($_POST['confirm_delete'])){

    mysqli_query(
        $conn,
        "DELETE FROM products WHERE id = $id"
    );

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Delete Product</h1>

    <h3>Are you sure you want to delete this product?</h3>

    <p><strong>Name:</strong> <?php echo $product['name']; ?></p>

    <p><strong>Category:</strong> <?php echo $product['category']; ?></p>

    <p><strong>Price:</strong>
        ₱<?php echo number_format($product['price'],2); ?>
    </p>

    <p><strong>Stock:</strong>
        <?php echo $product['stock']; ?>
    </p>

    <form method="POST">

        <button type="submit" name="confirm_delete">
            Yes, Delete
        </button>

        <a href="index.php">Cancel</a>

    </form>
</div>

</body>
</html>
