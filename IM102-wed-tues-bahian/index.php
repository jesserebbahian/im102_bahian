<?php
require_once 'config.php';

// Search & Filter
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';

// Get Categories
$categories = mysqli_query(
    $conn,
    "SELECT * FROM categories ORDER BY category_name"
);

// Products Query
$sql = "
SELECT
    p.id,
    p.name,
    p.description,
    p.price,
    p.stock,
    c.category_name AS category,
    s.supplier_name AS supplier,
    p.created_at
FROM products p
INNER JOIN categories c
    ON p.category_id = c.id
INNER JOIN suppliers s
    ON p.supplier_id = s.id
WHERE 1=1
";

// Search Filter
if ($search != "") {
    $search = mysqli_real_escape_string($conn, $search);
    $sql .= " AND (
        p.name LIKE '%$search%'
        OR p.description LIKE '%$search%'
    )";
}

// Category Filter
if ($category != "") {
    $category = mysqli_real_escape_string($conn, $category);
    $sql .= " AND c.category_name = '$category'";
}

$sql .= " ORDER BY p.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management</title>

    <style>
        body{
            font-family:Arial, sans-serif;
            background:#f4f6f9;
            margin:30px;
        }

        h1{
            text-align:center;
            color:#333;
        }

        .top-bar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin:20px 0;
        }

        .button{
            background:#28a745;
            color:white;
            padding:10px 18px;
            text-decoration:none;
            border-radius:5px;
            font-weight:bold;
        }

        .button:hover{
            background:#218838;
        }

        .search-box{
            background:white;
            padding:15px;
            border-radius:8px;
            margin-bottom:20px;
            box-shadow:0 2px 5px rgba(0,0,0,.1);
        }

        .search-box input,
        .search-box select{
            padding:10px;
            width:220px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        .search-box button{
            padding:10px 18px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        .search-box button:hover{
            background:#0056b3;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 5px rgba(0,0,0,.1);
        }

        table th{
            background:#343a40;
            color:white;
            padding:12px;
        }

        table td{
            padding:10px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }

        table tr:hover{
            background:#f1f1f1;
        }

        .low-stock{
            background:#ffe5e5;
        }

        .edit-btn{
            background:#ffc107;
            color:black;
            padding:7px 12px;
            border-radius:5px;
            text-decoration:none;
            font-weight:bold;
        }

        .edit-btn:hover{
            background:#e0a800;
        }
    </style>

</head>
<body>

<h1>Inventory Management System</h1>

<div class="top-bar">
    <a href="add.php" class="button">+ Add Product</a>
</div>

<div class="search-box">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search Product..."
value="<?php echo htmlspecialchars($search); ?>">

<select name="category">

    <option value="">All Categories</option>

    <?php while($c = mysqli_fetch_assoc($categories)){ ?>

        <option
            value="<?php echo $c['category_name']; ?>"
            <?php if($category == $c['category_name']) echo "selected"; ?>>

            <?php echo $c['category_name']; ?>

        </option>

    <?php } ?>

</select>

<button type="submit">Search</button>

</form>

</div>

<table>

<tr>
    <th>ID</th>
    <th>Product</th>
    <th>Description</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Category</th>
    <th>Supplier</th>
    <th>Date Added</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr class="<?php if($row['stock'] < 20) echo 'low-stock'; ?>">

<td><?php echo $row['id']; ?></td>

<td><?php echo htmlspecialchars($row['name']); ?></td>

<td><?php echo htmlspecialchars($row['description']); ?></td>

<td>₱<?php echo number_format($row['price'],2); ?></td>

<td><?php echo $row['stock']; ?></td>

<td><?php echo htmlspecialchars($row['category']); ?></td>

<td><?php echo htmlspecialchars($row['supplier']); ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>
<a href="edit.php?id=<?php echo $row['id']; ?>" class="edit-btn">
Edit
</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>