<?php
session_start(); // Start session

// Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=login_required");
    exit();
}

$user_id = $_SESSION['user_id']; // logged in user id

// Include database connection
include('config.php'); 

// Set empty message variable
$message = "";

// Handle form submission for adding lost item
if ($_SERVER["REQUEST_METHOD"] == "POST" && !isset($_POST['delete_item_id'])) {
    $item_name   = $conn->real_escape_string($_POST['lost_item_name']);
    $category    = $conn->real_escape_string($_POST['lost_category']);
    $description = $conn->real_escape_string($_POST['lost_description']);
    $location    = $conn->real_escape_string($_POST['lost_location']);
    $date_lost   = $conn->real_escape_string($_POST['lost_date']);
    $email       = $conn->real_escape_string($_POST['lost_contact']);
    $phone       = $conn->real_escape_string($_POST['lost_phone']);
    $status      = 'lost';

    $sql = "INSERT INTO items (title, category, description, location, date, contact, phone, status, user_id, created_at)
            VALUES ('$item_name', '$category', '$description', '$location', '$date_lost', '$email', '$phone', '$status', $user_id, NOW())";

    if ($conn->query($sql) === TRUE) {
        $message = "Lost item report submitted successfully!";
    } else {
        $message = "Error submitting report. Please check the database connection/schema: " . $conn->error;
    }
}

// Handle deletion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_item_id'])) {
    $delete_id = (int)$_POST['delete_item_id'];
    $stmt_del = $conn->prepare("DELETE FROM items WHERE id=? AND user_id=?");
    $stmt_del->bind_param("ii", $delete_id, $user_id);
    $stmt_del->execute();
    $stmt_del->close();
    $message = "Item deleted successfully!";
}

// Fetch user's lost items
$stmt_items = $conn->prepare("SELECT * FROM items WHERE user_id=? AND status='lost' ORDER BY created_at DESC");
$stmt_items->bind_param("i", $user_id);
$stmt_items->execute();
$result_items = $stmt_items->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Report Lost Item - Back2U</title>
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
    <h2>Report Lost Item</h2>

    <?php
    if($message != "") {
        $color = strpos($message, 'Error') !== false ? 'red' : 'green';
        echo "<p style='color:{$color}; text-align:center; margin-bottom:15px;'>$message</p>";
    }
    ?>

    <form method="POST" action="">
      <div class="form-group">
        <label class="form-label" for="lost-item-name">Item Name *</label>
        <input type="text" class="form-input" id="lost-item-name" name="lost_item_name" placeholder="e.g., Black iPhone 13" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="lost-category">Category *</label>
        <select class="form-select" id="lost-category" name="lost_category" required>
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
        <label class="form-label" for="lost-description">Description *</label>
        <textarea class="form-textarea" id="lost-description" name="lost_description" placeholder="Provide detailed description including color, brand, distinctive features..." required></textarea>
      </div>
      <div class="form-group">
        <label class="form-label" for="lost-location">Last Seen Location *</label>
        <input type="text" class="form-input" id="lost-location" name="lost_location" placeholder="e.g., Library Building, Room 201" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="lost-date">Date Lost *</label>
        <input type="date" class="form-input" id="lost-date" name="lost_date" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="lost-contact">Your Contact Email *</label>
        <input type="email" class="form-input" id="lost-contact" name="lost_contact" placeholder="your.email@campus.edu" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="lost-phone">Phone Number (Optional)</label>
        <input type="tel" class="form-input" id="lost-phone" name="lost_phone" placeholder="+91 12345 67890">
      </div>
      <button type="submit" class="form-submit">Submit Lost Report</button>
    </form>

    <!-- User's lost items with delete -->
    <?php if($result_items->num_rows > 0): ?>
        <div class="cards-grid">
            <?php while($row = $result_items->fetch_assoc()): ?>
                <div class="card">
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <span>Category: <?php echo htmlspecialchars($row['category']); ?></span><br>
                    <span>Location: <?php echo htmlspecialchars($row['location']); ?></span><br>
                    <span>Date: <?php echo htmlspecialchars($row['date']); ?></span>

                    <!-- Delete button -->
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                        <input type="hidden" name="delete_item_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="form-submit" style="background:red; color:white; margin-top:10px;">Delete</button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>

  </div>
</section>

</body>
</html>
