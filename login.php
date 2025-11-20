<?php
// Include database connection
include('config.php');

// Initialize message
$message = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate input
    if (!empty($email) && !empty($password)) {
        // Prepare and execute query safely, fetching 'is_admin'
        $stmt = $conn->prepare("SELECT id, name, password, is_admin FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // Check if user exists
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_name'] = $row['name'];
                $_SESSION['is_admin'] = (bool)$row['is_admin']; // Set admin status

                // Redirect based on admin status
                if ($_SESSION['is_admin']) {
                    header("Location: admin.php"); // redirect to admin dashboard
                } else {
                    header("Location: index.php"); // redirect to user dashboard
                }
                exit();
            } else {
                $message = "Invalid password!";
            }
        } else {
            $message = "No account found with that email!";
        }
        $stmt->close();
    } else {
        $message = "Please enter both email and password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Back2U</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-page">
    <div class="login-container">
        <h2>Login to Back2U</h2>

        <?php if (!empty($message)): ?>
            <p style="color: red; text-align:center; margin-bottom:15px;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form class="login-form" method="POST" action="">
            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" class="form-input" id="email" name="email" placeholder="your.email@campus.edu" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password *</label>
                <input type="password" class="form-input" id="password" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="form-submit">Login</button>
            <p class="login-note">Don't have an account? <a href="registration.php">Register here</a></p>
        </form>
    </div>
</div>

</body>
</html>