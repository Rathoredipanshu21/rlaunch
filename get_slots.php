<?php
include('config/db.php');
header('Content-Type: application/json');

$date = $_GET['date'];
$booked_query = $conn->query("SELECT booking_time FROM salon_bookings WHERE booking_date = '$date'");
$booked_slots = [];
while($row = $booked_query->fetch_assoc()) {
    $booked_slots[] = substr($row['booking_time'], 0, 5);
}

$start = strtotime('10:00');
$end = strtotime('20:00');
$all_slots = [];

for($i = $start; $i <= $end; $i = $i + 1800) {
    $time = date('H:i', $i);
    $status = in_array($time, $booked_slots) ? 'booked' : 'available';
    $all_slots[] = ['time' => $time, 'status' => $status];
}

echo json_encode($all_slots);