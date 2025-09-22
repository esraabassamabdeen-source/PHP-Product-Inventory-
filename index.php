<?php
session_start();

// Initialize products in session if not set
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        [
            "id" => 1,
            "name" => "Laptop",
            "description" => "Dell Core i5",
            "price" => 750,
            "category" => "Electronics"
        ],
        [
            "id" => 2,
            "name" => "Phone",
            "description" => "Samsung A54",
            "price" => 300,
            "category" => "Electronics"
        ]
    ];
}

$products = &$_SESSION['products']; // reference to session products
$errors = [];
$submittedData = [];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedData = [
        "name" => trim($_POST["name"] ?? ""),
        "description" => trim($_POST["description"] ?? ""),
        "price" => trim($_POST["price"] ?? ""),
        "category" => trim($_POST["category"] ?? "")
    ];

    // Validation
    if ($submittedData["name"] === "") {
        $errors["name"] = "Product name is required.";
    }
    if ($submittedData["description"] === "") {
        $errors["description"] = "Description is required.";
    }
    if ($submittedData["price"] === "" || !is_numeric($submittedData["price"])) {
        $errors["price"] = "Price must be a numeric value.";
    }
    if ($submittedData["category"] === "") {
        $errors["category"] = "Please select a category.";
    }

    // If valid -> save product
    if (empty($errors)) {
        $newId = count($products) + 1;
        $products[] = [
            "id" => $newId,
            "name" => htmlspecialchars($submittedData["name"]),
            "description" => htmlspecialchars($submittedData["description"]),
            "price" => (float)$submittedData["price"],
            "category" => htmlspecialchars($submittedData["category"])
        ];

        $_SESSION["success"] = "Product added successfully.";
        $submittedData = [];

        header("Location: " . $_SERVER["PHP_SELF"]);
        exit();
    } else {
        $_SESSION["error"] = "Please fix the errors below.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">

    <h2 class="mb-3">Product List</h2>

    <!-- Alerts -->
    <?php if (!empty($_SESSION["success"])): ?>
        <div class="alert alert-success"><?php echo $_SESSION["success"]; unset($_SESSION["success"]); ?></div>
    <?php endif; ?>

    <?php if (!empty($_SESSION["error"])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION["error"]; unset($_SESSION["error"]); ?></div>
    <?php endif; ?>

    <!-- Products Table -->
    <table class="table table-striped">
        <thead>
        <tr>
            <th>#</th><th>Name</th><th>Description</th><th>Price</th><th>Category</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?php echo $p["id"]; ?></td>
                <td><?php echo $p["name"]; ?></td>
                <td><?php echo $p["description"]; ?></td>
                <td><?php echo number_format($p["price"], 2); ?> $</td>
                <td><?php echo $p["category"]; ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Add Product Form -->
    <h3 class="mt-4">Add New Product</h3>
    <form method="post" class="mt-3">
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name"
                   class="form-control <?php echo isset($errors["name"]) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($submittedData["name"] ?? ""); ?>">
            <div class="invalid-feedback"><?php echo $errors["name"] ?? ""; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control <?php echo isset($errors["description"]) ? "is-invalid" : ""; ?>"><?php echo htmlspecialchars($submittedData["description"] ?? ""); ?></textarea>
            <div class="invalid-feedback"><?php echo $errors["description"] ?? ""; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="text" name="price"
                   class="form-control <?php echo isset($errors["price"]) ? "is-invalid" : ""; ?>"
                   value="<?php echo htmlspecialchars($submittedData["price"] ?? ""); ?>">
            <div class="invalid-feedback"><?php echo $errors["price"] ?? ""; ?></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category"
                    class="form-control <?php echo isset($errors["category"]) ? "is-invalid" : ""; ?>">
                <option value="">-- Select --</option>
                <?php
                $categories = ["Electronics", "Clothes", "Books"];
                foreach ($categories as $c) {
                    $selected = ($submittedData["category"] ?? "") === $c ? "selected" : "";
                    echo "<option value='$c' $selected>$c</option>";
                }
                ?>
            </select>
            <div class="invalid-feedback"><?php echo $errors["category"] ?? ""; ?></div>
        </div>

        <button type="submit" class="btn btn-primary">Add</button>
    </form>
</div>

<!-- Footer -->
<footer class="bg-light text-center py-3 mt-4 border-top">
    <p class="mb-0">تم حل الاسايمنت بحمد الله — -الطالب عاصم الناجي 120211555-Assignment - 2 ( PHP Arrays and Forms )</p>
</footer>

</body>
</html>
