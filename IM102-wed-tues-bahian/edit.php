<?php
require_once 'config.php';

$id = (int) $_GET['id'];

$product = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$product = mysqli_fetch_assoc($product);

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
        $category_id > 0 &&
        $supplier_id > 0
    ) {

        $sql = "
        UPDATE products SET
            name='$name',
            description='$description',
            price=$price,
            stock=$stock,
            category_id=$category_id,
            supplier_id=$supplier_id
        WHERE id=$id
        ";

        mysqli_query($conn, $sql);

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f5f5f5;
            margin:20px;
        }

        .container{
            max-width:700px;
            margin:auto;
            background:white;
            padding:20px;
            border-radius:8px;
            box-shadow:0 2px 8px rgba(0,0,0,.1);
        }

        input, textarea, select{
            width:100%;
            padding:10px;
            margin-bottom:15px;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            padding:10px 20px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#0056b3;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Edit Product</h2>

<form method="POST">

<label>Name</label>
<input
type="text"
name="name"
value="<?php echo htmlspecialchars($product['name']); ?>"
required>

<label>Description</label>
<textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>

<label>Price</label>
<input
type="number"
step="0.01"
name="price"
value="<?php echo $product['price']; ?>"
required>

<label>Stock</label>
<input
type="number"
name="stock"
value="<?php echo $product['stock']; ?>"
required>

<label>Category</label>
<select name="category_id" required>

<option value="">-- Select Category --</option>

<?php while($cat = mysqli_fetch_assoc($categories)){ ?>

<option
value="<?php echo $cat['id']; ?>"
<?php if($cat['id'] == $product['category_id']) echo "selected"; ?>>

<?php echo $cat['category_name']; ?>

</option>

<?php } ?>

</select>

<label>Supplier</label>
<select name="supplier_id" required>

<option value="">-- Select Supplier --</option>

<?php while($sup = mysqli_fetch_assoc($suppliers)){ ?>

<option
value="<?php echo $sup['id']; ?>"
<?php if($sup['id'] == $product['supplier_id']) echo "selected"; ?>>

<?php echo $sup['supplier_name']; ?>

</option>

<?php } ?>

</select>

<button type="submit">Update Product</button>

</form>

<br>
<a href="index.php">← Back to Products</a>

</div>

</body>
</html>