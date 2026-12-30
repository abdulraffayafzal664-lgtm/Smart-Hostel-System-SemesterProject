<?php
// SOCKET CLIENT: the website uses this to talk to hostel_socket_service.php over TCP.
require_once __DIR__ . "/MealProtocol.php";
class SocketClient {
    // Returns the server's reply line, or null if the server is not running (the website keeps working either way).
    public static function send(string $line, float $timeout = 1.0): ?string {
        $fp = @stream_socket_client("tcp://" . MealProtocol::HOST . ":" . MealProtocol::PORT, $errno, $errstr, $timeout);
        if (!$fp) return null;
        stream_set_timeout($fp, 1);
        fwrite($fp, rtrim($line, "\n") . "\n");
        $reply = fgets($fp);
        fclose($fp);
        return $reply === false ? null : trim($reply);
    }
}
