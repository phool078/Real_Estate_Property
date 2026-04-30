<?php
// This is a placeholder for roommate messaging functionality
// In a production app, this would store messages in a database table

require_once '../includes/db.php';

if (!$logged_in) {
    header('Location: ../login.php');
    exit;
}

// Placeholder for message sending
header('Location: ../roommate-finder.php?success=Message sent successfully');
exit;
?>
