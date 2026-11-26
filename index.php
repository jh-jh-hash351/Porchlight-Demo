<?php
require_once __DIR__ . '/includes/data.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/icons.php';
require_once __DIR__ . '/includes/notifications.php';
$posts = get_all_posts();

// Get current user info if logged in
$user = $_SESSION['user'] ?? null;
$userName = $user ? $user['username'] : 'Guest';
$userInitials = $user ? $user['initials'] : '??';
$unreadNotifications = $user ? count_unread_notifications($pdo, (int)$user['id']) : 0;

// Get a few real users to suggest in "People to follow"
$suggestedPeople = [];
if ($user) {
    try {
        $meId = (int)$user['id'];
        $stmt = $pdo->prepare("
            SELECT u.id, u.username
            FROM users u
            WHERE u.id != ?
              AND u.id NOT IN (SELECT following_id FROM follows WHERE follower_id = ?)
            ORDER BY RAND()
            LIMIT 4
        ");
        $stmt->execute([$meId, $meId]);
        $suggestedPeople = $stmt->fetchAll();
    } catch (PDOException $e) {
        // follows table may not exist yet — fall back to any other users
        try {
            $meId = (int)$user['id'];
            $stmt = $pdo->prepare("SELECT id, username FROM users WHERE id != ? ORDER BY RAND() LIMIT 4");
            $stmt->execute([$meId]);
            $suggestedPeople = $stmt->fetchAll();
        } catch (PDOException $e2) {
            $suggestedPeople = [];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Porchlight</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=<?= filemtime(__DIR__ . '/css/style.css') ?>">
<meta name="csrf-token" content="<?= generate_csrf_token() ?>">
<script src="js/theme.js"></script>
</head>
<body data-authenticated="<?= $user ? 'true' : 'false' ?>">

<header class="topbar">
  <div class="topbar-inner">
    <a class="brand" href="index.php" style="display: flex; align-items: center; gap: 10px;">
      <img src="images/logo.png" alt="Porchlight Logo" style="height: 32px; width: auto; border-radius: 4px;">
      <span>Porchlight</span>
    </a>
    <div class="search">
      <?= icon('search') ?>
      <input type="text" id="searchInput" placeholder="Search neighbors and posts">
    </div>
    <div class="topbar-actions">
      <?php if (!$user): ?>
        <a href="login.php" class="btn btn-ghost" style="height: 32px; font-size: 13px;">Sign In</a>
        <a href="signup.php" class="btn btn-primary" style="height: 32px; font-size: 13px;">Sign Up</a>
        <button class="icon-btn theme-toggle" aria-label="Toggle dark mode">
          <span class="icon-sun"><?= icon('sun') ?></span>
          <span class="icon-moon"><?= icon('moon') ?></span>
        </button>
      <?php else: ?>
        <a class="icon-btn notification-bell" href="notifications.php" aria-label="Notifications<?= $unreadNotifications > 0 ? ' (' . $unreadNotifications . ' unread)' : '' ?>">
          <?= icon('bell') ?>
          <?php if ($unreadNotifications > 0): ?>
            <span class="notification-badge"><?= $unreadNotifications > 99 ? '99+' : $unreadNotifications ?></span>
          <?php endif; ?>
        </a>
        <details class="icon-menu">
          <summary class="icon-btn" aria-label="Email options" title="Email options"><?= icon('mail') ?></summary>
          <div class="icon-menu-panel">
            <a href="https://mail.google.com/" target="_blank" rel="noopener noreferrer"><span class="icon-menu-mark">G</span>Google</a>
            <a href="https://www.linkedin.com/" target="_blank" rel="noopener noreferrer"><span class="icon-menu-mark">in</span>LinkedIn</a>
            <a href="https://mail.yahoo.com/" target="_blank" rel="noopener noreferrer"><span class="icon-menu-mark">Y</span>Yahoo</a>
          </div>
        </details>
        <button class="icon-btn theme-toggle" id="themeToggle" aria-label="Toggle dark mode">
          <span class="icon-sun"><?= icon('sun') ?></span>
          <span class="icon-moon"><?= icon('moon') ?></span>
        </button>
        <div class="avatar" title="<?= htmlspecialchars($userName) ?>" aria-hidden="true"><?= htmlspecialchars($userInitials) ?></div>
        <a href="logout.php" class="btn btn-ghost" style="height: 32px; font-size: 13px;">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<div class="overlay" id="overlay"></div>

<div class="layout">

  <aside class="sidebar-left" id="sidebarLeft">
    <nav class="nav">
      <a class="nav-item is-active" href="index.php"><?= icon('home') ?><span>Home</span></a>
      <a class="nav-item" href="explore.php"><?= icon('compass') ?><span>Explore</span></a>
      <a class="nav-item" href="messages.php"><?= icon('message') ?><span>Messages</span></a>
      <a class="nav-item" href="groups.php"><?= icon('users') ?><span>Groups</span></a>
      <a class="nav-item" href="profile.php"><?= icon('user') ?><span>Profile</span></a>
      <a class="nav-item" href="settings.php"><?= icon('settings') ?><span>Settings</span></a>
      <a class="nav-item" href="booksave.php"><?= icon('bookmark') ?><span>Booksave</span></a>
      <a class="nav-item" href="patches.php"><?= icon('menu') ?><span>Patches</span></a>
    </nav>
  </aside>

  <main class="feed">
    <form class="composer" id="composerForm" data-authenticated="<?= $user ? 'true' : 'false' ?>">
      <div class="avatar" aria-hidden="true"><?= htmlspecialchars($userInitials) ?></div>
      <div class="composer-body">
        <textarea id="composerText" placeholder="Share something with the neighborhood" rows="2"></textarea>
        <div class="composer-preview" id="composerPreview" hidden>
          <img id="composerPreviewImage" alt="Selected photo preview" hidden>
          <video id="composerPreviewVideo" controls playsinline muted hidden></video>
          <div class="composer-preview-meta">
            <span class="composer-preview-name" id="composerPreviewName"></span>
            <button type="button" class="btn btn-ghost composer-preview-remove" id="composerPreviewRemove">Remove</button>
          </div>
        </div>
        <div class="composer-actions">
          <span class="composer-error" id="composerError"></span>
          <label class="btn btn-ghost" style="cursor: pointer; height: 32px; font-size: 13px;">
            <?= icon('image') ?> <span style="margin-left: 4px;">Photo/Video</span>
            <input type="file" id="composerImage" accept="image/*,video/*" style="display: none;">
          </label>
          <button type="submit" class="btn btn-primary">Post</button>
        </div>
      </div>
    </form>

    <div class="post-list" id="postList">
      <?php foreach ($posts as $post): ?>
        <?php include __DIR__ . '/includes/post-card.php'; ?>
      <?php endforeach; ?>
    </div>

    <p class="empty-state" id="emptyState" hidden>No posts match your search.</p>
  </main>

  <aside class="sidebar-right">
    <div class="panel">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <p class="panel-title" style="margin: 0;">Local Spots</p>
        <button id="locateMe" class="icon-btn" style="width: 24px; height: 24px; font-size: 12px;" title="Update location">
          <?= icon('compass') ?>
        </button>
      </div>
      <ul class="tag-list" id="localSpotsList">
        <li><a href="https://www.google.com/maps/search/cafe+near+me" target="_blank" data-query="cafe">☕ Local Cafe</a></li>
        <li><a href="https://www.google.com/maps/search/bakery+near+me" target="_blank" data-query="bakery">🥐 Neighborhood Bakery</a></li>
        <li><a href="https://www.google.com/maps/search/grocery+store+near+me" target="_blank" data-query="grocery+store">🛒 Corner Store</a></li>
      </ul>
    </div>
    <div class="panel">
      <p class="panel-title">People to follow</p>
      <ul class="people-list">
        <?php if ($user && !empty($suggestedPeople)): ?>
          <?php foreach ($suggestedPeople as $person): ?>
            <?php
              $initials = strtoupper(substr($person['username'], 0, 1))
                        . (strlen($person['username']) > 1 ? strtoupper(substr($person['username'], 1, 1)) : '');
            ?>
            <li>
              <div class="avatar avatar-sm"><?= htmlspecialchars($initials) ?></div>
              <span><?= htmlspecialchars($person['username']) ?></span>
              <button class="btn btn-ghost follow-btn" data-id="<?= (int)$person['id'] ?>" type="button">Follow</button>
            </li>
          <?php endforeach; ?>
        <?php else: ?>
          <li style="color: var(--text-secondary); font-size: 13px; padding: 8px 0;">
            <a href="login.php" style="color: var(--accent);">Sign in</a> to see people to follow.
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </aside>

</div>

<?php require __DIR__ . '/includes/site-footer.php'; ?>

<script src="js/dropdown.js?v=<?= filemtime(__DIR__ . '/js/dropdown.js') ?>"></script>
<script src="js/script.js?v=<?= filemtime(__DIR__ . '/js/script.js') ?>"></script>
</body>
</html>
