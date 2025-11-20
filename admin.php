<?php
session_start();
include('config.php');

// Admin login check
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

$admin_name = $_SESSION['user_name'];

// Stats
$total_lost = $conn->query("SELECT COUNT(*) as total FROM items WHERE status='lost'")->fetch_assoc()['total'];
$total_found = $conn->query("SELECT COUNT(*) as total FROM items WHERE status='found'")->fetch_assoc()['total'];
$total_users = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$success_rate = $conn->query("SELECT COUNT(*) as recovered FROM items WHERE status='found'")->fetch_assoc()['recovered'];
$success_percent = $total_lost > 0 ? round(($success_rate / $total_lost) * 100) : 0;

// Recent items
$sql_items = "SELECT items.id, items.title, items.category, items.status, items.date, users.email as reporter 
              FROM items JOIN users ON items.user_id = users.id
              ORDER BY items.created_at DESC LIMIT 5";
$result_items = $conn->query($sql_items);

// Recent users
$sql_users = "SELECT * FROM users ORDER BY created_at DESC LIMIT 5";
$result_users = $conn->query($sql_users);

// Recent claims
$sql_claims = "SELECT claims.id as claim_id, items.title as item_name, users.name as user_name, claims.status, claims.created_at 
               FROM claims
               JOIN items ON claims.item_id = items.id
               JOIN users ON claims.user_id = users.id
               ORDER BY claims.created_at DESC LIMIT 5";
$result_claims = $conn->query($sql_claims);

// Handle actions
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    switch($_GET['action']){
        case 'delete_item':
            $conn->query("DELETE FROM items WHERE id=$id");
            break;
        case 'delete_user':
            $conn->query("DELETE FROM users WHERE id=$id");
            break;
        case 'ban_user':
            $conn->query("UPDATE users SET is_banned=1 WHERE id=$id");
            break;
        case 'approve_claim':
            $conn->query("UPDATE claims SET status='approved' WHERE id=$id");
            break;
        case 'reject_claim':
            $conn->query("UPDATE claims SET status='rejected' WHERE id=$id");
            break;
    }
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Panel - Back2U</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<style>
* {margin:0; padding:0; box-sizing:border-box;}
body {font-family:'Space Grotesk', sans-serif; background:#0a0a0a; color:#fff;}
.admin-container {display:flex; min-height:100vh;}
.sidebar {width:250px; background:#111; padding:20px; display:flex; flex-direction:column; gap:30px;}
.sidebar .logo {font-family:'Playfair Display', serif; font-size:1.8em; font-weight:900; text-align:center; margin-bottom:20px; cursor:pointer;}
.sidebar a {color:#fff; text-decoration:none; padding:10px 15px; border-radius:10px; display:block; transition:0.3s; font-weight:500;}
.sidebar a:hover, .sidebar a.active {background:#222; color:#fff;}
.main {flex:1; padding:40px; overflow-y:auto;}
.main h1 {font-family:'Playfair Display', serif; font-size:2.5em; margin-bottom:30px; font-weight:900;}
.cards-grid {display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:30px; margin-bottom:40px;}
.card {background:#111; padding:30px; border-radius:20px; border:1px solid #222; transition:all 0.3s ease;}
.card:hover {border-color:#fff; transform:translateY(-5px);}
.card h3 {font-size:2em; margin-bottom:10px; font-weight:700;}
.card p {opacity:0.7; font-size:0.95em;}
.table-container {overflow-x:auto; margin-bottom:40px;}
table {width:100%; border-collapse:collapse;}
th, td {padding:15px; text-align:left; border-bottom:1px solid #222;}
th {background:#111; font-weight:600;}
tr:hover {background:#1a1a1a;}
.status {padding:5px 12px; border-radius:15px; font-weight:600; font-size:0.85em;}
.status-lost {background:#ff6b6b; color:#fff;}
.status-found {background:#51cf66; color:#fff;}
.status-closed {background:#888; color:#fff;}
.status-pending {background:#f59f00; color:#fff;}
.btn {padding:10px 20px; border:none; border-radius:10px; cursor:pointer; font-weight:600; transition:0.3s; margin-right:10px;}
.btn-edit {background:#51cf66; color:#000;}
.btn-delete {background:#ff6b6b; color:#fff;}
.btn:hover {opacity:0.85;}
@media(max-width:1024px){.sidebar{width:200px;} }
@media(max-width:768px){.admin-container{flex-direction:column;}.sidebar{width:100%; flex-direction:row; overflow-x:auto;} .sidebar a{flex:1; text-align:center;} }
</style>
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <div class="logo">Back2U Admin</div>
        <a href="#" class="active">Dashboard</a>
        <a href="#">Lost Items</a>
        <a href="#">Found Items</a>
        <a href="#">Users</a>
        <a href="#">Claims</a>
        <a href="#">Settings</a>
    </div>
    <div class="main">
        <h1>Dashboard</h1>

        <!-- Stats Cards -->
        <div class="cards-grid">
            <div class="card"><h3><?php echo $total_lost; ?></h3><p>Lost Items Reported</p></div>
            <div class="card"><h3><?php echo $total_found; ?></h3><p>Found Items Reported</p></div>
            <div class="card"><h3><?php echo $total_users; ?></h3><p>Registered Users</p></div>
            <div class="card"><h3><?php echo $success_percent; ?>%</h3><p>Success Rate</p></div>
        </div>

        <!-- Recent Items Table -->
        <h2>Recent Items</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Reported By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $result_items->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td>
                            <?php $cls = $row['status']=='lost'?'status-lost':'status-found';
                                  echo "<span class='status $cls'>".strtoupper($row['status'])."</span>"; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['reporter']); ?></td>
                        <td><?php echo htmlspecialchars($row['date']); ?></td>
                        <td>
                            <a href="?action=delete_item&id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Recent Users Table -->
        <h2>Recent Users</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Registered On</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $result_users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td><?php echo $row['is_banned']?'Banned':'Active'; ?></td>
                        <td>
                            <a href="?action=ban_user&id=<?php echo $row['id']; ?>" class="btn btn-delete">Ban</a>
                            <a href="?action=delete_user&id=<?php echo $row['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete this user?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Claims Table -->
        <h2>Recent Claims</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>User</th>
                        <th>Status</th>
                        <th>Claimed On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($row = $result_claims->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['item_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                        <td>
                            <?php
                                $cls = 'status-pending';
                                if($row['status']=='approved') $cls='status-found';
                                elseif($row['status']=='rejected') $cls='status-closed';
                                echo "<span class='status $cls'>".strtoupper($row['status'])."</span>";
                            ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                        <td>
                            <?php if($row['status']=='pending'): ?>
                                <a href="?action=approve_claim&id=<?php echo $row['claim_id']; ?>" class="btn btn-edit">Approve</a>
                                <a href="?action=reject_claim&id=<?php echo $row['claim_id']; ?>" class="btn btn-delete">Reject</a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
</body>
</html>
