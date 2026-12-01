<?php
$file = __DIR__ . "/products.json";

// Đọc dữ liệu từ JSON
$products = [];

if (file_exists($file)) {
    $products = json_decode(file_get_contents($file), true);

    if (!is_array($products)) {
        $products = [];
    }
}

$editProduct = null;

// ================= ADD PRODUCT =================
if (isset($_POST['btnAdd'])) {

    $newProduct = [
        'id' => $_POST['id'],
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'img' => $_POST['image']
    ];

    $products[] = $newProduct;

    file_put_contents(
        $file,
        json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    header("Location: adminproduct.php");
    exit;
}

// ================= EDIT PRODUCT =================
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];

    foreach ($products as $product) {
        if ((string)$product['id'] === (string)$id) {
            $editProduct = $product;
            break;
        }
    }
}

// ================= UPDATE PRODUCT =================
if (isset($_POST['btnUpdate'])) {
    $id = $_POST['id'];

    foreach ($products as &$product) {
        if ((string)$product['id'] === (string)$id) {
            $product['name'] = $_POST['name'];
            $product['price'] = $_POST['price'];
            $product['img'] = $_POST['image'];
            break;
        }
    }

    unset($product);
    file_put_contents(
        $file,
        json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
    header("Location: adminproduct.php");
    exit;
}

// ================= DELETE PRODUCT =================
if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

    foreach ($products as $key => $product) {

        if ((string)$product['id'] === (string)$id) {

            unset($products[$key]);
            break;
        }
    }
    $products = array_values($products);
    file_put_contents(
        $file,
        json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );
    header("Location: adminproduct.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Management</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    color: #252b42;
}

.container {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 240px;
    background: #20243a;
    color: white;
    padding: 30px 20px;
}

.logo {
    font-size: 23px;
    font-weight: bold;
    margin-bottom: 45px;
}

.menu-title {
    color: #9297ad;
    font-size: 12px;
    margin-bottom: 15px;
}

.menu-item {
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 10px;
    color: #c6c9d6;
}

.menu-item.active {
    background: #6258e8;
    color: white;
}

.main {
    flex: 1;
    padding: 35px;
    min-width: 0;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header h1 {
    font-size: 26px;
}

.header p {
    color: #9297a8;
    margin-top: 8px;
}

.admin {
    background: white;
    padding: 12px 20px;
    border-radius: 10px;
    font-weight: bold;
}

.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.03);
}

.stat-card p {
    color: #9297a8;
    margin-bottom: 12px;
}

.stat-card h2 {
    font-size: 28px;
}

.content {
    display: grid;
    grid-template-columns: 340px minmax(0, 1fr);
    gap: 22px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.03);
}

.card h2 {
    font-size: 19px;
    margin-bottom: 22px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 9px;
}

.form-group input {
    width: 100%;
    padding: 12px;
    border: 1px solid #e1e4ec;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
}

.form-group input:focus {
    border-color: #6258e8;
}

.btn-add {
    width: 100%;
    padding: 13px;
    border: none;
    background: #6258e8;
    color: white;
    font-size: 15px;
    font-weight: bold;
    border-radius: 7px;
    cursor: pointer;
}

.btn-add:hover {
    background: #5146d4;
}

.btn-update {
    background: #16a36a;
}

.btn-update:hover {
    background: #128354;
}

.btn-cancel {
    display: block;
    text-align: center;
    text-decoration: none;
    color: #777;
    margin-top: 15px;
    font-size: 14px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 570px;
}

th, td {
    padding: 15px 10px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
    font-size: 14px;
}

th {
    color: #9297a8;
    font-size: 12px;
    text-transform: uppercase;
}

.product-img {
    width: 55px;
    height: 55px;
    object-fit: cover;
    border-radius: 8px;
}

.price {
    color: #6258e8;
    font-weight: bold;
}

.empty {
    text-align: center;
    color: #9297a8;
    padding: 30px;
}

.actions {
    display: flex;
    gap: 8px;
}

.btn-edit,
.btn-delete {
    display: inline-block;
    padding: 8px 12px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
    font-weight: bold;
}

.btn-edit {
    background: #e9e8ff;
    color: #6258e8;
}

.btn-delete {
    background: #ffe8e8;
    color: #e54848;
}

