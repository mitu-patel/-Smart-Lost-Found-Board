<?php
// Include database connection
include('config.php');
session_start(); // Start session to check login status

// Determine which button to show
$login_button = '<button class="nav-btn" onclick="window.location.href=\'login.php\'">Login</button>';
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) {
        // Admin user - show Admin Dashboard button
        $login_button = '<button class="nav-btn" onclick="window.location.href=\'admin.php\'">Admin Dashboard</button>';
    } else {
        // Regular user - show User Dashboard button
        $login_button = '<button class="nav-btn" onclick="window.location.href=\'dashboard.php\'">My Dashboard</button>';
    }
    // Also add Logout button if logged in
    $login_button .= '<button class="nav-btn nav-btn-secondary" onclick="window.location.href=\'logout.php\'">Logout</button>';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Back2U - Never Lose Again</title>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="nav-content" style="display:flex; justify-content:space-between; align-items:center; padding:1rem 2rem;">
        <div class="logo" onclick="showLanding()" style="font-size:1.8rem; font-weight:bold; cursor:pointer;">Back2U</div>

        <div class="nav-buttons" style="display:flex; gap:1rem;">
            <button class="nav-btn" onclick="showLanding()">Home</button>
            <button class="nav-btn nav-btn-secondary" onclick="window.location.href='lost-item.php'">Report Lost</button>
            <button class="nav-btn" onclick="window.location.href='found-item.php'">Report Found</button>
            <?php echo $login_button; ?>
        </div>
    </div>
</nav>

<div id="landing-page" class="page active">
    <section class="hero">
        <div class="hero-content">
            <h1>Lost & Found,<br>Reimagined</h1>
            <p class="hero-subtitle">Connect with your campus community.<br>Never lose what matters again.</p>
            <div class="cta-buttons">
                <button class="btn btn-primary" onclick="showApp('browse')">Browse Item</button>
                <button class="btn btn-secondary" onclick="document.getElementById('how-it-works').scrollIntoView({behavior:'smooth'})">How It Works</button>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item"><h3>500+</h3><p>Items Recovered</p></div>
                <div class="stat-item"><h3>1000+</h3><p>Active Users</p></div>
                <div class="stat-item"><h3>95%</h3><p>Success Rate</p></div>
                <div class="stat-item"><h3>24/7</h3><p>Always Active</p></div>
            </div>
        </div>
    </section>

    <section class="how-it-works" id="how-it-works">
        <div class="container">
            <h2 class="section-title">How It Works</h2>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">01</div>
                    <h3>Report</h3>
                    <p>Lost something? Found something? Report it instantly with detailed descriptions and photos.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">02</div>
                    <h3>Connect</h3>
                    <p>Our smart matching system notifies relevant people in your campus community immediately.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">03</div>
                    <h3>Reunite</h3>
                    <p>Connect directly with finders or owners. Get your belongings back where they belong.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Why Back2U?</h2>
            <div class="features-grid">
                <div class="feature-card"><div class="feature-icon">⚡</div><h4>Lightning Fast</h4><p>Report and browse items in seconds. Real-time updates keep everyone informed.</p></div>
                <div class="feature-card"><div class="feature-icon">🔍</div><h4>Smart Search</h4><p>Advanced filters and search help you find exactly what you're looking for.</p></div>
                <div class="feature-card"><div class="feature-icon">🔒</div><h4>Safe & Secure</h4><p>Your contact information is only shared when you choose to connect.</p></div>
                <div class="feature-card"><div class="feature-icon">📱</div><h4>Mobile Friendly</h4><p>Works seamlessly on any device, anywhere, anytime.</p></div>
                <div class="feature-card"><div class="feature-icon">🌐</div><h4>Campus Wide</h4><p>Connect with everyone in your campus community instantly.</p></div>
                <div class="feature-card"><div class="feature-icon">💬</div><h4>Direct Contact</h4><p>Chat directly with finders or owners to arrange returns.</p></div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <h2>Ready to Find<br>What's Lost?</h2>
            <p>Join hundreds of students already using Back2U</p>
            <button class="btn btn-primary" style="font-size:1.2em;" onclick="showApp('browse')">Start Now - It's Free</button>
        </div>
    </section>
