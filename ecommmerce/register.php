<?php
include "db.php";

$error = "";

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    // Hash password for security
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Securely check if user exists using Prepared Statements
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error = "This email is already registered!";
    } else {
        // Insert new user
        $insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $insert->bind_param("sss", $username, $email, $password);
        
        if ($insert->execute()) {
            header("Location: login.php?msg=registered");
            exit();
        } else {
            $error = "Something went wrong. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account | Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 420px;
            background: #ffffff;
        }
        .card-header-custom {
            padding: 40px 40px 10px 40px;
            text-align: center;
        }
        .card-body-custom {
            padding: 20px 40px 40px 40px;
        }
        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #475569;
        }
        .form-control {
            padding: 0.8rem 1rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background-color: #fcfcfd;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }
        .btn-success {
            background-color: #10b981; /* Modern Emerald Green */
            border: none;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            background-color: #059669;
            transform: translateY(-1px);
        }
        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
            border: none;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="card-header-custom">
        <h3 class="fw-bold text-dark mb-1">Create Account</h3>
        <p class="text-muted small">Join us to start managing your products</p>
    </div>

    <div class="card-body-custom">
        <?php if(!empty($error)): ?>
            <div class="alert alert-danger mb-4">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="new-password" required>
            </div>

            <button class="btn btn-success w-100 mb-3" name="register">Register Now</button>
            
            <p class="text-center small text-muted mb-0">
                Already have an account? <a href="login.php" class="text-decoration-none fw-semibold" style="color: #6366f1;">Login</a>
            </p>
        </form>
    </div>
</div>

</body>
</html>