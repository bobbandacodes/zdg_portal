<?php
// ============================================================
// COMPANIES LIST CONFIGURATION
// logo — path to the company logo image (relative to this file)
// ============================================================
$companies = [
    [
        'id'      => 'zdg',
        'logo'    => 'assets/images/ZDG.png',
        'name'    => 'Zambezi Diamond Group',
        'tagline' => 'Powering Zambia\'s Future Together',
        'desc'    => 'Zambezi Diamond Group (ZDG) is the parent conglomerate uniting a portfolio of dynamic companies across real estate, construction, and financial services — driving growth and opportunity across Zambia.',
        'website' => 'https://zambezidiamond.co.zm',
        'email'   => 'info@zambezidiamond.co.zm',
        'color'   => '#0030A0',
    ],
    [
        'id'      => 'zd-limited',
        'logo'    => 'assets/images/ZDL.png',
        'name'    => 'ZD Limited',
        'tagline' => 'Your Property, Our Priority',
        'desc'    => 'ZD Limited is a real estate company specialising in the sale of commercial and residential plots across Zambia. With seven branches nationwide, ZD Limited brings property ownership within reach for every Zambian.',
        'website' => 'https://zdlimited.co.zm',
        'email'   => 'info@zdlimited.co.zm',
        'color'   => '#F80010',
    ],
    [
        'id'      => 'zdc-limited',
        'logo'    => 'assets/images/ZDC.png',
        'name'    => 'ZDC Limited',
        'tagline' => 'Building Zambia, One Project at a Time',
        'desc'    => 'ZDC Limited is a full-service construction company headquartered in Ndola. We undertake residential, commercial, and industrial construction projects of all scales — from new builds and infrastructure to renovations and fit-outs.',
        'website' => 'https://zdclimited.co.zm',
        'email'   => 'info@zdclimited.co.zm',
        'color'   => '#2563EB',
    ],
    [
        'id'      => 'ibs-limited',
        'logo'    => 'assets/images/ibs.png',
        'name'    => 'IBS Limited',
        'tagline' => 'Financial Services for Every Zambian',
        'desc'    => 'IBS Limited is a financial services company offering mobile money, remittances, and agency banking solutions. Through its flagship product Xanaco Express, IBS brings fast, reliable, and accessible financial services to communities across Zambia.',
        'website' => 'https://ibslimited.co.zm',
        'email'   => 'info@ibslimited.co.zm',
        'color'   => '#7C3AED',
    ],
    [
        'id'      => 'blu-reef',
        'logo'    => 'assets/images/BR LOGO.png',
        'name'    => 'Blu Reef Limited',
        'tagline' => 'Prime Land, Endless Possibilities',
        'desc'    => 'Blu Reef Limited is a real estate company headquartered in Ndola, specialising in the sale of residential and commercial plots. We help individuals, families, and businesses secure quality land in prime locations across Zambia.',
        'website' => 'https://blureefzm.com',
        'email'   => 'info@blureef.co.zm',
        'color'   => '#0891B2',
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Companies | ZDG Portal</title>
    <meta name="description" content="The Zambezi Diamond Group of Companies — ZD Limited, ZDC Limited, IBS Limited, and Blu Reef Limited.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- ========== NAVBAR ========== -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="navbar-brand">
                <img src="assets/images/ZDG.png" alt="Zambezi Diamond Group" class="navbar-logo-img">
                <span>Zambezi Diamond</span>
            </a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="companies.php" class="active">Companies</a></li>
                <li><a href="index.php#contact">Contact</a></li>
            </ul>
            <button class="nav-toggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- ========== PAGE HEADER ========== -->
    <header class="page-header">
        <div class="container">
            <div class="page-header-inner">
                <a href="index.php" class="back-link">&larr; Back to Portal</a>
                <h1>Our <span>Companies</span></h1>
                <p>The Zambezi Diamond Group brings together industry leaders across construction, technology, sustainable investment, and business services.</p>
            </div>
        </div>
    </header>

    <!-- ========== COMPANIES LIST ========== -->
    <section class="companies-list-section">
        <div class="container">
            <?php foreach ($companies as $index => $company): ?>
            <div class="company-row fade-up" id="<?= htmlspecialchars($company['id']) ?>" style="transition-delay: <?= $index * 0.08 ?>s">
                <div class="company-logo-box" style="border-color: <?= htmlspecialchars($company['color']) ?>20">
                    <img src="<?= htmlspecialchars($company['logo']) ?>"
                         alt="<?= htmlspecialchars($company['name']) ?> logo"
                         class="company-logo-img">
                </div>
                <div class="company-row-body">
                    <div class="company-row-header">
                        <div>
                            <h2><?= htmlspecialchars($company['name']) ?></h2>
                            <p class="company-tagline"><?= htmlspecialchars($company['tagline']) ?></p>
                        </div>
                        <?php if (!empty($company['website'])): ?>
                        <a href="<?= htmlspecialchars($company['website']) ?>" target="_blank" rel="noopener" class="btn btn-outline btn-sm">
                            Visit Website &rarr;
                        </a>
                        <?php endif; ?>
                    </div>
                    <p class="company-desc"><?= htmlspecialchars($company['desc']) ?></p>
                    <?php if (!empty($company['email'])): ?>
                    <div class="company-contact-row">
                        <a href="mailto:<?= htmlspecialchars($company['email']) ?>" class="company-contact-item">
                            <span class="contact-icon">&#9993;</span>
                            <?= htmlspecialchars($company['email']) ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ========== FOOTER ========== -->
    <footer class="site-footer">
        <p>&copy; <?php echo date('Y'); ?> Zambezi Diamond Group. All rights reserved.</p>
    </footer>

    <script src="assets/js/app.js"></script>
</body>
</html>
