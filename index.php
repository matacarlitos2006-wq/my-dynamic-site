<?php
session_start();

$jsonFile = 'data/items.json';
$items = [];

if (file_exists($jsonFile)) {
    $jsonData = file_get_contents($jsonFile);
    $items = json_decode($jsonData, true) ?? [];
}

$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlexiShop & Blog - Prebuilt Template</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">Flexi<span>Site</span></a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#announcements">Announcements</a></li>
                <?php if ($isAdmin): ?>
                    <li><a href="logout.php" class="auth-btn logout-btn">Admin Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="auth-btn">Admin Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <header id="home" class="hero">
        <div class="hero-content">
            <h1>Welcome to Our Modern Platform</h1>
            <p>A beautifully designed layout built with HTML, CSS, JS, and powered dynamically by PHP.</p>
            <a href="#announcements" class="cta-button">View Dynamic Updates</a>
        </div>
    </header>

    <section id="about" class="about-section">
        <div class="section-container">
            <h2>About Our Website</h2>
            <p>This is a complete prebuilt template featuring CSS Grid, modern UI/UX card hover states, and smooth navigation.</p>
        </div>
    </section>

    <section id="announcements" class="dynamic-section">
        <div class="section-container">
            <h2>Latest Announcements</h2>
            <p class="section-subtitle">Managed completely through our local secure JSON storage.</p>

            <?php if ($isAdmin): ?>
                <div class="admin-badge">Logged in as Admin</div>
                <section class="form-section">
                    <form action="save-item.php" method="POST" enctype="multipart/form-data" id="itemForm">
                        <input type="text" name="item_title" placeholder="Item Title..." required autocomplete="off">
                        <textarea name="item_desc" placeholder="Item Description..." rows="3" required></textarea>
                        
                        <div class="file-upload-wrapper">
                            <label for="item_image">Optional Image Upload:</label>
                            <input type="file" name="item_image" id="item_image" accept="image/*">
                        </div>

                        <button type="submit">Post Update</button>
                    </form>
                </section>
            <?php endif; ?>

            <main class="grid-container" id="itemGrid">
                <?php if (empty($items)): ?>
                    <p class="no-items">No announcements posted yet.</p>
                <?php else: ?>
                    <?php foreach (array_reverse($items) as $item): ?>
                        <div class="card">
                            <?php if (!empty($item['image'])): ?>
                                <div class="card-image-wrapper">
                                    <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Item Image" class="card-img">
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                                <p class="description"><?php echo nl2br(htmlspecialchars($item['desc'] ?? '')); ?></p>
                                <span class="date">Posted on: <?php echo htmlspecialchars($item['date']); ?></span>
                                
                                <?php if ($isAdmin): ?>
                                    <form action="delete-item.php" method="POST" class="delete-form">
                                        <input type="hidden" name="item_id" value="<?php echo $item['id'] ?? ''; ?>">
                                        <button type="submit" class="delete-btn" onclick="return confirm('Are you sure you want to delete this item?');">Delete</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </main>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2026 FlexiSite. All rights reserved. Created with PHP & JSON.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>