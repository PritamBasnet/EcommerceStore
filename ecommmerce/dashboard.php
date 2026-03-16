<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location:login.php");
    exit;
}
include "db.php";
$result = mysqli_query($conn,"SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Inventory Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        /* Navbar Styling */
        .main-nav {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 1rem 0;
            margin-bottom: 2rem;
        }
        /* Card Styling */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        /* Table Styling */
        .table thead th {
            background-color: #f1f5f9;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            font-weight: 700;
            border: none;
            padding: 15px;
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
            font-size: 0.9rem;
        }
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        /* Button Styling */
        .btn-add {
            background-color: #6366f1;
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-add:hover {
            background-color: #4f46e5;
            color: white;
            transform: translateY(-1px);
        }
        .action-btn {
            border-radius: 8px;
            padding: 6px 12px;
            font-weight: 500;
            font-size: 0.85rem;
        }
        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body>

<nav class="main-nav">
    <div class="container d-flex justify-content-between align-items-center">
        <h4 class="fw-bold m-0" style="color: #6366f1;">Admin<span class="text-dark">Panel</span></h4>
        <div class="dropdown">
            <span class="me-3 text-muted">Welcome, <strong><?php echo $_SESSION['username']; ?></strong></span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill">Logout</a>
        </div>
    </div>
</nav>

<div class="container">

    <?php if(isset($_GET['msg'])): ?>
        <div class="alert <?php echo ($_GET['msg']=='deleted' ? 'alert-danger' : 'alert-success'); ?> alert-dismissible fade show shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <svg class="me-2" width="20" height="20" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <strong>
                    <?php 
                        if($_GET['msg']=="created") echo "Product added successfully!";
                        elseif($_GET['msg']=="updated") echo "Product updated successfully!";
                        elseif($_GET['msg']=="deleted") echo "Product removed from inventory.";
                    ?>
                </strong>
            </div>
        </div>
    <?php endif; ?>

    <div class="card p-0 overflow-hidden">
        <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold m-0">Inventory Overview</h5>
                <small class="text-muted">Manage your product list and pricing</small>
            </div>
            <a href="create.php" class="btn btn-add shadow-sm">+ Add New Product</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Product Details</th>
                        <th>Price</th>
                        <th>Preview</th>
                        <th class="text-end pe-4">Manage</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                        <td class="ps-4 text-muted">#<?php echo $row['id']; ?></td>
                        <td>
                            <span class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></span>
                        </td>
                        <td>
                            <span class="badge bg-light text-success fs-6 fw-semibold">
                                $<?php echo number_format($row['price'], 2); ?>
                            </span>
                        </td>
                        <td>
                            <?php if($row['image']): ?>
                                <img src="upload/<?php echo $row['image']; ?>" class="product-img shadow-sm" alt="Product">
                            <?php else: ?>
                                <div class="product-img bg-light d-flex align-items-center justify-content-center text-muted small">No Image</div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-light action-btn border me-1">Edit</a>
                            <a href="delete.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-outline-danger action-btn" 
                               onclick="return confirm('Delete this product permanently?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="text-center py-5">
                <p class="text-muted">No products found. Start by adding one!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
    // Modern fade-out effect for alerts
    setTimeout(function(){
        let alertBox = document.querySelector('.alert');
        if(alertBox) {
            alertBox.style.transition = "opacity 0.5s ease";
            alertBox.style.opacity = "0";
            setTimeout(() => alertBox.remove(), 500);
        }
    }, 4000);
</script>

</body>
</html>