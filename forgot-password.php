<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require './db.php'; // Your database connection

    $email = trim($_POST['email']);
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $token = bin2hex(random_bytes(16));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));
        $stmt = $conn->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $token, $expires);
        $stmt->execute();

        $resetLink = "http://yourdomain.com/reset-password.php?token=$token";

        // Send email
        $to = $email;
        $subject = "Password Reset Request";
        $message = "Click the link to reset your password: $resetLink";
        $headers = "From: no-reply@yourdomain.com";

        if (mail($to, $subject, $message, $headers)) {
            echo "Password reset link sent to your email.";
        } else {
            echo "Error sending email.";
        }
    } else {
        echo "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Light gray background */
            font-family: Arial, sans-serif;
        }
        .reset-form-container {
            max-width: 400px;
            margin: 50px auto;
            padding: 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .reset-form-container h1 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #495057;
        }
        .reset-form-container .form-label {
            font-weight: bold;
            color: #495057;
        }
        .reset-form-container .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .reset-form-container .btn-primary:hover {
            background-color: #0056b3;
        }
        .reset-form-container .form-control {
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="reset-form-container">
        <h1>Password Reset</h1>
        <form method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">Enter your email:</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="example@domain.com" required>
            </div>
           <a href="/PTM/reset-password.php"><button class="btn btn-primary w-100" type="submit" >Send Reset Link</button></a>
        </form>
        <p style="text-align: center;">Back to <a href="/PTM/login.php">login</a></p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

