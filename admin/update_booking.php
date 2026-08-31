<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}
include "../config/db.php";

$id = $_GET['id'];
$status = $_GET['status'];

$stmt = $conn->prepare("UPDATE bookings SET status=? WHERE booking_id=?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    echo "<script>alert('Booking updated!'); window.location='admin_dashboard.php';</script>";
} else {
    echo "<script>alert('Error updating booking.');</script>";
}
?>
