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

namespace App\Booking;

use InvalidArgumentException;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException(
                'Invalid court selected.'
            );
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException(
                'Booking must be between 1 and 4 hours.'
            );
        }

        if (!preg_match('/^(?:[01][0-9]|2[0-3]):00$/', $startTime)) {
            throw new InvalidArgumentException(
                'Start time must be a full hour.'
            );
        }

        $startHour = (int) substr($startTime, 0, 2);
        $endHour = $startHour + $hours;

        if ($startHour < 8 || $endHour > 22) {
            throw new InvalidArgumentException(
                'Booking must be between 08:00 and 22:00.'
            );
        }

        $court = $this->courts[$courtId];
        $totalFee = 0.0;

        for ($hour = $startHour; $hour < $endHour; $hour++) {

            if ($hour >= 17 && $hour < 22) {
                $totalFee += $court['peakRate'];
            } else {
                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return round($totalFee, 2);
    }
} 