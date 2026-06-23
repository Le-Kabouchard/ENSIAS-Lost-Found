<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENSIAS Lost & Found</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <link rel="apple-touch-icon" href="images/logo.png">
    <link rel="stylesheet" href="css/styles.css">

    <script>
        (function () {
            // Prefer localStorage, fallback to cookie, fallback to light.
            var savedTheme = null;
            try {
                savedTheme = window.localStorage ? window.localStorage.getItem('theme') : null;
            } catch (e) {}

            if (savedTheme === 'dark' || savedTheme === 'light') {
                document.documentElement.setAttribute('data-theme', savedTheme);
                return;
            }

            var cookieMatch = document.cookie.match(/(?:^|; )theme=([^;]*)/);
            if (cookieMatch && (cookieMatch[1] === 'dark' || cookieMatch[1] === 'light')) {
                document.documentElement.setAttribute('data-theme', cookieMatch[1]);
            }
        })();
    </script>
</head>

<body>
<div class="theme-bg"></div>

<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand">
            <img src="images/logo.png" alt="ENSIAS Lost & Found logo" class="brand-logo">
            <span>ENSIAS Lost & Found</span>
        </a>

        <nav class="nav-menu">
            <a href="index.php">Home</a>
            <a href="lost.php">Lost</a>
            <a href="found.php">Found</a>
            <a href="report_lost.php">Report Lost</a>
            <a href="report_found.php">Report Found</a>

            <?php if (isLoggedIn()): ?>
                <a href="profile.php">Profile</a>
            <?php endif; ?>

            <?php if (isLoggedIn() && ($currentUser['role'] ?? '') === 'admin'): ?>
                <a href="admin_dashboard.php">Admin</a>
            <?php endif; ?>
        </nav>

        <?php if (isLoggedIn()):
            $itemController = new ItemController($pdo);
            $topMatches = $itemController->getTopMatchesForUser($currentUser['id']);
        ?>
            <div class="matches-dropdown">
                <button class="button button-secondary matches-toggle" type="button">
                    Matches
                    <?php if (!empty($topMatches)): ?><span class="badge"><?= count($topMatches) ?></span><?php endif; ?>
                </button>

                <div class="matches-panel">
                    <?php if (empty($topMatches)): ?>
                        <div class="match-empty">No matches available yet.</div>
                    <?php else: ?>
                        <?php foreach ($topMatches as $match): ?>
                            <a class="match-item" href="item.php?id=<?= sanitize($match['match']['id']) ?>&type=<?= sanitize($match['match_type']) ?>">
                                <div class="match-item-title"><?= sanitize($match['match']['title']) ?></div>
                                <div class="match-item-note">
                                    Match for your <?= sanitize($match['source_type']) ?>:
                                    <?= sanitize($match['source_title']) ?>
                                </div>
                                <div class="match-score"><?= sanitize($match['match']['match_score']) ?>%</div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="nav-actions">
            <button
                id="theme-toggle"
                class="button button-secondary"
                style="padding: 0.6rem; border-radius: 50%; width: 42px; height: 42px; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;"
                type="button"
                aria-label="Toggle Dark/Light Mode">
                <svg class="sun-icon" style="fill: var(--primary);" width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 2.293a1 1 0 011.414 0l.707.707a1 1 0 01-1.414 1.414l-.707-.707a1 1 0 010-1.414zM17 9a1 1 0 011 1v1a1 1 0 11-2 0V10a1 1 0 011-1zm-2.293 4a1 1 0 010 1.414l-.707.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM10 17a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm-4-2.293a1 1 0 010-1.414l.707-.707a1 1 0 111.414 1.414l-.707.707a1 1 0 01-1.414 0zM3 9a1 1 0 011 1v1a1 1 0 11-2 0V10a1 1 0 011-1zm2.293-4a1 1 0 011.414 0l.707.707a1 1 0 01-1.414 1.414l-.707-.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    <circle cx="10" cy="10" r="4" fill-rule="evenodd" clip-rule="evenodd"/>
                </svg>
                <svg class="moon-icon" style="fill: var(--primary);" width="20" height="20" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
                </svg>
            </button>

            <?php if (isLoggedIn()): ?>
                <span class="user-badge">Hello, <?= sanitize($currentUser['name'] ?? 'User') ?></span>
                <a class="button button-secondary" href="logout.php">Logout</a>
            <?php else: ?>
                <a class="button button-primary" href="login.php">Login</a>
                <a class="button button-secondary" href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
    (function () {
        var btn = document.getElementById('theme-toggle');
        if (!btn) return;

        btn.addEventListener('click', function () {
            var currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
            var newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);

            try {
                localStorage.setItem('theme', newTheme);
            } catch (e) {}

            // persist for PHP templates that read $_COOKIE['theme']
            document.cookie = 'theme=' + newTheme + ';path=/;max-age=' + (365 * 24 * 60 * 60) + ';SameSite=Lax';

            // force a re-render/reload so CSS variables definitely apply
            // (some pages may be missing/overriding head scripts)
            window.location.reload();
        });
    })();
</script>


<main class="container">
    <?php include __DIR__ . '/flash.php'; ?>

