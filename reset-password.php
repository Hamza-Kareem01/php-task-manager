<?php
require './db.php'; // Database connection

if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $stmt = $conn->prepare("SELECT email, expires_at FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (strtotime($row['expires_at']) > time()) {
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $newPassword = password_hash($_POST['password'], PASSWORD_BCRYPT);
                $email = $row['email'];

                $stmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
                $stmt->bind_param("ss", $newPassword, $email);
                $stmt->execute();

                $stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                $stmt->bind_param("s", $token);
                $stmt->execute();

                echo "Password reset successfully!";
            }
        } else {
            echo "Token has expired.";
        }
    } else {
        echo "Invalid token.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .reset-password-container {
            max-width: 400px;
            width: 100%;
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .reset-password-container h1 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #495057;
        }
        .btn-custom {
            background-color: #007bff;
            color: #fff;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="reset-password-container">
        <h1 class="text-center">Reset Your Password</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter new password" required>
            </div>
            <a href="/PTM/login.php"><button type="submit" class="btn btn-custom btn-block w-100">Reset Password</button></a>
        </form>
        <p style="text-align: center;">Back to <a href="/PTM/login.php">login</a></p>
    </div>
</body>
</html>
