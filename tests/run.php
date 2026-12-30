<?php
// UNIT TESTS. Run in the browser:  http://localhost/smart_hostel/tests/run.php
// or in Command Prompt:            php tests/run.php
date_default_timezone_set("Asia/Karachi");
require __DIR__ . "/../classes/UserFactory.php";
require __DIR__ . "/../classes/Validator.php";
require __DIR__ . "/../classes/MealRules.php";
require __DIR__ . "/../classes/MealProtocol.php";
require __DIR__ . "/../classes/MealCounter.php";
require __DIR__ . "/../classes/FaqBot.php";

$cli = PHP_SAPI === "cli"; $nl = $cli ? "\n" : "<br>";
if (!$cli) echo "<pre style='font:15px Consolas,monospace'>";
$pass = 0; $fail = 0;
function ok($cond, $name) { global $pass, $fail, $nl; if ($cond) { $pass++; echo "  PASS  $name$nl"; } else { $fail++; echo "  FAIL  $name$nl"; } }
function same($expected, $actual, $name) { ok($expected === $actual, $name . ($expected === $actual ? "" : "  (expected " . var_export($expected, true) . ", got " . var_export($actual, true) . ")")); }
function group($t) { global $nl; echo "$nl$t$nl"; }

group("Validator");
ok(Validator::name("Ali Khan"), "valid name accepted");
ok(!Validator::name("Al1"), "name with digit rejected");
ok(Validator::age("20"), "age 20 accepted");
ok(!Validator::age("15") && !Validator::age("61") && !Validator::age("2a"), "age out of range or with letters rejected");
ok(Validator::email("ali@test.com") && !Validator::email("abc"), "email format checked");
ok(Validator::phone("03001234567") && !Validator::phone("0300abc4567") && !Validator::phone("0300"), "phone digits and length checked");
ok(Validator::password("Test@1234"), "strong password accepted");
ok(!Validator::password("1234") && !Validator::password("testtest1!") && !Validator::password("TESTTEST1!"), "weak passwords rejected");
ok(Validator::regNo("2026-CS-001") && !Validator::regNo("ab"), "registration number checked");
ok(Validator::roomNumber("A-101") && !Validator::roomNumber("A 101"), "room number checked");
ok(Validator::capacity("4") && !Validator::capacity("0") && !Validator::capacity("7"), "capacity 1 to 6");

group("MealRules (cut-off)");
$deadline = MealRules::deadline("2026-11-03", "08:00:00", 12);
same(strtotime("2026-11-02 20:00:00"), $deadline, "breakfast 08:00 with 12h cut-off closes the evening before at 20:00");
ok(MealRules::isOpen($deadline, strtotime("2026-11-02 19:59:59")), "open one second before the deadline");
ok(!MealRules::isOpen($deadline, strtotime("2026-11-02 20:00:00")), "closed at the deadline");
ok(!MealRules::isOpen($deadline, strtotime("2026-11-03 07:00:00")), "closed after the deadline");

group("UserFactory (Factory pattern)");
ok(UserFactory::create(["role" => "Student"]) instanceof Student, "Student role gives a Student object");
ok(UserFactory::create(["role" => "Warden"]) instanceof Warden, "Warden role gives a Warden object");
ok(UserFactory::create(["role" => "MessStaff"]) instanceof MessStaff, "MessStaff role gives a MessStaff object");
ok(UserFactory::create(["role" => "Student"]) instanceof User, "all roles inherit from User");
same("warden_rooms.php", UserFactory::create(["role" => "Warden"])->dashboard(), "Warden dashboard page");
try { UserFactory::create(["role" => "Hacker"]); ok(false, "unknown role throws an error"); }
catch (InvalidArgumentException $e) { ok(true, "unknown role throws an error"); }

