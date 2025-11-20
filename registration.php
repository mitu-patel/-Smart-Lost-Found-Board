<?php
include('config.php');

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm  = trim($_POST['confirm']);

    if (!empty($name) && !empty($email) && !empty($password) && !empty($confirm)) {
        if ($password === $confirm) {
            // Check if email already exists
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $message = "Email already registered!";
            } else {
                // Hash password for security
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $is_admin = 0; // New users are not admins by default

                // Insert new user
                $insert = $conn->prepare("INSERT INTO users (name, email, password, is_admin) VALUES (?, ?, ?, ?)");
                $insert->bind_param("sssi", $name, $email, $hashed_password, $is_admin);

                if ($insert->execute()) {
                    // Alert aur turant login page redirect
                    echo "<script>
                            alert('Registration successful! You can now login.');
                            window.location.href='login.php';
                          </script>";
                    exit();
                } else {
                    $message = "Something went wrong, please try again. Error: " . $conn->error;
                }
                $insert->close();
            }
            $stmt->close();
        } else {
            $message = "Passwords do not match!";
        }
    } else {
        $message = "All fields are required!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register - Back2U</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-page">
    <div class="login-container">
        <h2>Create an Account</h2>

        <?php if (!empty($message) && strpos($message, 'successful') === false): ?>
            <p style="color:red; text-align:center; margin-bottom:10px;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form class="login-form" method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="name">Full Name *</label>
                <input type="text" class="form-input" id="name" name="name" placeholder="Enter your full name" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" class="form-input" id="email" name="email" placeholder="your.email@campus.edu" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password *</label>
                <input type="password" class="form-input" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="confirm">Confirm Password *</label>
                <input type="password" class="form-input" id="confirm" name="confirm" placeholder="Confirm your password" required>
            </div>
            <button type="submit" class="form-submit">Register</button>
            <p class="login-note">Already have an account? <a href="login.php">Login here</a></p>
        </form>
    </div>
</div>

</body>
</html>
