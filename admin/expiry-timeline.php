<?php 
include "../db.php";
include "sidebar.php";

$today    = date('Y-m-d');
$tomorrow = date('Y-m-d', strtotime('+1 day'));
$weekEnd  = date('Y-m-d', strtotime('+7 days'));

$baseSql = "FROM food_items WHERE 1";

/* COUNTS */
$safeCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) c FROM food_items WHERE expiry_date > DATE_ADD('$today', INTERVAL 7 DAY)"
))['c'];

$warningCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) c FROM food_items WHERE expiry_date >= '$today' AND expiry_date <= DATE_ADD('$today', INTERVAL 7 DAY)"
))['c'];

$expiredCount = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT COUNT(*) c FROM food_items WHERE expiry_date < '$today'"
))['c'];

$total = max(($safeCount+$warningCount+$expiredCount),1);

$safePct = round($safeCount/$total*100);
$warningPct = round($warningCount/$total*100);
$expiredPct = round($expiredCount/$total*100);
?>

<!DOCTYPE html>
<html>
<head>
<title>Expiry Timeline</title>
<link rel="stylesheet" href="../assets/style.css">

<style>

/* ✅ FIXED PAGE ALIGNMENT */
body{
  margin:0;
  overflow-x:hidden;
}

.main-content{
  margin-left:250px; /* 🔥 FIX: pushes content away from sidebar */
  padding:25px;
  width:calc(100% - 250px);
  box-sizing:border-box;
}

/* PAGE HEAD */
.page-title{
  font-size:26px;
  font-weight:700;
  margin-bottom:4px
}
.page-sub{
  font-size:14px;
  color:#6b7280;
  margin-bottom:22px
}

/* HEALTH BOX */
.health-box{
  background:#fff;
  padding:24px;
  border-radius:16px;
  box-shadow:0 10px 25px rgba(0,0,0,.08);
  max-width:900px;
  margin:20px auto
}

.stats-row{
  display:flex;
  justify-content:space-between;
  margin-bottom:18px;
  text-align:center
}
.stat{
  flex:1
}
.stat span{
  display:block;
  font-size:26px;
  margin-top:4px
}
.safe-t{color:#22c55e}
.warn-t{color:#f59e0b}
.exp-t{color:#ef4444}

/* PROGRESS */
.progress-bar{
  display:flex;
  height:34px;
  border-radius:999px;
  overflow:hidden;
  background:#e5e7eb
}
.progress-bar div{
  width:0;
  color:#fff;
  font-weight:600;
  display:flex;
  align-items:center;
  justify-content:center;
  transition:width 1.6s ease
}
.safe{background:#22c55e}
.warning{background:#f59e0b}
.expired{background:#ef4444}

/* TIMELINE */
.timeline-container{
  display:flex;
  gap:24px;
  justify-content:center;
  flex-wrap:wrap;
  margin-top:35px
}

.timeline-card{
  background:#fff;
  padding:22px;
  border-radius:14px;
  width:280px;
  box-shadow:0 8px 20px rgba(0,0,0,.1);
  transition:.25s ease
}
.timeline-card:hover{
  transform:translateY(-6px);
  box-shadow:0 14px 30px rgba(0,0,0,.15)
}

.timeline-card h3{
  font-size:16px;
  margin-bottom:10px
}

.timeline-card ul{padding-left:18px}

.timeline-card li{
  margin-bottom:6px
}

.timeline-card a{
  text-decoration:none;
  color:#2563eb;
  font-weight:600
}
.timeline-card a:hover{text-decoration:underline}

.empty{
  color:#9ca3af;
  font-style:italic
}
</style>
</head>

<body>

<div class="main-content">

<h2 class="page-title">⏳ Expiry Timeline</h2>
<p class="page-sub">Monitor food freshness and take action before expiry</p>

<div class="health-box">
<h3>🥗 Food Health Status</h3>

<div class="stats-row">
  <div class="stat safe-t">Safe <span data-count="<?= $safeCount ?>">0</span></div>
  <div class="stat warn-t">Warning <span data-count="<?= $warningCount ?>">0</span></div>
  <div class="stat exp-t">Expired <span data-count="<?= $expiredCount ?>">0</span></div>
</div>

<div class="progress-bar">
  <div class="safe" data-width="<?= $safePct ?>">🟢 <?= $safePct ?>%</div>
  <div class="warning" data-width="<?= $warningPct ?>">🟠 <?= $warningPct ?>%</div>
  <div class="expired" data-width="<?= $expiredPct ?>">🔴 <?= $expiredPct ?>%</div>
</div>
</div>

<div class="timeline-container">

<!-- TODAY -->
<div class="timeline-card">
<h3>📌 Expiring Today</h3>
<ul>
<?php
$r=mysqli_query($conn,"SELECT food_name $baseSql AND expiry_date='$today'");
if(mysqli_num_rows($r)==0) echo "<li class='empty'>No items</li>";
while($row=mysqli_fetch_assoc($r))
echo "<li><a href='inventory.php?highlight={$row['food_name']}'>".$row['food_name']."</a></li>";
?>
</ul>
</div>

<!-- TOMORROW -->
<div class="timeline-card">
<h3>⏰ Expiring Tomorrow</h3>
<ul>
<?php
$r=mysqli_query($conn,"SELECT food_name $baseSql AND expiry_date='$tomorrow'");
if(mysqli_num_rows($r)==0) echo "<li class='empty'>No items</li>";
while($row=mysqli_fetch_assoc($r))
echo "<li><a href='inventory.php?highlight={$row['food_name']}'>".$row['food_name']."</a></li>";
?>
</ul>
</div>

<!-- WEEK -->
<div class="timeline-card">
<h3>📅 Expiring This Week</h3>
<ul>
<?php
$r=mysqli_query($conn,"SELECT food_name $baseSql AND expiry_date>'$tomorrow' AND expiry_date<='$weekEnd'");
if(mysqli_num_rows($r)==0) echo "<li class='empty'>No items</li>";
while($row=mysqli_fetch_assoc($r))
echo "<li><a href='inventory.php?highlight={$row['food_name']}'>".$row['food_name']."</a></li>";
?>
</ul>
</div>

</div>
</div>

<script src="../assets/sidebar.js"></script>

<script>
window.onload=()=>{
 document.querySelectorAll(".progress-bar div")
   .forEach(b=>b.style.width=b.dataset.width+"%");
 document.querySelectorAll("[data-count]")
   .forEach(el=>{
     let t=+el.dataset.count,c=0,s=Math.max(1,Math.ceil(t/30));
     let i=setInterval(()=>{
       c+=s;
       if(c>=t){el.textContent=t;clearInterval(i)}
       else el.textContent=c
     },30);
   });
}
</script>

</body>
</html>