group("MealProtocol (socket messages)");
same("BOOK|2026-11-03|Lunch\n", MealProtocol::encode("BOOK", ["2026-11-03", "Lunch"]), "encode builds one line");
same(["cmd" => "BOOK", "args" => ["2026-11-03", "Lunch"]], MealProtocol::decode("BOOK|2026-11-03|Lunch\n"), "decode reads a BOOK line");
same(["cmd" => "PING", "args" => []], MealProtocol::decode("ping"), "command is case-insensitive");
same(null, MealProtocol::decode("HACK|1"), "unknown command rejected");
same(null, MealProtocol::decode("BOOK|2026-11-03"), "missing argument rejected");
same(null, MealProtocol::decode("BOOK|2026-13-45|Lunch"), "impossible date rejected");
same(null, MealProtocol::decode("BOOK|2026-11-03|Pizza"), "unknown meal rejected");
same(null, MealProtocol::decode(""), "empty line rejected");
same(["cmd" => "FAQ_LIST", "args" => ["Student"]], MealProtocol::decode("FAQ_LIST|Student"), "decode accepts a role FAQ-list request");
same(["cmd" => "FAQ", "args" => ["Student", "How do I book a meal?"]], MealProtocol::decode("FAQ|Student|" . base64_encode("How do I book a meal?")), "decode reads a base64 FAQ question");
same(null, MealProtocol::decode("FAQ|Hacker|" . base64_encode("How do I book a meal?")), "FAQ request rejects unknown roles");
same(null, MealProtocol::decode("FAQ|Student|not-base64!"), "FAQ request rejects invalid base64");
same(null, MealProtocol::decode("FAQ|Student|" . base64_encode(str_repeat("a", 501))), "FAQ request enforces the question length limit");
same(null, MealProtocol::decode("FAQ|Student|" . base64_encode(str_repeat("é", 501))), "FAQ question length is measured in UTF-8 characters");

group("FaqBot (fixed server-side answers)");
$studentFaqs = FaqBot::items("Student");
ok(count($studentFaqs) > 0, "saved questions are available to a valid role");
ok(count(FaqBot::items("Student")) > count(FaqBot::items("MessStaff")), "FAQ questions are role-specific");
ok(str_contains(FaqBot::answer("Student", "how do I book a meal"), "Open Meals"), "FAQ matches questions regardless of letter case and punctuation");
ok(str_contains(FaqBot::answer("Student", "reserve a meal"), "Open Meals"), "FAQ recognizes a saved question alias");
ok(str_contains(FaqBot::answer("Student", "unrecognized question"), "suggested questions"), "FAQ gives a useful response when no saved answer matches");
same([], FaqBot::items("Hacker"), "unknown roles do not receive FAQ items");

group("MealCounter (what the socket server runs)");
$c = new MealCounter();
same("OK|PONG\n", $c->apply(MealProtocol::decode("PING")), "PING answers PONG");
same("OK|1\n", $c->apply(MealProtocol::decode("BOOK|2026-11-03|Lunch")), "first booking gives 1");
same("OK|2\n", $c->apply(MealProtocol::decode("BOOK|2026-11-03|Lunch")), "second booking gives 2");
same("OK|1\n", $c->apply(MealProtocol::decode("CANCEL|2026-11-03|Lunch")), "cancel lowers the count");
same("OK|0\n", $c->apply(MealProtocol::decode("CANCEL|2026-11-03|Dinner")), "count never goes below 0");
same("OK|Breakfast=0;Lunch=1;Dinner=0\n", $c->apply(MealProtocol::decode("COUNT|2026-11-03")), "COUNT lists all meals");
$c2 = new MealCounter(); $c2->load([["meal_date" => "2026-11-04", "meal_type" => "Dinner", "n" => 5]]);
same(5, $c2->get("2026-11-04", "Dinner"), "counts can be loaded from the database");

echo "$nl--------------------$nl$pass passed, $fail failed$nl";
if (!$cli) echo "</pre>";
exit($fail ? 1 : 0);
