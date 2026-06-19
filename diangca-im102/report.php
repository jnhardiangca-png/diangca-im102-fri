<?php
include 'config.php';

$summaryQuery = mysqli_query(
    $conn,
    "SELECT
        COUNT(*) AS total_products,
        COALESCE(SUM(stock),0) AS total_stock,
        COALESCE(SUM(price * stock),0) AS total_value
     FROM products"
);

$summary = mysqli_fetch_assoc($summaryQuery);

$categoryReport = mysqli_query(
    $conn,
    "SELECT
        c.name,
        COUNT(p.id) AS products,
        COALESCE(SUM(p.stock),0) AS total_stock,
        COALESCE(SUM(p.price * p.stock),0) AS total_value,
        COALESCE(AVG(p.price),0) AS avg_price
     FROM categories c
     LEFT JOIN products p
     ON c.id = p.category_id
     GROUP BY c.id, c.name
     ORDER BY total_value DESC"
);

$supplierReport = mysqli_query(
    $conn,
    "SELECT
        s.name,
        COUNT(p.id) AS products,
        COALESCE(SUM(p.stock),0) AS total_stock
     FROM suppliers s
     LEFT JOIN products p
     ON s.id = p.supplier_id
     GROUP BY s.id, s.name
     ORDER BY products DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inventory Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Inventory Reports</h1>

    <a href="index.php" class="add-btn">
        Back to Product List
    </a>

    <br><br>

    <div class="cards">

        <div class="card">
            <h3>Total Products</h3>
            <p><?php echo $summary['total_products']; ?></p>
        </div>

        <div class="card">
            <h3>Total Stock</h3>
            <p><?php echo $summary['total_stock']; ?></p>
        </div>

        <div class="card">
            <h3>Total Inventory Value</h3>
            <p>₱<?php echo number_format($summary['total_value'], 2); ?></p>
        </div>

    </div>

    <br>

    <h2>Category Report</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>Category</th>
            <th>Products</th>
            <th>Total Stock</th>
            <th>Total Value</th>
            <th>Average Price</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($categoryReport)) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo $row['products']; ?></td>
            <td><?php echo $row['total_stock']; ?></td>
            <td>₱<?php echo number_format($row['total_value'], 2); ?></td>
            <td>₱<?php echo number_format($row['avg_price'], 2); ?></td>
        </tr>

        <?php } ?>

    </table>

    <br><br>

    <h2>Supplier Report</h2>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>Supplier</th>
            <th>Products</th>
            <th>Total Stock</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($supplierReport)) { ?>

        <tr>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo $row['products']; ?></td>
            <td><?php echo $row['total_stock']; ?></td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>