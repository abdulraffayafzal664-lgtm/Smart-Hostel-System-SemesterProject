<?php
// Gives the FAQ page its numbers and answers. It asks the Java socket server first (commands 5 and 6);
// if the server is not running it falls back to the local copy in classes/FaqData.php.
require "config.php";
require_once __DIR__ . "/classes/SocketClient.php";
require_once __DIR__ . "/classes/FaqData.php";
header("Content-Type: application/json");
if (empty($_SESSION["uid"])) { http_response_code(403); echo json_encode(["error" => "Please log in"]); exit; }
$role = $_SESSION["role"];

if (isset($_GET["n"])) {                                    // one question and its answer
    $n = (int)$_GET["n"];
    $r = SocketClient::request(6, "$role,$n");
    if ($r !== null && strpos($r, "OK|") === 0) {
        $parts = explode("~", substr($r, 3), 2);
        echo json_encode(["source" => "socket", "q" => $parts[0], "a" => $parts[1] ?? ""]); exit;
    }
    $items = FaqData::items($role);
    if ($n < 1 || $n > count($items)) { echo json_encode(["error" => "No such question"]); exit; }
    echo json_encode(["source" => "local", "q" => $items[$n - 1][0], "a" => $items[$n - 1][1]]); exit;
}

$r = SocketClient::request(5, $role);                       // how many questions
if ($r !== null && strpos($r, "OK|") === 0) { echo json_encode(["source" => "socket", "count" => (int)substr($r, 3)]); exit; }
echo json_encode(["source" => "local", "count" => count(FaqData::items($role))]);
