<?php
// Our own tiny text protocol for the socket server. One request = one line, fields separated by "|".
//   PING                      -> OK|PONG
//   BOOK|2026-11-03|Lunch     -> OK|<new count>
//   CANCEL|2026-11-03|Lunch   -> OK|<new count>
//   COUNT|2026-11-03          -> OK|Breakfast=2;Lunch=1;Dinner=0
//   FAQ_LIST|Student          -> OK|FAQ_LIST|<base64 JSON>
//   FAQ|Student|<base64 text> -> OK|FAQ|<base64 answer>
class MealProtocol {
    const HOST = "127.0.0.1";
    const PORT = 5000;
    const MEALS = ["Breakfast", "Lunch", "Dinner"];

    public static function host(): string {
        $host = getenv("SOCKET_HOST");
        return $host === false || $host === "" ? self::HOST : $host;
    }

    public static function port(): int {
        $port = getenv("SOCKET_PORT");
        if ($port === false || $port === "") return self::PORT;
        if (!ctype_digit($port) || (int)$port < 1 || (int)$port > 65535) {
            throw new InvalidArgumentException("SOCKET_PORT must be between 1 and 65535.");
        }
        return (int)$port;
    }

    public static function encode(string $cmd, array $args = []): string {
        return implode("|", array_merge([$cmd], $args)) . "\n";
    }

    // Returns ["cmd" => ..., "args" => [...]] or null when the line is not a valid request.
    public static function decode(string $line): ?array {
        $line = trim($line);
        if ($line === "") return null;
        $parts = explode("|", $line);
        $cmd = strtoupper(array_shift($parts));
        $needs = ["PING" => 0, "BOOK" => 2, "CANCEL" => 2, "COUNT" => 1, "FAQ_LIST" => 1, "FAQ" => 2];
        if (!isset($needs[$cmd]) || count($parts) !== $needs[$cmd]) return null;
        if (($cmd === "BOOK" || $cmd === "CANCEL") && (!self::validDate($parts[0]) || !in_array($parts[1], self::MEALS, true))) return null;
        if ($cmd === "COUNT" && !self::validDate($parts[0])) return null;
        if (($cmd === "FAQ" || $cmd === "FAQ_LIST") && !in_array($parts[0], ["Student", "Warden", "MessStaff"], true)) return null;
        if ($cmd === "FAQ") {
            $question = base64_decode($parts[1], true);
            if ($question === false || trim($question) === "" || mb_strlen($question, "UTF-8") > 500) return null;
            $parts[1] = $question;
        }
        return ["cmd" => $cmd, "args" => $parts];
    }

    public static function validDate(string $d): bool {
        return preg_match("/^\d{4}-\d{2}-\d{2}$/", $d) === 1 && checkdate((int)substr($d, 5, 2), (int)substr($d, 8, 2), (int)substr($d, 0, 4));
    }
}
