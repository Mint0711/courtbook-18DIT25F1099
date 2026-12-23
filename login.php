<?php
/*
 * Full Name: Sukminttra A/P Wirat
 * Student Reg. Number: 18DIT25F1099
 * Class: DIT4D
 * Track & Group: Software & G3
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Login';

$users = require __DIR__ . '/data/users.php';

$error = '';
$remainingSeconds = 0;
$email = '';

// Initialize login attempt tracking
if (!isset($_SESSION['loginAttempts'])) {
    $_SESSION['loginAttempts'] = 0;
}

if (!isset($_SESSION['lockoutUntil'])) {
    $_SESSION['lockoutUntil'] = 0;
}

// Check existing lockout
$remainingSeconds = max(
    0,
    (int) $_SESSION['lockoutUntil'] - time()
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $password = (string) ($_POST['password'] ?? '');

    $remainingSeconds = max(
        0,
        (int) $_SESSION['lockoutUntil'] - time()
    );

    if ($remainingSeconds > 0) {
        $error = 'Too many failed attempts. Please wait.';
    } else {

        // Reset failed attempts after lockout expires
        if ($_SESSION['lockoutUntil'] > 0) {
            $_SESSION['loginAttempts'] = 0;
            $_SESSION['lockoutUntil'] = 0;
        }

        $authenticatedUser = null;

        foreach ($users as $user) {
            if (
                hash_equals($user['email'], $email) &&
                password_verify($password, $user['password'])
            ) {
                $authenticatedUser = $user;
                break;
            }
        }

        if ($authenticatedUser !== null) {

            session_regenerate_id(true);

            $_SESSION['userEmail'] = $authenticatedUser['email'];
            $_SESSION['loginAttempts'] = 0;
            $_SESSION['lockoutUntil'] = 0;
            $_SESSION['lastActivity'] = time();

            header('Location: index.php');
            exit;

        } else {

            $_SESSION['loginAttempts']++;

            $error = 'Invalid email or password.';

            if ($_SESSION['loginAttempts'] >= 3) {
                $_SESSION['lockoutUntil'] = time() + 300;

                $remainingSeconds = 300;

                $error = 'Too many failed attempts. Please wait.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <?php if (isset($_GET['status']) && $_GET['status'] === 'timeout'): ?>
        <div class="alert alert-warning">
            Your session has expired due to inactivity. Please log in again.
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= escapeHtml($error) ?>
        </div>
    <?php endif; ?>

   <?php if ($remainingSeconds > 0): ?>
    <div class="alert alert-warning">
        Login blocked. Please wait
        <strong id="remainingMinutes">
            <?= (int) ceil($remainingSeconds / 60) ?> minute(s)
        </strong>
        (<span id="remainingSeconds"><?= (int) $remainingSeconds ?></span>
        seconds remaining).
    </div>

    <script>
        let remaining = <?= (int) $remainingSeconds ?>;

        const secondsDisplay = document.getElementById('remainingSeconds');
        const minutesDisplay = document.getElementById('remainingMinutes');

        const countdown = setInterval(function () {
            remaining--;

            secondsDisplay.textContent = remaining;
            minutesDisplay.textContent =
                Math.ceil(remaining / 60) + ' minute(s)';

            if (remaining <= 0) {
                clearInterval(countdown);
                window.location.reload();
            }
        }, 1000);
    </script>
<?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>

            <input
                type="email"
                name="email"
                id="email"
                class="form-control"
                value="<?= escapeHtml($email) ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>

            <input
                type="password"
                name="password"
                id="password"
                class="form-control"
                required
            >
        </div>

        <button
            type="submit"
            class="btn btn-primary"
            <?= $remainingSeconds > 0 ? 'disabled' : '' ?>
        >
            Login
        </button>

    </form>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>