<?php
require "config.php"; require_role("MessStaff");
page_start("Live count");
?>
<div class="box"><h2>Live meal count (socket server)</h2>
<p>This page asks the socket server for the counts every 3 seconds. Status: <strong id="status">connecting...</strong></p></div>
<div id="days"></div>
<script>
async function load() {
  const status = document.getElementById("status"), box = document.getElementById("days");
  try {
    const d = await (await fetch("mess_live_data.php")).json();
    if (!d.server) { status.textContent = "socket server is OFF (start php hostel_socket_service.php)"; status.style.color = "#b3261e"; return; }
    status.textContent = "connected"; status.style.color = "#1e7a46";
    box.innerHTML = Object.entries(d.days).map(([date, c]) =>
      '<div class="box"><h2>' + date + '</h2><table><tr><th>Meal</th><th>Booked</th></tr>' +
      Object.entries(c).map(([m, n]) => '<tr><td>' + m + '</td><td><span class="big" style="font-size:1.3rem">' + n + '</span></td></tr>').join("") +
      '</table></div>').join("");
  } catch (e) { status.textContent = "error talking to the page"; }
}
load(); setInterval(load, 3000);
</script>
<?php page_end(); ?>
