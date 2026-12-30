<?php
// JSON endpoint: asks the socket server for today's and tomorrow's counts.
require "config.php"; require_role("MessStaff");
require_once __DIR__ . "/classes/SocketClient.php";
header("Content-Type: application/json");
$days = [];
foreach ([date("Y-m-d"), date("Y-m-d", strtotime("+1 day"))] as $d) {
    $r = SocketClient::request(3, $d);
    if ($r === null) { echo json_encode(["server" => false]); exit; }
    $c = array_fill_keys(MEALS, 0);
    $q = $conn->prepare("SELECT meal_type, COUNT(*) n FROM meal_bookings WHERE meal_date = ? AND status = 'Booked' GROUP BY meal_type");
    $q->bind_param("s", $d); $q->execute();
    foreach ($q->get_result() as $row) $c[$row["meal_type"]] = (int)$row["n"];
    $days[$d] = $c;
}
echo json_encode(["server" => true, "days" => $days]);