.btn-edit:hover {
    background: #d9d7ff;
}

.btn-delete:hover {
    background: #ffd5d5;
}

@media (max-width: 1100px) {
    .content {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .sidebar {
        display: none;
    }

    .main {
        padding: 20px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .header {
        align-items: flex-start;
        gap: 15px;
    }
}
</style>
</head>

<body>

<div class="container">

    <aside class="sidebar">
        <div class="logo">SHOP ADMIN.</div>

        <p class="menu-title">MENU</p>

        <div class="menu-item">Dashboard</div>
        <div class="menu-item active">Products</div>
        <div class="menu-item">Orders</div>
        <div class="menu-item">Customers</div>
        <div class="menu-item">Settings</div>
    </aside>

    <main class="main">
        <div class="header">
            <div>
                <h1>Product Management</h1>
                <p>Manage your products and inventory</p>
            </div>

            <div class="admin">Admin</div>
        </div>

        <div class="stats">

            <div class="stat-card">
                <p>Total Products</p>
                <h2><?= count($products) ?></h2>
            </div>
            <div class="stat-card">
                <p>Total Value</p>
                <h2>
                    <?= number_format(
                        array_sum(array_map(
                            fn($p) => (float)($p['price'] ?? 0),
                            $products
                        )),
                        0, ',', '.'
                    ) ?>đ
                </h2>
            </div>
            <div class="stat-card">
                <p>Product Status</p>
                <h2 style="color:#16b981;">Active</h2>
            </div>
        </div>

        <div class="content">

            <!-- ADD / EDIT FORM -->
            <section class="card">
                <h2>
                    <?= $editProduct ? 'Edit Product' : '+ Add New Product' ?>
                </h2>
                <form method="POST">
                    <div class="form-group">
                        <label>Product ID</label>
                        <input
                            type="number"
                            name="id"
                            value="<?= htmlspecialchars($editProduct['id'] ?? '') ?>"
                            placeholder="Enter product ID"
                            <?= $editProduct ? 'readonly' : '' ?>
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label>Product Name</label>

                        <input
                            type="text"
                            name="name"
                            value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>"
                            placeholder="Enter product name"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label>Price (VND)</label>

                        <input
                            type="number"
                            name="price"
                            value="<?= htmlspecialchars($editProduct['price'] ?? '') ?>"
                            placeholder="Enter price"
                            min="0"
                            required
                        >
                    </div>
                    <div class="form-group">
                        <label>Image URL</label>
                        <input
                            type="url"
                            name="image"
                            value="<?= htmlspecialchars($editProduct['img'] ?? '') ?>"
                            placeholder="Enter image URL"
                            required
                        >
                    </div>
                    <?php if ($editProduct): ?>
                        <button
                            type="submit"
                            name="btnUpdate"
                            class="btn-add btn-update"
                        >
                            Update Product
                        </button>
                        <a href="adminproduct.php" class="btn-cancel">
                            Cancel Edit
                        </a>
                    <?php else: ?>
                        <button
                            type="submit"
                            name="btnAdd"
                            class="btn-add"
                        >
                            Add Product
                        </button>
                    <?php endif; ?>
                </form>
            </section>

            <!-- PRODUCT LIST -->
            <section class="card">
                <h2>Product List</h2>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img
                                        class="product-img"
                                        src="<?= htmlspecialchars($product['img'] ?? '') ?>"
                                        alt="Product"
                                    >
                                </td>
                                <td>
                                    <?= htmlspecialchars((string)($product['id'] ?? '')) ?>
                                </td>
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($product['name'] ?? '') ?>
                                    </strong>
                                </td>
                                <td class="price">
                                    <?= number_format(
                                        (float)($product['price'] ?? 0),
                                        0, ',', '.'
                                    ) ?>đ
                                </td>
                                <td>
                                    <div class="actions">
                                        <a
                                            href="adminproduct.php?edit=<?= urlencode($product['id']) ?>"
                                            class="btn-edit"
                                        >
                                            Edit
                                        </a>
                                        <a
                                            href="adminproduct.php?delete=<?= urlencode($product['id']) ?>"
                                            class="btn-delete"
                                            onclick="return confirm('Are you sure you want to delete this product?')"
                                        >
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty">
                                    No products available.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
</div>

</body>
</html>
