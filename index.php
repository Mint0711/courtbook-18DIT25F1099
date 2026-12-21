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

require_once __DIR__ . '/includes/config.php';

$courts = require __DIR__ . '/data/courts.php';

$pageTitle = 'CourtBook - Available Courts';

require_once __DIR__ . '/includes/header.php';
?>

<div class="container mt-5">

    <div class="row">
        <?php foreach ($courts as $court): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?= htmlspecialchars($court['name']) ?>
                        </h5>

                        <p class="card-text">
                            Type:
                            <?= htmlspecialchars($court['type']) ?>
                        </p>

                        <p>
                            Normal Rate:
                            RM<?= number_format($court['normalRate'], 2) ?>
                        </p>

                        <p>
                            Peak Rate:
                            RM<?= number_format($court['peakRate'], 2) ?>
                        </p>

                        <a href="booking_form.php?court=<?= urlencode($court['id']) ?>"
                           class="btn btn-primary">
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>