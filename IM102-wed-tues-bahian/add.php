```php
<?php
require_once 'config.php';

$categories = mysqli_query(
    $conn,
    "SELECT id, category_name FROM categories ORDER BY category_name"
);

$suppliers = mysqli_query(
    $conn,
    "SELECT id, supplier_name FROM suppliers ORDER BY supplier_name"
);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock'];

    $category_id = (int) $_POST['category_id'];
    $supplier_id = (int) $_POST['supplier_id'];

    if (
        !empty($name) &&
        !empty($description) &&
        $price >= 0 &&
        $stock >= 0 &&
        $category_id > 0 &&
        $supplier_id > 0
    ) {

        $sql = "INSERT INTO products
                (name, description, price, stock, category_id, supplier_id)
                VALUES
                ('$name','$description',$price,$stock,$category_id,$supplier_id)";

        mysqli_query($conn, $sql);

        header("Location: index.php");
        exit();
    }

    echo "<p style='color:red;'>Please fill in all required fields.</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>

    <style>
        body{
            font-family:'Segoe UI', Arial, sans-serif;
            margin:20px;
            background:#f5f5f5;
        }

        .container{
            max-width:800px;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:8px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        h1{
            color:#333;
        }

        label{
            display:block;
            margin-bottom:5px;
            font-weight:bold;
        }

        input,
        textarea,
        select{
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
            box-sizing:border-box;
        }

        textarea{
            min-height:100px;
            resize:vertical;
        }

        button{
            background:#28a745;
            color:white;
            border:none;
            padding:10px 20px;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#218838;
        }

        a{
            text-decoration:none;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Add Product</h1>

    <form method="POST">

        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <label>Price</label>
        <input type="number" step="0.01" name="price" required>

        <label>Stock</label>
        <input type="number" name="stock" required>

        <label>Category</label>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>

            <?php while($cat = mysqli_fetch_assoc($categories)){ ?>
                <option value="<?php echo $cat['id']; ?>">
                    <?php echo $cat['category_name']; ?>
                </option>
            <?php } ?>
        </select>

        <label>Supplier</label>
        <select name="supplier_id" required>
            <option value="">-- Select Supplier --</option>

            <?php while($sup = mysqli_fetch_assoc($suppliers)){ ?>
                <option value="<?php echo $sup['id']; ?>">
                    <?php echo $sup['supplier_name']; ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">Save Product</button>

    </form>

    <br>

    <a href="index.php">← Back to Products</a>

</div>

</body>
</html>
```
