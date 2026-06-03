<?php

$conn = new mysqli(
"localhost",
"root",
"",
"security_db"
);

if($conn->connect_error)
{
die("Connection Failed");
}

$distance=$_POST['distance'];
$status=$_POST['event_status'];

$sql="
INSERT INTO intrusion_events
(distance,event_status)
VALUES
('$distance','$status')
";

if($conn->query($sql))
{
echo "Success";
}
else
{
echo "Error";
}

$conn->close();

?>