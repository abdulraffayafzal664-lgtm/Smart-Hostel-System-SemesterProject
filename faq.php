<?php
require "config.php";
if (empty($_SESSION["uid"])) { header("Location: login.php"); exit; }
page_start("FAQs");
?>
<style>
.chatbox{display:flex;flex-direction:column;height:min(620px,calc(100vh - 180px));min-height:420px}
.chathead{display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--line);padding-bottom:12px;margin-bottom:12px}
.chathead div{display:flex;align-items:center;gap:10px}.botavatar{width:42px;height:42px;border-radius:50%;display:grid;place-items:center;background:var(--teal);color:#fff;font-size:1.2rem}
.chatlog{flex:1;min-height:220px;overflow-y:auto;padding:8px 4px;scroll-behavior:smooth}
.bubble{max-width:78%;margin:8px 0;padding:12px 14px;border-radius:15px;line-height:1.45}
.bubble.bot{background:#eef4f8;border-bottom-left-radius:4px;color:var(--navy)}
.bubble.user{background:var(--navy);color:#fff;border-bottom-right-radius:4px;margin-left:auto}
.bubble small{display:block;margin-top:7px;opacity:.72;font-size:.75rem}
.quick{display:flex;gap:8px;flex-wrap:wrap;margin:10px 0}
.quick button{width:auto;margin:0;padding:8px 12px;border-radius:99px;font-size:.82rem;background:#fff;color:var(--navy);border:1px solid var(--line);box-shadow:none}
.quick button:hover{background:#eef5fc;filter:none;transform:none}
.chatinput{display:flex;gap:8px;border-top:1px solid var(--line);padding-top:12px}
.chatinput input{margin:0}.chatinput button{width:auto;margin:0;padding:10px 18px}
</style>
<div class="box chatbox">
  <div class="chathead">
    <div><span class="botavatar">&#128172;</span><div><strong>Hostel Assistant</strong><br><small id="chatstatus">Checking connection...</small></div></div>
  </div>
  <div class="chatlog" id="chatlog"></div>
  <div class="quick" id="quick"></div>
  <form class="chatinput" id="chatform"><input id="chattext" placeholder="Type a question number or question..." autocomplete="off"><button type="submit">Send</button></form>
</div>
<script>
let total = 0, items = [];
const log = document.getElementById("chatlog"), quick = document.getElementById("quick"), statusEl = document.getElementById("chatstatus");
function esc(t) { const d = document.createElement("div"); d.textContent = t; return d.innerHTML; }
function bubble(text, who, source) {
  const div = document.createElement("div"); div.className = "bubble " + who;
  div.innerHTML = esc(text) + (source ? "<small>" + esc(source) + "</small>" : "");
  log.appendChild(div); log.scrollTop = log.scrollHeight;
}
async function show(n) {
  try {
    const d = await (await fetch("faq_data.php?n=" + n)).json();
    if (d.error) { bubble(d.error, "bot", "Local assistant"); return; }
    bubble(d.q, "user");
    bubble(d.a, "bot", d.source === "socket" ? "Java socket server" : "Saved copy");
  } catch (e) { bubble("Could not load this question.", "bot", "Local assistant"); }
}
async function start() {
  try {
    const d = await (await fetch("faq_data.php")).json();
    total = d.count;
    statusEl.textContent = d.source === "socket" ? "Online · Java socket" : "Online · saved answers";
    bubble("Hi! Choose a question below or type its number.", "bot", d.source === "socket" ? "Java socket server" : "Saved copy");
    for (let i = 1; i <= total; i++) {
      fetch("faq_data.php?n=" + i).then(r => r.json()).then(question => {
        const b = document.createElement("button"); b.type = "button";
        b.textContent = i + ". " + (question.q || "Question");
        b.title = b.textContent;
        b.addEventListener("click", () => show(i));
        quick.appendChild(b);
      }).catch(() => {});
    }
  } catch (e) { statusEl.textContent = "Saved answers"; bubble("Could not connect. Please try again.", "bot", "Local assistant"); }
}
document.getElementById("chatform").addEventListener("submit", ev => {
  ev.preventDefault();
  const input = document.getElementById("chattext"), value = input.value.trim();
  if (!value) return;
  input.value = "";
  bubble(value, "user");
  const n = parseInt(value, 10);
  if (n >= 1 && n <= total) show(n);
  else bubble("Please type a question number from 1 to " + total + ", or choose a number below.", "bot", "Local assistant");
});
start();
</script>
<?php page_end(); ?>
