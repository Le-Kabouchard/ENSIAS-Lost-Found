<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $name = trim($_POST['name'] ?? '');

    if ($email === '') {
        $error = 'Enter a valid email address.';
    } elseif (!str_ends_with(strtolower($email), '@um5.ac.ma')) {
        $error = 'That email address is not in our system. Please use your @um5.ac.ma account.';
    } else {
        // Successful mock sign-in, redirect to callback with credentials
        $query = http_build_query([
            'email' => strtolower($email),
            'name' => $name,
            'state' => $_GET['state'] ?? ''
        ]);
        redirect('microsoft_callback.php?' . $query);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in to your account</title>
    <link rel="icon" href="images/logo.png" type="image/png">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", -apple-system, Roboto, Helvetica, sans-serif;
            background: #e9e9e9;
            background-image: linear-gradient(135deg, #eef2f3 0%, #d5dbdb 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            width: 440px;
            background: #ffffff;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
            padding: 44px;
            border-radius: 4px;
            box-sizing: border-box;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .login-container:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .ms-logo {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }

        .ms-logo-grid {
            display: grid;
            grid-template-columns: repeat(2, 10px);
            grid-gap: 2px;
            margin-right: 12px;
        }

        .ms-logo-grid div {
            width: 10px;
            height: 10px;
        }

        .ms-logo-grid .red { background-color: #f25022; }
        .ms-logo-grid .green { background-color: #7fba00; }
        .ms-logo-grid .blue { background-color: #00a4ef; }
        .ms-logo-grid .yellow { background-color: #ffb900; }

        .ms-logo-text {
            font-size: 18px;
            font-weight: 600;
            color: #737373;
        }

        .um5-badge {
            display: inline-block;
            background-color: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 9999px;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 24px;
            color: #1b1b1b;
            margin: 0 0 4px 0;
            font-weight: 600;
        }

        p.subtitle {
            font-size: 15px;
            color: #505050;
            margin: 0 0 20px 0;
        }

        .error-message {
            background-color: #fdf2f2;
            border: 1px solid #f87171;
            color: #b91c1c;
            padding: 10px;
            border-radius: 4px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 8px 12px;
            font-size: 15px;
            border: 1px solid #7a7a7a;
            border-bottom: 2px solid #0067b8;
            outline: none;
            box-sizing: border-box;
            background: #ffffff;
            transition: all 0.2s ease;
        }

        input[type="text"]:focus, input[type="email"]:focus {
            border-color: #0067b8;
            background: #fafafa;
        }

        .placeholder-hint {
            font-size: 13px;
            color: #707070;
            margin-top: 4px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 28px;
        }

        .btn {
            padding: 8px 24px;
            font-size: 15px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background-color: #0067b8;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #005da6;
            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            background-color: #cccccc;
            color: #1b1b1b;
            margin-right: 12px;
        }

        .btn-secondary:hover {
            background-color: #c6c6c6;
        }

        .cndp-notice {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
            font-size: 11px;
            color: #707070;
            line-height: 1.4;
        }

        .cndp-notice a {
            color: #0067b8;
            text-decoration: none;
        }

        .cndp-notice a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="ms-logo">
            <div class="ms-logo-grid">
                <div class="red"></div>
                <div class="green"></div>
                <div class="blue"></div>
                <div class="yellow"></div>
            </div>
            <div class="ms-logo-text">Microsoft</div>
        </div>

        <span class="um5-badge">Université Mohammed V SSO</span>

        <h1>Sign in</h1>
        <p class="subtitle">to continue to ENSIAS Lost & Found</p>

        <?php if ($error !== ''): ?>
            <div class="error-message"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="microsoft_mock_login.php<?= isset($_GET['state']) ? '?state=' . urlencode($_GET['state']) : '' ?>">
            <div class="form-group">
                <input type="email" name="email" id="email" placeholder="someone@um5.ac.ma" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus>
                <div class="placeholder-hint">Must end with @um5.ac.ma</div>
            </div>

            <div class="form-group">
                <input type="text" name="name" id="name" placeholder="Full Name (for new accounts)" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                <div class="placeholder-hint">Optional. Used if this is your first sign-in.</div>
            </div>

            <div class="actions">
                <button type="button" class="btn btn-secondary" onclick="window.location.href='login.php'">Cancel</button>
                <button type="submit" class="btn btn-primary">Next</button>
            </div>
        </form>

        <div class="cndp-notice">
            By signing in, your login credentials will be validated in compliance with Moroccan Data Protection Law 09-08 (CNDP). Read our <a href="privacy_policy.php" target="_blank">Privacy Policy</a>.
        </div>
    </div>
</body>
</html>
