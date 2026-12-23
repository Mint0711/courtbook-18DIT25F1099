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
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$pageTitle = 'Book a Court';

$errors = [];
$totalFee = null;

$courtId = '';

if (
    isset($_COOKIE['preferred_court']) &&
    is_string($_COOKIE['preferred_court']) &&
    isset($courts[$_COOKIE['preferred_court']])
) {
    $courtId = $_COOKIE['preferred_court'];
}
$bookingDate = '';
$startTime = '';
$hours = '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = trim((string) filter_input(INPUT_POST, 'courtId'));
    $bookingDate = trim((string) filter_input(INPUT_POST, 'bookingDate'));
    $startTime = trim((string) filter_input(INPUT_POST, 'startTime'));
    $hours = trim((string) filter_input(INPUT_POST, 'hours'));

    // Validate court
    if ($courtId === '' || !isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }

    // Validate booking date
    $dateObject = DateTimeImmutable::createFromFormat(
        '!Y-m-d',
        $bookingDate
    );

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $bookingDate
    ) {
        $errors[] = 'Please enter a valid booking date.';
    } elseif ($dateObject < new DateTimeImmutable('today')) {
        $errors[] = 'Booking date cannot be in the past.';
    }

    // Validate start time
    if (!preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime)) {
        $errors[] = 'Start time must be a full hour between 08:00 and 21:00.';
    }

    // Validate duration
    if (
        filter_var(
            $hours,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 4]]
        ) === false
    ) {
        $errors[] = 'Number of hours must be between 1 and 4.';
    }

    // Validate closing time
    if (
        preg_match('/^(0[8-9]|1[0-9]|2[0-1]):00$/', $startTime) &&
        filter_var(
            $hours,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 4]]
        ) !== false
    ) {
        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + (int) $hours > 22) {
            $errors[] = 'Booking must end by 22:00.';
        }
    }

    // Calculate fee only if input is valid
    if (empty($errors)) {

        try {
            $totalFee = $feeCalculator->calculateBookingFee(
                $courtId,
                $startTime,
                (int) $hours
            );

            // Initialize the cart if necessary
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Store the valid booking
$_SESSION['cart'][] = [
    'courtId' => $courtId,
    'courtName' => $courts[$courtId]['name'],
    'date' => $bookingDate,
    'startTime' => $startTime,
    'hours' => (int) $hours,
    'fee' => $totalFee
];

// Remember the preferred court for 30 days
setcookie('preferred_court', $courtId, [
    'expires' => time() + (30 * 24 * 60 * 60),
    'path' => '/',
    'secure' => !empty($_SERVER['HTTPS'])
        && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Redirect to cart after successful booking
header('Location: cart.php');
exit;

        } catch (InvalidArgumentException $exception) {

            $errors[] = 'Invalid booking details. Please check your selection.';

            error_log(
                date('Y-m-d H:i:s') . ' - ' .
                $exception->getMessage() . PHP_EOL,
                3,
                __DIR__ . '/logs/app.log'
            );
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?= escapeHtml($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" novalidate>

        <!-- COURT -->
        <div class="mb-3">
            <label for="courtId" class="form-label">Select Court</label>

            <select name="courtId" id="courtId" class="form-select">
                <option value="">Choose a court</option>

                <?php foreach ($courts as $court): ?>
                    <option value="<?= escapeHtml($court['id']) ?>"
                        <?= $courtId === $court['id'] ? 'selected' : '' ?>>
                        <?= escapeHtml($court['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- BOOKING DATE -->
        <div class="mb-3">
            <label for="bookingDate" class="form-label">Booking Date</label>

            <input
                type="date"
                name="bookingDate"
                id="bookingDate"
                class="form-control"
                value="<?= escapeHtml($bookingDate) ?>"
            >
        </div>

        <!-- START TIME -->
        <div class="mb-3">
            <label for="startTime" class="form-label">Start Time</label>

            <select name="startTime" id="startTime" class="form-select">
                <option value="">Choose start time</option>

                <?php for ($hour = 8; $hour <= 21; $hour++): ?>
                    <?php $time = sprintf('%02d:00', $hour); ?>

                    <option value="<?= $time ?>"
                        <?= $startTime === $time ? 'selected' : '' ?>>
                        <?= $time ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <!-- NUMBER OF HOURS -->
        <div class="mb-3">
            <label for="hours" class="form-label">Number of Hours</label>

            <select name="hours" id="hours" class="form-select">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= $hours === (string) $i ? 'selected' : '' ?>>
                        <?= $i ?> hour(s)
                    </option>
                <?php endfor; ?>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            Calculate Fee
        </button>

    </form>

    <?php if ($totalFee !== null): ?>
        <div class="alert alert-success mt-4">
            <strong>Total Fee:</strong>
            RM<?= number_format($totalFee, 2) ?>
        </div>
    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>