<?php
session_start(); // Start session

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=login_required");
    exit();
}

$user_id = $_SESSION['user_id'];

// Include database connection
include('config.php');

// Handle form submission for reporting found item
$success_msg = "";
$error_msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = $conn->real_escape_string($_POST['found_item_name']);
    $category    = $conn->real_escape_string($_POST['found_category']);
    $description = $conn->real_escape_string($_POST['found_description']);
    $location    = $conn->real_escape_string($_POST['found_location']);
    $date_found  = $conn->real_escape_string($_POST['found_date']);
    $contact     = $conn->real_escape_string($_POST['found_contact']);
    $phone       = $conn->real_escape_string($_POST['found_phone']);

    $sql = "INSERT INTO items (title, category, description, location, date, contact, phone, status, user_id, created_at)
            VALUES ('$title', '$category', '$description', '$location', '$date_found', '$contact', '$phone', 'found', $user_id, NOW())";

    if ($conn->query($sql) === TRUE) {
        $success_msg = "Found item report submitted successfully!";
    } else {
        $error_msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Report Found Item - Back2U</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
  <div class="nav-content">
    <div class="logo" onclick="window.location.href='index.php'">Back2U</div>
    <div class="nav-buttons">

      <button class="nav-btn" onclick="window.location.href='index.php'">Home</button>      
      <button class="nav-btn nav-btn-secondary" onclick="window.location.href='lost-item.php'">Report Lost</button>
      <button class="nav-btn" onclick="window.location.href='found-item.php'">Report Found</button>
      <button class="nav-btn" onclick="window.location.href='dashboard.php'">Dashboard</button>
      <button class="nav-btn" onclick="window.location.href='logout.php'">Logout</button>
    </div>
  </div>
</nav>

<section class="form-section" style="padding-top:120px;">
  <div class="form-container">
    <h2>Report Found Item</h2>

    <?php if($success_msg) echo '<p style="color:green; text-align:center;">'.$success_msg.'</p>'; ?>
    <?php if($error_msg) echo '<p style="color:red; text-align:center;">'.$error_msg.'</p>'; ?>

    <form id="foundForm" method="POST">
      <div class="form-group">
        <label class="form-label" for="found-item-name">Item Name *</label>
        <input type="text" class="form-input" name="found_item_name" id="found-item-name" placeholder="e.g., Student ID Card" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="found-category">Category *</label>
        <select class="form-select" name="found_category" id="found-category" required>
          <option value="">Select Category</option>
          <option value="electronics">Electronics</option>
          <option value="clothing">Clothing</option>
          <option value="documents">Documents</option>
          <option value="accessories">Accessories</option>
          <option value="books">Books</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label" for="found-description">Description *</label>
        <textarea class="form-textarea" name="found_description" id="found-description" placeholder="Provide detailed description." required></textarea>
      </div>
      <div class="form-group">
        <label class="form-label" for="found-location">Where Did You Find It? *</label>
        <input type="text" class="form-input" name="found_location" id="found-location" placeholder="e.g., Main Gate, Near Bench" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="found-date">Date Found *</label>
        <input type="date" class="form-input" name="found_date" id="found-date" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="found-contact">Your Contact Email *</label>
        <input type="email" class="form-input" name="found_contact" id="found-contact" placeholder="your.email@campus.edu" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="found-phone">Phone Number (Optional)</label>
        <input type="tel" class="form-input" name="found_phone" id="found-phone" placeholder="+91 12345 67890">
      </div>
      <button type="submit" class="form-submit">Submit Found Report</button>
    </form>
  </div>
</section>

</body>
</html>
