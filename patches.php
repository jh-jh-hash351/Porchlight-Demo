<?php
// Patches page — alias for Patch Notes / news
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/icons.php';

$user = $_SESSION['user'] ?? null;

$updates = [
    [
        'version' => 'v1.4',
        'date'    => 'Nov 2026',
        'title'   => 'Patches & People',
        'items'   => [
            'Added Patches page to the main navigation.',
            'People to Follow panel now links to real registered accounts.',
            'Removed hamburger menu button from the topbar.',
            'Back button redesigned as a prominent circle button.',
            'Navigation items reorganised: Booksave then Patches at the end.',
        ],
    ],
    [
        'version' => 'v1.3',
        'date'    => 'Nov 2026',
        'title'   => 'Groups & Messaging',
        'items'   => [
            'Group chat now supports message replies.',
            'Direct message read receipts.',
            'Groups page shows member counts.',
        ],
    ],
    [
        'version' => 'v1.2',
        'date'    => 'Oct 2026',
        'title'   => 'Booksave & Explore',
        'items'   => [
            'Save posts to Booksave for later.',
            'Explore nearby page with Google Maps integration.',
            'Location preferences saved per user.',
        ],
    ],
    [
        'version' => 'v1.1',
        'date'    => 'Oct 2026',
        'title'   => 'Profiles & Settings',
        'items'   => [
            'Profile picture upload.',
            'Username change with cooldown.',
            'Account settings: password, location, like/comment controls.',
        ],
    ],
    [
        'version' => 'v1.0',
        'date'    => 'Sep 2026',
        'title'   => 'Launch',
        'items'   => [
            'Neighborhood social feed with likes and comments.',
            'Sign up, login, and account management.',
            'Dark/light theme toggle.',
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patches - Porchlight</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
    <script src="js/theme.js"></script>
</head>
<body data-authenticated="<?= $user ? 'true' : 'false' ?>">
    <header class="topbar">
        <div class="topbar-inner">
            <a href="javascript:history.back()" class="back-circle-btn" aria-label="Go back" title="Go back">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
            </a>
            <a class="brand" href="index.php" style="display: flex; align-items: center; gap: 10px;">
                <img src="images/logo.png" alt="Porchlight Logo" style="height: 32px; width: auto; border-radius: 4px;">
                <span>Porchlight</span>
            </a>
            <div class="topbar-actions" style="margin-left: auto;">
                <button class="icon-btn theme-toggle" aria-label="Toggle dark mode">
                    <span class="icon-sun"><?= icon('sun') ?></span>
                    <span class="icon-moon"><?= icon('moon') ?></span>
                </button>
            </div>
        </div>
    </header>

    <div class="layout">
        <main class="feed news-main">
            <div class="news-head">
                <span class="news-eyebrow">News &amp; updates</span>
                <h1 class="news-title">Patches</h1>
                <p class="news-sub">Everything that changed around the porch, newest first.</p>
            </div>

            <?php foreach ($updates as $update): ?>
                <article class="panel news-entry">
                    <div class="news-entry-head">
                        <span class="news-version"><?= htmlspecialchars($update['version']) ?></span>
                        <span class="news-date"><?= htmlspecialchars($update['date']) ?></span>
                    </div>
                    <h2><?= htmlspecialchars($update['title']) ?></h2>
                    <ul>
                        <?php foreach ($update['items'] as $item): ?>
                            <li><?= htmlspecialchars($item) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </article>
            <?php endforeach; ?>

            <p class="news-foot">
                Spotted a bug? Let us know in <a href="messages.php">Messages</a>.
            </p>
        </main>
    </div>

    <?php require __DIR__ . '/includes/site-footer.php'; ?>

    <script src="js/script.js?v=<?= filemtime(__DIR__ . '/js/script.js') ?>"></script>
</body>
</html>
