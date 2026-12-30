<?php
require "config.php";
if (empty($_SESSION["uid"])) { header("Location: login.php"); exit; }
$role = $_SESSION["role"];

$common = [
  ["What are the password rules?", "At least 8 characters with an uppercase letter, a lowercase letter, a digit and a special character."],
  ["I forgot my password. What do I do?", "A password reset page is not built yet. Please ask the hostel warden for help."],
  ["How do I log out?", "Press the Log out button at the bottom of the left menu."],
];
$byRole = [
 "Student" => [
  ["How do I book a meal?", "Open Meals, choose a date (up to 7 days ahead) and press Book next to the meal. You can book only before the cut-off time."],
  ["Why does a meal say Closed?", "The cut-off time has passed. Bookings and cancellations close a few hours before each meal."],
  ["What does Time left mean?", "It counts down live to the cut-off time of that meal, so you know how long you have to book or cancel."],
  ["How do I cancel a meal?", "On the Meals page press Cancel next to a booked meal, before its cut-off time."],
  ["How is my bill calculated?", "Booked meals in the month multiplied by the rate of each meal. See the Bill page and pick a month."],
  ["How do I send a complaint?", "Open Complaints, choose a category, describe the problem (10 to 500 characters) and submit. The status updates when the warden works on it."],
  ["Why do I not see my room?", "The warden allocates rooms. Until that happens My room shows that no room is allocated."],
 ],
 "Warden" => [
  ["How do I add a room?", "On the Rooms page fill in the room number and capacity (1 to 6) and press Add room."],
  ["How do I allocate a room to a student?", "On the Students page choose a room from the list next to the student and press Allocate. Full rooms cannot be chosen."],
  ["Why can I not delete a room?", "A room with students in it cannot be deleted. Remove the students from it first."],
  ["How do I change meal rates or cut-off times?", "Open Meal settings, change the rate or the cut-off hours of a meal and press Save."],
  ["How do I update a complaint?", "Open Complaints, choose Pending, In Progress or Resolved in the list and press Update."],
  ["How do I get a monthly report?", "Open Reports, choose the month and press Show. Use Export CSV to download it."],
 ],
 "MessStaff" => [
  ["Where do I see how many meals to cook?", "Meal count shows the booked meals for today and tomorrow. Live count shows the same numbers updating automatically."],
  ["Live count says the socket server is OFF.", "The live numbers come from socket_server.php. Start it in Command Prompt and keep that window open."],
  ["Do cancelled meals count?", "No. Only meals that are still booked are counted."],
 ],
];
$items = array_merge($byRole[$role] ?? [], $common);
page_start("FAQs");
?>
<style>
.faq summary{cursor:pointer;font-weight:700;color:var(--navy);padding:14px 4px;list-style:none;display:flex;justify-content:space-between;gap:12px}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";font-size:1.4rem;line-height:1;color:var(--amber);transition:transform .2s}
.faq details[open] summary::after{transform:rotate(45deg)}
.faq details{border-bottom:1px solid var(--line)}
.faq details p{margin:0 0 16px;padding:0 4px;color:var(--muted)}
</style>
<div class="box faq"><h2>Frequently asked questions</h2>
  <input class="search" id="faqSearch" placeholder="Search questions...">
  <?php foreach ($items as [$q, $a]): ?>
    <details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
  <?php endforeach; ?>
  <p id="faqNone" style="display:none">No question matches your search.</p>
</div>
<script>
document.getElementById("faqSearch").addEventListener("input", function () {
  const q = this.value.toLowerCase(); let shown = 0;
  document.querySelectorAll(".faq details").forEach(d => {
    const hit = d.textContent.toLowerCase().includes(q); d.style.display = hit ? "" : "none"; if (hit) shown++;
  });
  document.getElementById("faqNone").style.display = shown ? "none" : "";
});
</script>
<?php page_end(); ?>
