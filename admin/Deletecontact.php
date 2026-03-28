<?php
include "config.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: contactus.php');
    exit;
}

$id = (int) $_GET['id'];
$stmt = $con->prepare("DELETE FROM feedbackTable WHERE msgID = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header('Location: contactus.php');
} else {
    echo "Error deleting record: " . $con->error;
}
$stmt->close();
?>
