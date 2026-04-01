<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>ICT Equipments & Lab Inventory</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="center">
<h1>ICT Equipments & Lab Inventory</h1>
<p style="text-align: center;">made by only charlie camero</p>

<?php 
$available = $pdo->query("SELECT COUNT(*) FROM equipment WHERE status='Available'")->fetchColumn();
$inuse = $pdo->query("SELECT COUNT(*) FROM equipment WHERE status='Checked Out'")->fetchColumn();
$total = $pdo->query("SELECT COUNT(*) FROM equipment")->fetchColumn();
?>
<div class="stats" id="stats">
<span><?php echo $total; ?> Total</span>
<span id="available"><?php echo $available; ?> Available</span>
<span id="inuse"><?php echo $inuse; ?> In Use</span>
</div>

<div class="buttons">
<button onclick="show('ict')" class="active">ICT Equipments (<?php echo $pdo->query("SELECT COUNT(*) FROM equipment WHERE category='ICT'")->fetchColumn(); ?>)</button>
<button onclick="show('lab')">Lab Equipments (<?php echo $pdo->query("SELECT COUNT(*) FROM equipment WHERE category='Lab'")->fetchColumn(); ?>)</button>
<button onclick="report()">Report Problem</button>
</div>

<!-- ICT -->
<div id="ict" class="list show">
<div class="equip-list">
<?php 
$result = $pdo->query("SELECT * FROM equipment WHERE category='ICT' ORDER BY name");
while($row = $result->fetch()):
?>
<div class="box" data-id="<?php echo $row['id']; ?>">
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['location']; ?></p>
<button onclick="use(<?php echo $row['id']; ?>)">
<?php echo $row['status']=='Checked Out' ? 'In Use' : 'Use Now'; ?>
</button>
<div class="status <?php echo $row['status']=='Available' ? 'ok' : ($row['status']=='Faulty' ? 'error' : 'busy'); ?>">
<?php echo $row['status']; ?>
</div>
</div>
<?php endwhile; ?>
</div>
</div>

<!-- LAB -->
<div id="lab" class="list">
<div class="equip-list">
<?php 
$result = $pdo->query("SELECT * FROM equipment WHERE category='Lab' ORDER BY name");
while($row = $result->fetch()):
?>
<div class="box" data-id="<?php echo $row['id']; ?>">
<h3><?php echo $row['name']; ?></h3>
<p><?php echo $row['location']; ?></p>
<button onclick="use(<?php echo $row['id']; ?>)">
<?php echo $row['status']=='Checked Out' ? 'In Use' : 'Use Now'; ?>
</button>
<div class="status <?php echo $row['status']=='Available' ? 'ok' : ($row['status']=='Faulty' ? 'error' : 'busy'); ?>">
<?php echo $row['status']; ?>
</div>
</div>
<?php endwhile; ?>
</div>
</div>

<!-- REPORT WITH REAL EQUIPMENT LIST -->
<div id="reportbox" class="reportbox">
<div class="report">
<span onclick="closeReport()">X</span>
<h3>Report Problem</h3>
<form>
<select id="equipSelect">
<option value="">Choose equipment...</option>
<?php 
$result = $pdo->query("SELECT id, name FROM equipment ORDER BY name");
while($row = $result->fetch()):
echo '<option value="'.$row['id'].'">'.$row['name'].'</option>';
endwhile;
?>
</select>
<textarea id="problemText" placeholder="Write problem here"></textarea>
<button type="button" onclick="sendReport()">Send Report</button>
</form>
</div>
</div>

</div>

<script>
let using = [];

function use(id) {
  let box = document.querySelector('[data-id="'+id+'"]');
  let btn = box.querySelector('button');
  let status = box.querySelector('.status');
  
  if(using.includes(id)) {
    // Change back to Available
    using = using.filter(x => x != id);
    btn.innerHTML = 'Use Now';
    status.innerHTML = 'Available';
    status.className = 'status ok';
    updateStats(-1, +1); // inuse -1, available +1
  } else {
    // Change to In Use
    using.push(id);
    btn.innerHTML = 'In Use';
    status.innerHTML = 'Checked Out';
    status.className = 'status busy';
    updateStats(+1, -1); // inuse +1, available -1
  }
}

function updateStats(changeInuse, changeAvailable) {
  let inuse = parseInt(document.getElementById('inuse').innerHTML) + changeInuse;
  let available = parseInt(document.getElementById('available').innerHTML) + changeAvailable;
  
  document.getElementById('inuse').innerHTML = inuse + ' In Use';
  document.getElementById('available').innerHTML = available + ' Available';
}

function show(type) {
  document.getElementById('ict').className = 'list';
  document.getElementById('lab').className = 'list';
  document.querySelectorAll('.buttons button')[0].className = '';
  document.querySelectorAll('.buttons button')[1].className = '';
  document.getElementById(type).className = 'list show';
  event.target.className = 'active';
}

function report() {
  document.getElementById('reportbox').style.display = 'block';
  document.getElementById('equipSelect').focus();
}

function closeReport() {
  document.getElementById('reportbox').style.display = 'none';
}

function sendReport() {
  let equip = document.getElementById('equipSelect').value;
  let problem = document.getElementById('problemText').value;
  
  if(equip == '' || problem == '') {
    alert('Please choose equipment and write problem');
    return;
  }
  
  alert('Report sent for equipment ID: ' + equip + '\nProblem: ' + problem);
  closeReport();
  document.getElementById('problemText').value = '';
  document.getElementById('equipSelect').value = '';
}
</script>

</body>
</html>