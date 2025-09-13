<?php
// delete_event.php
session_start();
include "conn.php";

// Agar admin login check karna ho to yahan condition lagao
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     header("Location: login.php");
//     exit;
// }

if (isset($_GET['id'])) {
    $event_id = intval($_GET['id']);

    // Event ka image path nikaalna
    $stmt = $conn->prepare("SELECT image FROM events WHERE event_id = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $stmt->bind_result($image);
    $stmt->fetch();
    $stmt->close();

    $delete = $conn->prepare("DELETE FROM events WHERE event_id = ?");
    $delete->bind_param("i", $event_id);

    if ($delete->execute()) {

        if (!empty($image) && file_exists("uploads/events/" . $image)) {
            unlink("uploads/events/" . $image);
        }

        header("Location: expired_events.php?msg=Event deleted successfully");
        exit;
    } else {
        echo "❌ Error: Event could not be deleted.";
    }
} else {
    echo "❌ Invalid request.";
}
?>
