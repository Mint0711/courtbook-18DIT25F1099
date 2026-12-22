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

$pageTitle = 'Book a Court';

$errors = [];
$totalFee = null;

$courtId = '';
$startTime = '';
$hours = 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = trim((string) ($_POST['courtId'] ?? ''));
    $startTime = trim((string) ($_POST['startTime'] ?? ''));
    $hours = (int) ($_POST['hours'] ?? 0);

    try {
        $totalFee = $feeCalculator->calculateBookingFee(
            $courtId,
            $startTime,
            $hours
        );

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

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-4">

    <h2>Book a Court</h2>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endforeach; ?>

    <form method="POST">

        <!-- SELECT COURT -->
        <div class="mb-3">
            <label for="courtId" class="form-label">
                Select Court
            </label>

            <select
                name="courtId"
                id="courtId"
                class="form-select"
                required
            >
                <option value="">Choose a court</option>

                <?php foreach ($courts as $court): ?>
                    <option
                        value="<?= escapeHtml($court['id']) ?>"
                        <?= $courtId === $court['id'] ? 'selected' : '' ?>
                    >
                        <?= escapeHtml($court['name']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <!-- START TIME DROPDOWN -->
        <div class="mb-3">
            <label for="startTime" class="form-label">
                Start Time
            </label>

            <select
                name="startTime"
                id="startTime"
                class="form-select"
                required
            >
                <option value="">Choose start time</option>

                <?php for ($hour = 8; $hour <= 21; $hour++): ?>

                    <?php
                    $time = sprintf('%02d:00', $hour);
                    ?>

                    <option
                        value="<?= $time ?>"
                        <?= $startTime === $time ? 'selected' : '' ?>
                    >
                        <?= $time ?>
                    </option>

                <?php endfor; ?>

            </select>
        </div>

        <!-- NUMBER OF HOURS -->
        <div class="mb-3">
            <label for="hours" class="form-label">
                Number of Hours
            </label>

            <select
                name="hours"
                id="hours"
                class="form-select"
                required
            >

                <?php for ($i = 1; $i <= 4; $i++): ?>

                    <option
                        value="<?= $i ?>"
                        <?= $hours === $i ? 'selected' : '' ?>
                    >
                        <?= $i ?> hour(s)
                    </option>

                <?php endfor; ?>

            </select>
        </div>

        <!-- CALCULATE BUTTON -->
        <button type="submit" class="btn btn-primary">
            Calculate Fee
        </button>

    </form>

    <!-- DISPLAY TOTAL FEE -->
    <?php if ($totalFee !== null): ?>

        <div class="alert alert-success mt-4">

            <strong>Total Fee:</strong>

            RM<?= number_format($totalFee, 2) ?>

        </div>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>