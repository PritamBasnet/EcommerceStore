<?php
session_start();
include "db.php";

$error = "";

if (isset($_POST['login'])) {
    // We changed the name attribute in HTML, so we update it here too
    $email = $_POST['u_email_auth']; 
    $password = $_POST['u_pass_auth'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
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
        .login-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            background: #fff;
            padding: 40px;
        }
        .form-label { font-weight: 500; font-size: 0.85rem; color: #64748b; margin-bottom: 8px; }
        .form-control {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background-color: #f1f5f9; /* Slightly darker to distinguish from white bg */
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
            background-color: #fff;
        }
        .btn-primary {
            background-color: #6366f1;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
        }
        .alert-success { background-color: #dcfce7; color: #166534; border: none; border-radius: 12px; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">Welcome Back</h2>
        <p class="text-muted small">Please enter your details to sign in</p>
    </div>

    <?php if(isset($_GET['msg']) && $_GET['msg']=="registered"): ?>
        <div class="alert alert-success text-center py-2 mb-4">Registration successful!</div>
    <?php endif; ?>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger py-2 mb-4"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <input type="text" style="display:none" name="fake_email"/>
        <input type="password" style="display:none" name="fake_password"/>

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="u_email_auth" id="email_<?php echo time(); ?>" class="form-control" placeholder="name@example.com" required autocomplete="one-time-code">
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between">
                <label class="form-label">Password</label>
                <a href="#" class="small text-muted text-decoration-none">Forgot?</a>
            </div>
            <input type="password" name="u_pass_auth" id="pass_<?php echo time(); ?>" class="form-control" placeholder="••••••••" required autocomplete="new-password">
        </div>

        <button class="btn btn-primary w-100" name="login">Sign In</button>
        
        <p class="mt-4 text-center small text-muted">
            New here? <a href="register.php" class="text-decoration-none fw-semibold" style="color: #6366f1;">Create account</a>
        </p>
    </form>
</div>

</body>
</html>