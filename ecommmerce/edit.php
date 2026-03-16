<?php
include "db.php";

// Securely fetch product details using Prepared Statements
$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if (!$row) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | Admin</title>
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
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            color: #64748b;
        }
        .form-control {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        /* Image Preview Styling */
        .image-container {
            display: flex;
            gap: 20px;
            align-items: flex-start;
            margin-bottom: 1rem;
        }
        .img-preview-box {
            text-align: center;
        }
        .img-preview-box img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
        }
        .img-label {
            display: block;
            font-size: 0.75rem;
            margin-top: 5px;
            color: #94a3b8;
        }
        .btn-primary {
            background-color: #6366f1;
            border: none;
            padding: 0.8rem;
            border-radius: 10px;
            font-weight: 600;
        }
        .btn-light {
            background: #fff;
            border: 1px solid #e2e8f0;
            padding: 0.8rem;
            border-radius: 10px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="mb-4">
                <h2 class="fw-bold m-0">Edit Product</h2>
                <p class="text-muted">Updating: <span class="text-dark fw-semibold"><?php echo htmlspecialchars($row['name']); ?></span></p>
            </div>

            <div class="card p-4 p-md-5">
                <form action="update.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                    <div class="mb-4">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($row['name']); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-block">Images</label>
                        <div class="image-container">
                            <div class="img-preview-box">
                                <img src="upload/<?php echo $row['image']; ?>" alt="Current">
                                <span class="img-label">Current</span>
                            </div>
                            
                            <div class="img-preview-box" id="newPreviewContainer" style="display:none;">
                                <img id="imagePreview" src="#" alt="New Preview">
                                <span class="img-label text-primary fw-bold">New</span>
                            </div>
                        </div>
                        
                        <input type="file" name="image" id="imageInput" class="form-control mt-2">
                        <small class="text-muted mt-1 d-block">Leave blank if you don't want to change the image.</small>
                    </div>

                    <div class="row g-2 mt-4">
                        <div class="col-8">
                            <button class="btn btn-primary w-100" name="update">Update Product</button>
                        </div>
                        <div class="col-4">
                            <a href="dashboard.php" class="btn btn-light w-100 text-muted">Back</a>
                        </div>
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
    const previewContainer = document.getElementById('newPreviewContainer');

    imageInput.onchange = evt => {
        const [file] = imageInput.files;
        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            previewContainer.style.display = 'block';
        }
    }
</script>

</body>
</html>