<?php
// Card accent colours (cycled by id so each card gets a distinct colour)
$palette = ['#1D3461','#FF0000','#2563EB','#7C3AED','#0891B2','#059669','#D97706','#DC2626'];
$colorOf = fn(int $id): string => $palette[$id % count($palette)];

// Load cards from database; fall back to an empty array if DB is unavailable
$cards = [];
try {
    require_once __DIR__ . '/config/database.php';
    $pdo   = getDBConnection();
    $rows  = $pdo->query(
        "SELECT id, icon, name, url FROM portal_links WHERE is_active = 1 ORDER BY sort_order ASC, id ASC"
    )->fetchAll();
    foreach ($rows as $row) {
        $cards[] = [
            'icon'  => $row['icon'],
            'title' => $row['name'],
            'url'   => $row['url'],
            'color' => $colorOf((int) $row['id']),
        ];
    }
} catch (Throwable $e) {
    error_log('Portal links DB error: ' . $e->getMessage());
    // Cards stay empty — page still renders cleanly
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZDG Portal | Zambezi Diamond Group</title>
    <meta name="description" content="Internal portal for the Zambezi Diamond Group of Companies.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- ========== LOADER ========== -->
    <div id="zdg-loader" aria-hidden="true">
        <div class="loader-inner">
            <div class="loader-logo-card">
                <img src="assets/images/ZDG.png" alt="Zambezi Diamond Group">
            </div>
            <p class="loader-name">Zambezi Diamond Group</p>
            <div class="loader-bar">
                <div class="loader-fill"></div>
            </div>
        </div>
    </div>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <img src="assets/images/ZDG.png" alt="Zambezi Diamond Group" class="navbar-logo-img">
                <span>Zambezi Diamond</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="companies.php">Companies</a></li>
            </ul>
            <button class="nav-toggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- ========== PORTAL HEADER ========== -->
    <header class="portal-header">
        <div class="container">
            <div class="portal-header-inner">
                <div class="portal-header-logo">
                    <img src="assets/images/ZDG.png" alt="Zambezi Diamond Group">
                </div>
                <div class="portal-domain-badge">portal.zambezidiamond.co.zm</div>
                <h1>Welcome to the <span>ZDG Portal</span></h1>
                <p>Your central hub for Zambezi Diamond Group tools, resources, and information.</p>
            </div>
        </div>
    </header>

    <!-- ========== PORTAL CARDS ========== -->
    <section class="portal-cards-section">
        <div class="container">
            <div class="portal-grid">
                <?php foreach ($cards as $index => $card): ?>
                <a href="<?= htmlspecialchars($card['url']) ?>" target="_blank" rel="noopener noreferrer" class="portal-card fade-up" style="--card-color: <?= htmlspecialchars($card['color']) ?>; transition-delay: <?= $index * 0.07 ?>s">
                    <div class="portal-card-icon" style="background: <?= htmlspecialchars($card['color']) ?>">
                        <?= htmlspecialchars($card['icon']) ?>
                    </div>
                    <div class="portal-card-body">
                        <h3><?= htmlspecialchars($card['title']) ?></h3>
                    </div>
                    <div class="portal-card-footer">
                        <span class="card-open-link">Open <span class="arrow">&rarr;</span></span>
                    </div>
                </a>
                <?php endforeach; ?>
                <?php if (empty($cards)): ?>
                <p style="color:#6B7280;grid-column:1/-1;text-align:center;padding:48px 0;font-size:1rem">
                    No portal links configured yet.&nbsp;
                    <a href="admin/" style="color:#1D3461;font-weight:600">Add some in the admin panel &rarr;</a>
                </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> Zambezi Diamond Group. All rights reserved.</p>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
