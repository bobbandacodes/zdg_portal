<?php
require_once __DIR__ . '/auth.php';
requireLogin();

$pdo   = getDBConnection();
$csrf  = generateCsrfToken();
$flash = ['type' => '', 'msg' => ''];

// ── Ensure table exists ──────────────────────────────────────────────────────
$pdo->exec("
    CREATE TABLE IF NOT EXISTS portal_links (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        icon       VARCHAR(20)  NOT NULL DEFAULT '🔗',
        name       VARCHAR(100) NOT NULL,
        url        VARCHAR(500) NOT NULL,
        sort_order INT          DEFAULT 0,
        is_active  TINYINT(1)   DEFAULT 1,
        created_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB
");

// ── Handle POST actions ──────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $flash = ['type' => 'error', 'msg' => 'Invalid request. Please try again.'];
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'add' || $action === 'edit') {
            $icon  = mb_substr(trim($_POST['icon'] ?? '🔗'), 0, 20);
            $name  = mb_substr(trim($_POST['name'] ?? ''), 0, 100);
            $url   = mb_substr(trim($_POST['url']  ?? ''), 0, 500);

            if ($name === '' || $url === '') {
                $flash = ['type' => 'error', 'msg' => 'Name and URL are required.'];
            } else {
                if ($action === 'add') {
                    // sort_order = max + 1
                    $maxOrder = (int) $pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM portal_links")->fetchColumn();
                    $stmt = $pdo->prepare("INSERT INTO portal_links (icon, name, url, sort_order) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$icon, $name, $url, $maxOrder + 1]);
                    $flash = ['type' => 'success', 'msg' => "\"$name\" added successfully."];
                } else {
                    $id = (int) ($_POST['id'] ?? 0);
                    $stmt = $pdo->prepare("UPDATE portal_links SET icon=?, name=?, url=? WHERE id=?");
                    $stmt->execute([$icon, $name, $url, $id]);
                    $flash = ['type' => 'success', 'msg' => "\"$name\" updated successfully."];
                }
            }
        }

        elseif ($action === 'delete') {
            $id   = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM portal_links WHERE id=?");
            $stmt->execute([$id]);
            $flash = ['type' => 'success', 'msg' => 'Link deleted.'];
        }

        elseif ($action === 'toggle') {
            $id   = (int) ($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("UPDATE portal_links SET is_active = 1 - is_active WHERE id=?");
            $stmt->execute([$id]);
            $flash = ['type' => 'success', 'msg' => 'Link status updated.'];
        }

        elseif ($action === 'reorder') {
            $ids = array_map('intval', explode(',', $_POST['order'] ?? ''));
            $upd = $pdo->prepare("UPDATE portal_links SET sort_order=? WHERE id=?");
            foreach ($ids as $pos => $id) {
                $upd->execute([$pos + 1, $id]);
            }
        }
    }

    // PRG — redirect to clear the POST
    if ($flash['type'] !== '' && $action !== 'reorder') {
        $_SESSION['flash'] = $flash;
        header('Location: links.php');
        exit;
    }
}

// Pick up flash from session (after redirect)
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Prefill form for editing
$editing = null;
if (isset($_GET['edit'])) {
    $stmt    = $pdo->prepare("SELECT * FROM portal_links WHERE id=?");
    $stmt->execute([(int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

// Fetch all links
$links = $pdo->query("SELECT * FROM portal_links ORDER BY sort_order ASC, id ASC")->fetchAll();

$totalLinks  = count($links);
$activeLinks = count(array_filter($links, fn($l) => $l['is_active']));

// Card accent colours (cycled by id)
$palette = ['#1D3461','#C8102E','#2563EB','#7C3AED','#0891B2','#059669','#D97706','#DC2626'];
$colorOf = fn(int $id): string => $palette[$id % count($palette)];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Links | ZDG Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<!-- ========== TOP BAR ========== -->
<header class="admin-topbar">
    <div class="admin-container">
        <a href="../index.php" class="admin-brand" target="_blank">
            <img src="../assets/images/ZDG.png" alt="ZDG" class="admin-logo-img">
            <span>Portal Admin</span>
        </a>
        <div class="topbar-right">
            <a href="links.php"    class="topbar-nav-link active">Portal Links</a>
            <a href="password.php" class="topbar-nav-link">Change Password</a>
            <span class="topbar-user">👤 <?= htmlspecialchars($_SESSION['zdg_admin_user'] ?? 'Admin') ?></span>
            <a href="logout.php" class="btn-admin btn-outline-admin btn-sm-admin">Logout</a>
        </div>
    </div>
</header>

<main class="admin-main">
    <div class="admin-container">

        <!-- Flash message -->
        <?php if ($flash['msg']): ?>
        <div class="alert alert-<?= $flash['type'] ?>">
            <?= htmlspecialchars($flash['msg']) ?>
            <button class="alert-close" onclick="this.parentElement.remove()">✕</button>
        </div>
        <?php endif; ?>

        <!-- Stats row -->
        <div class="stats-row">
            <div class="stat-pill">
                <span class="stat-val"><?= $totalLinks ?></span>
                <span class="stat-lbl">Total Links</span>
            </div>
            <div class="stat-pill">
                <span class="stat-val" style="color:#059669"><?= $activeLinks ?></span>
                <span class="stat-lbl">Active</span>
            </div>
            <div class="stat-pill">
                <span class="stat-val" style="color:#C8102E"><?= $totalLinks - $activeLinks ?></span>
                <span class="stat-lbl">Inactive</span>
            </div>
        </div>

        <!-- Add / Edit form -->
        <div class="admin-card" id="linkForm">
            <h2 class="admin-card-title">
                <?= $editing ? '✏️ Edit Link' : '➕ Add New Link' ?>
            </h2>

            <form method="POST" action="links.php" id="mainForm">
                <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                <input type="hidden" name="action"     value="<?= $editing ? 'edit' : 'add' ?>">
                <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= (int) $editing['id'] ?>">
                <?php endif; ?>

                <div class="form-row-admin">
                    <!-- Icon -->
                    <div class="form-group-admin form-group-icon">
                        <label for="icon">Icon <span class="label-hint">(paste any emoji)</span></label>
                        <div class="icon-input-wrap">
                            <div class="icon-preview" id="iconPreview">
                                <?= htmlspecialchars($editing['icon'] ?? '🔗') ?>
                            </div>
                            <input type="text" id="icon" name="icon" maxlength="5"
                                   value="<?= htmlspecialchars($editing['icon'] ?? '') ?>"
                                   placeholder="🔗"
                                   oninput="document.getElementById('iconPreview').textContent = this.value || '🔗'">
                        </div>
                    </div>

                    <!-- Name -->
                    <div class="form-group-admin form-group-grow">
                        <label for="name">Name <span class="label-required">*</span></label>
                        <input type="text" id="name" name="name" maxlength="100"
                               value="<?= htmlspecialchars($editing['name'] ?? '') ?>"
                               placeholder="e.g. Leave Management" required>
                    </div>

                    <!-- URL -->
                    <div class="form-group-admin form-group-grow">
                        <label for="url">Link / URL <span class="label-required">*</span></label>
                        <input type="text" id="url" name="url" maxlength="500"
                               value="<?= htmlspecialchars($editing['url'] ?? '') ?>"
                               placeholder="e.g. /leave/ or https://…" required>
                    </div>

                    <!-- Submit -->
                    <div class="form-group-admin form-group-btn">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn-admin btn-primary-admin">
                            <?= $editing ? 'Save Changes' : 'Add Link' ?>
                        </button>
                    </div>
                </div>

                <?php if ($editing): ?>
                <a href="links.php" class="cancel-edit">✕ Cancel edit</a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Links table -->
        <div class="admin-card">
            <h2 class="admin-card-title">All Portal Links</h2>

            <?php if (empty($links)): ?>
            <p class="empty-state">No links yet. Add your first one above.</p>
            <?php else: ?>
            <div class="table-wrap">
                <table class="links-table" id="linksTable">
                    <thead>
                        <tr>
                            <th class="col-drag" title="Drag to reorder">⠿</th>
                            <th class="col-preview">Preview</th>
                            <th>Name</th>
                            <th>URL</th>
                            <th class="col-status">Status</th>
                            <th class="col-actions">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sortableBody">
                        <?php foreach ($links as $link): ?>
                        <tr data-id="<?= $link['id'] ?>" class="<?= $link['is_active'] ? '' : 'row-inactive' ?>">
                            <td class="col-drag drag-handle" title="Drag to reorder">⠿</td>
                            <td class="col-preview">
                                <div class="mini-card">
                                    <div class="mini-card-icon" style="background:<?= $colorOf((int)$link['id']) ?>">
                                        <?= htmlspecialchars($link['icon']) ?>
                                    </div>
                                    <span><?= htmlspecialchars($link['name']) ?></span>
                                </div>
                            </td>
                            <td class="td-name"><?= htmlspecialchars($link['name']) ?></td>
                            <td class="td-url">
                                <a href="<?= htmlspecialchars($link['url']) ?>" target="_blank" rel="noopener" class="url-link">
                                    <?= htmlspecialchars($link['url']) ?>
                                </a>
                            </td>
                            <td class="col-status">
                                <form method="POST" action="links.php" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="action"     value="toggle">
                                    <input type="hidden" name="id"         value="<?= $link['id'] ?>">
                                    <button type="submit" class="status-toggle <?= $link['is_active'] ? 'active' : 'inactive' ?>">
                                        <?= $link['is_active'] ? 'Active' : 'Inactive' ?>
                                    </button>
                                </form>
                            </td>
                            <td class="col-actions">
                                <a href="links.php?edit=<?= $link['id'] ?>#linkForm" class="btn-action btn-edit" title="Edit">✏️ Edit</a>
                                <form method="POST" action="links.php" class="inline-form" onsubmit="return confirmDelete(this)">
                                    <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
                                    <input type="hidden" name="action"     value="delete">
                                    <input type="hidden" name="id"         value="<?= $link['id'] ?>">
                                    <input type="hidden" name="link_name"  value="<?= htmlspecialchars($link['name']) ?>">
                                    <button type="submit" class="btn-action btn-delete" title="Delete">🗑 Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <p class="table-hint">Drag rows to reorder. Changes save automatically.</p>
            <?php endif; ?>
        </div>

        <!-- Live preview -->
        <div class="admin-card">
            <h2 class="admin-card-title">Live Preview <span class="preview-hint">(active cards only)</span></h2>
            <div class="preview-grid">
                <?php foreach ($links as $link):
                    if (!$link['is_active']) continue;
                    $c = $colorOf((int)$link['id']);
                ?>
                <div class="preview-card" style="--card-color:<?= $c ?>">
                    <div class="preview-icon" style="background:<?= $c ?>">
                        <?= htmlspecialchars($link['icon']) ?>
                    </div>
                    <div class="preview-name"><?= htmlspecialchars($link['name']) ?></div>
                    <div class="preview-url"><?= htmlspecialchars($link['url']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div><!-- /admin-container -->
</main>

<!-- Sortable.js (drag-to-reorder) via CDN -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
function confirmDelete(form) {
    const name = form.querySelector('[name="link_name"]').value;
    return confirm('Delete "' + name + '"?\nThis cannot be undone.');
}

// Drag-to-reorder
const tbody = document.getElementById('sortableBody');
if (tbody) {
    Sortable.create(tbody, {
        handle: '.drag-handle',
        animation: 150,
        onEnd: function () {
            const ids = [...tbody.querySelectorAll('tr[data-id]')]
                            .map(tr => tr.dataset.id)
                            .join(',');
            const fd = new FormData();
            fd.append('csrf_token', '<?= $csrf ?>');
            fd.append('action', 'reorder');
            fd.append('order', ids);
            fetch('links.php', { method: 'POST', body: fd });
        }
    });
}

// Auto-dismiss alerts
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => el.remove(), 5000);
});
</script>
</body>
</html>
