<?php
// JSON endpoint: asks the socket server for today's and tomorrow's counts.
require "config.php"; require_role("MessStaff");
require_once __DIR__ . "/classes/SocketClient.php";
header("Content-Type: application/json");
$days = [];
foreach ([date("Y-m-d"), date("Y-m-d", strtotime("+1 day"))] as $d) {
    $r = SocketClient::send(MealProtocol::encode("COUNT", [$d]));
    if ($r === null || strpos($r, "OK|") !== 0) { echo json_encode(["server" => false]); exit; }
    $c = [];
    foreach (explode(";", substr($r, 3)) as $pair) { [$k, $v] = explode("=", $pair); $c[$k] = (int)$v; }
    $days[$d] = $c;
}
echo json_encode(["server" => true, "days" => $days]);
