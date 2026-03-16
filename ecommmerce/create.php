<?php
include "db.php";

if (isset($_POST['submit'])) {
    $name  = htmlspecialchars($_POST['name']);
    $price = $_POST['price'];

    // Image Handling
    $image    = $_FILES['image']['name'];
    $tmp      = $_FILES['image']['tmp_name'];
    $ext      = pathinfo($image, PATHINFO_EXTENSION);
    $newName  = time() . '.' . $ext; // Give it a unique name to avoid overwriting

    if (move_uploaded_file($tmp, "upload/" . $newName)) {
        // Use Prepared Statements for security
        $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $price, $newName);
        $stmt->execute();

        header("Location: dashboard.php?msg=created");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        .btn-primary {
            background-color: #6366f1;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            background-color: #4f46e5;
            transform: translateY(-1px);
        }
        .btn-light {
            background: #fff;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
        }
        #imagePreview {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 12px;
            display: none;
            margin-top: 1rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold">New Product</h2>
                <p class="text-muted">Fill in the details to list a new item.</p>
            </div>

            <div class="card p-4 p-md-5">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Wireless Headphones" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Product Image</label>
                        <input type="file" name="image" id="imageInput" class="form-control" accept="image/*" required>
                        <img id="imagePreview" src="#" alt="Preview">
                    </div>

                    <div class="d-grid gap-2 mt-5">
                        <button class="btn btn-primary" name="submit">Create Product</button>
                        <a href="dashboard.php" class="btn btn-light text-muted">Cancel</a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    // Live Image Preview Logic
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    imageInput.onchange = evt => {
        const [file] = imageInput.files;
        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            imagePreview.style.display = 'block';
        }
    }
</script>

</body>
</html>