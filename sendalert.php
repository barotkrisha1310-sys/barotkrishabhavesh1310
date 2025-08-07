<?php
// send_alert.php — fake alert handler

// This is where you'd send SMS, email, or store in DB
// Example: Log the alert to file (or database in real case)
file_put_contents("alerts.log", "SOS Alert triggered at " . date("Y-m-d H:i:s") . "\n", FILE_APPEND);

echo "SOS alert handled successfully.";
?>
