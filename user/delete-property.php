<?php
require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$property_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($property_id <= 0) {
    header('Location: my-properties.php');
    exit;
}

// Check if user owns this property and delete it
$result = $conn->query("DELETE FROM properties WHERE id = $property_id AND user_id = $user_id");

if ($result && $conn->affected_rows > 0) {
    header('Location: my-properties.php?success=Property deleted successfully');
} else {
    header('Location: my-properties.php?error=Could not delete property');
}
exit;
?>