</div>

<div id="app-page" class="page">
    <div class="app-section active">
        <div class="tabs-container">
            <div class="tab-buttons">
                <button class="tab-btn active" onclick="switchTab('browse')">Browse Items</button>
            </div>

            <div id="browse-tab" class="tab-content active">
                <div class="search-bar">
                    <input type="text" class="search-input" placeholder="Search items...">
                    <select class="filter-select">
                        <option value="">All Categories</option>
                        <option value="electronics">Electronics</option>
                        <option value="clothing">Clothing</option>
                        <option value="documents">Documents</option>
                        <option value="accessories">Accessories</option>
                    </select>
                    <select class="filter-select">
                        <option value="">All Status</option>
                        <option value="lost">Lost</option>
                        <option value="found">Found</option>
                    </select>
                </div>
                
                <div class="cards-grid">
<?php
$sql = "SELECT * FROM items ORDER BY created_at DESC";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<div class="card">
                <div class="card-header">
                    <span class="category-badge">'.htmlspecialchars($row["category"]).'</span>
                    <span class="status-badge status-'.htmlspecialchars($row["status"]).'">'.strtoupper($row["status"]).'</span>
                </div>
                <h3 class="card-title">'.htmlspecialchars($row["title"]).'</h3>
                <p class="card-description">'.htmlspecialchars($row["description"]).'</p>
                <div class="contact-info">📧 Contact: '.htmlspecialchars($row["contact"]).'</div>
                <div class="card-meta">
                    <span>📍 '.htmlspecialchars($row["location"]).'</span>
                    <span>🕐 Found/Lost Date: '.htmlspecialchars($row["date"]).'</span>
                </div>';

        // Show claim button if user is logged in
        if(isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $item_id = $row['id'];

            // Check if user already claimed
            $claim_check = $conn->prepare("SELECT * FROM claims WHERE item_id=? AND user_id=?");
            $claim_check->bind_param("ii", $item_id, $user_id);
            $claim_check->execute();
            $claim_result = $claim_check->get_result();

            if($claim_result->num_rows > 0) {
                $claim_row = $claim_result->fetch_assoc();
                $status_text = strtoupper($claim_row['status']);
                echo '<div style="margin-top:10px; font-weight:600;">Claim Status: '.$status_text.'</div>';
            } else {
                echo '<a href="claim-item.php?item_id='.$item_id.'" class="btn btn-primary" style="margin-top:10px; display:inline-block;">Claim Item</a>';
            }
            $claim_check->close();
        }

        echo '</div>';
    }
} else {
    echo "<p style='text-align:center;'>No items found.</p>";
}
?>
</div>

            </div>
        </div>
    </div>
</div>

<script>
// Page Navigation
function showLanding() {
    document.getElementById('landing-page').classList.add('active');
    document.getElementById('app-page').classList.remove('active');
    window.scrollTo({top: 0, behavior: 'smooth'});
}

function showApp(tab) {
    document.getElementById('landing-page').classList.remove('active');
    document.getElementById('app-page').classList.add('active');
    window.scrollTo({top: 0, behavior: 'smooth'});
    if(tab) {
        // Simple manual tab switch, without relying on event.target
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
        document.getElementById(tab + '-tab').classList.add('active');
        document.querySelector(`.tab-buttons button[onclick="switchTab('${tab}')"]`).classList.add('active');
    }
}

function switchTab(tabName) {
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
    document.getElementById(tabName + '-tab').classList.add('active');
    // Simple way to get the clicked button in a function called by onclick
    if (event.target) {
        event.target.classList.add('active');
    }
}

// Initial state check
window.onload = function() {
    if (window.location.hash === '#app') {
        showApp('browse');
    }
}
</script>

</body>
</html>