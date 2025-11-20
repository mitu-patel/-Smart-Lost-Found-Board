<?php
session_start();
include('config.php');

// Check if user is logged in, if not, redirect to login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Handle deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $del_stmt = $conn->prepare("DELETE FROM items WHERE id = ? AND user_id = ?");
    $del_stmt->bind_param("ii", $delete_id, $user_id);
    $del_stmt->execute();
    $del_stmt->close();
}

// Fetch the user's reported items
$sql = "SELECT * FROM items WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard - Back2U</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>
    .delete-btn {
        display: inline-block;
        margin-top: 10px;
        background-color: #ff4d4d;
        color: white;
        border: none;
        padding: 5px 12px;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }
    .delete-btn:hover {
        background-color: #ff1a1a;
    }
</style>
</head>
<body>

<nav>
  <div class="nav-content">
    <div class="logo" onclick="window.location.href='index.php'">Back2U</div>
    <div class="nav-buttons">
      <button class="nav-btn" onclick="window.location.href='index.php'">Home</button>
      <button class="nav-btn nav-btn-secondary" onclick="window.location.href='lost-item.php'">Report Lost</button>
      <button class="nav-btn" onclick="window.location.href='found-item.php'">Report Found</button>
    
    </div>
  </div>
</nav>

<section class="form-section" style="padding-top:120px; min-height:100vh;">
    <div class="form-container" style="max-width:1400px; padding:50px 80px;">
        <h2>Welcome, <?php echo htmlspecialchars($user_name); ?></h2>
        <p style="text-align:center; opacity:0.7; margin-bottom:40px;">Your Reported Lost & Found Items</p>

        <?php if ($result->num_rows > 0): ?>
            <div class="cards-grid" style="grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));">
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="card">
                        <div class="card-header">
                            <span class="category-badge"><?php echo htmlspecialchars($row["category"]); ?></span>
                            <span class="status-badge status-<?php echo htmlspecialchars($row["status"]); ?>"><?php echo strtoupper($row["status"]); ?></span>
                        </div>
                        <h3 class="card-title"><?php echo htmlspecialchars($row["title"]); ?></h3>
                        <p class="card-description"><?php echo htmlspecialchars($row["description"]); ?></p>
                        <div class="contact-info">📧 Your Contact: <?php echo htmlspecialchars($row["contact"]); ?></div>
                        <div class="card-meta">
                            <span>📍 <?php echo htmlspecialchars($row["location"]); ?></span>
                            <span>🕐 Date: <?php echo htmlspecialchars($row["date"]); ?></span>
                        </div>
                        <!-- Delete button moved below all details -->
                        <a class="delete-btn" href="?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p style="text-align:center; font-size:1.2em; padding:50px;">You have not reported any lost or found items yet.</p>
        <?php endif; ?>
    </div>
</section>

</body>
</html>
