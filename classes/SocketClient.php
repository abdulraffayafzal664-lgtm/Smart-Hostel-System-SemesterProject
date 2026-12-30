<?php
// SOCKET CLIENT: the website uses this to talk to socket_server.php over TCP.
require_once __DIR__ . "/MealProtocol.php";
class SocketClient {
    // Returns the server's reply line, or null if the server is not running (the website keeps working either way).
    public static function send(string $line, float $timeout = 1.0): ?string {
        $fp = @stream_socket_client("tcp://" . MealProtocol::host() . ":" . MealProtocol::port(), $errno, $errstr, $timeout);
        if (!$fp) return null;
        stream_set_timeout($fp, 1);
        fwrite($fp, rtrim($line, "\n") . "\n");
        $reply = fgets($fp);
        fclose($fp);
        return $reply === false ? null : trim($reply);
    }

    // Talks to the JAVA server (hostelsocket.Server, port 5000) using the class-lab format "choice:payload".
    //   1:date,meal  book    2:date,meal  cancel    3:date  count    4:  exit
    public static function request(int $choice, string $payload = "", float $timeout = 1.0): ?string {
        $fp = @stream_socket_client("tcp://" . MealProtocol::host() . ":" . MealProtocol::port(), $errno, $errstr, $timeout);
        if (!$fp) return null;                       // server not running: the website keeps working
        stream_set_timeout($fp, 1);
        fwrite($fp, $choice . ":" . $payload . "\n");
        $reply = fgets($fp);
        fwrite($fp, "4:\n");                          // polite exit, like the Exit option in the lab client
        fclose($fp);
        return $reply === false ? null : trim($reply);
    }
}
