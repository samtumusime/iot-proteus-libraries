<?php

$conn = new mysqli(
"localhost",
"root",
"",
"security_db"
);

$latest =
$conn->query(
"SELECT * FROM intrusion_events
ORDER BY id DESC
LIMIT 1"
);

$row = $latest->fetch_assoc();

$history =
$conn->query(
"SELECT * FROM intrusion_events
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>QuadGuard Security Dashboard</title>

<meta http-equiv="refresh" content="3">

<style>

body{
margin:0;
padding:20px;
font-family:Arial;
background:#eef2f7;
}

h1{
text-align:center;
color:#333;
}

.container{
display:flex;
gap:20px;
margin-bottom:20px;
}

.card{
flex:1;
padding:25px;
border-radius:15px;
background:white;
box-shadow:0 4px 15px rgba(0,0,0,0.1);
text-align:center;
}

.distance{
font-size:45px;
font-weight:bold;
color:#2196F3;
}

.safe{
background:#4CAF50;
color:white;
}

.danger{
background:#f44336;
color:white;
}

table{
width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

th{
background:#2196F3;
color:white;
padding:12px;
}

td{
padding:10px;
text-align:center;
border-bottom:1px solid #ddd;
}

</style>

</head>

<body>

<h1>QuadGuard Security Monitoring System</h1>

<div class="container">

<div class="card">
<h3>Current Distance</h3>
<div class="distance">
<?php echo $row['distance']; ?> cm
</div>
</div>

<div class="card <?php echo ($row['event_status']=="INTRUSION") ? "danger":"safe"; ?>">

<h3>Current Status</h3>

<h2>
<?php echo $row['event_status']; ?>
</h2>

</div>

</div>

<table>

<tr>
<th>ID</th>
<th>Distance</th>
<th>Status</th>
<th>Timestamp</th>
</tr>

<?php

while($data=$history->fetch_assoc())
{

echo "

<tr>

<td>".$data['id']."</td>

<td>".$data['distance']." cm</td>

<td>".$data['event_status']."</td>

<td>".$data['timestamp']."</td>

</tr>

";

}

?>

</table>

</body>
</html>