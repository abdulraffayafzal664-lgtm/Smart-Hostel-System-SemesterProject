<?php
// The cut-off rule as small testable functions (same formula as meal_deadline() in config.php).
class MealRules {
    // Time when booking closes = meal time minus cut-off hours.
    public static function deadline(string $date, string $mealTime, int $cutoffHours): int {
        return strtotime("$date $mealTime") - $cutoffHours * 3600;
    }
    public static function isOpen(int $deadline, int $now): bool { return $now < $deadline; }
}
