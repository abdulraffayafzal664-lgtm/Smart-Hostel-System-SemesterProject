<?php
// Keeps live meal counts in memory. The socket server owns one of these.
require_once __DIR__ . "/MealProtocol.php";
class MealCounter {
    private array $counts = [];   // [date][meal] => number

    public function load(array $rows): void {            // rows: [meal_date, meal_type, n]
        foreach ($rows as $r) $this->counts[$r["meal_date"]][$r["meal_type"]] = (int)$r["n"];
    }
    public function get(string $date, string $meal): int { return $this->counts[$date][$meal] ?? 0; }

    // Runs one decoded request and returns the reply line.
    public function apply(array $m): string {
        switch ($m["cmd"]) {
            case "PING":
                return "OK|PONG\n";
            case "BOOK":
                [$d, $meal] = $m["args"];
                $this->counts[$d][$meal] = $this->get($d, $meal) + 1;
                return "OK|" . $this->get($d, $meal) . "\n";
            case "CANCEL":
                [$d, $meal] = $m["args"];
                $this->counts[$d][$meal] = max(0, $this->get($d, $meal) - 1);   // never below zero
                return "OK|" . $this->get($d, $meal) . "\n";
            case "COUNT":
                $d = $m["args"][0]; $out = [];
                foreach (MealProtocol::MEALS as $meal) $out[] = "$meal=" . $this->get($d, $meal);
                return "OK|" . implode(";", $out) . "\n";
        }
        return "ERR|unknown command\n";
    }
}
