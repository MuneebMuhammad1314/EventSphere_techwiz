<?php
session_start();
include "conn.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $event_id = (int)($_POST['event_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $comments = trim($_POST['comments'] ?? '');

    
    if($event_id <= 0 || $rating < 1 || $rating > 5) {
        $_SESSION['feedback_msg'] = "Invalid feedback submission.";
        header("Location: my_event_passes.php");
        exit;
    }

    
    $stmt = $conn->prepare("SELECT feedback_id FROM feedback WHERE event_id=? AND student_id=?");
    $stmt->bind_param("ii", $event_id, $uid);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res && $res->num_rows > 0){
        $_SESSION['feedback_msg'] = "You have already submitted feedback for this event.";
        header("Location: my_pass.php");
        exit;
    }
    $stmt->close();

    
    $stmt = $conn->prepare("INSERT INTO feedback (event_id, student_id, rating, comments) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $event_id, $uid, $rating, $comments);
    if($stmt->execute()){
        $_SESSION['feedback_msg'] = "Thank you! Your feedback has been submitted.";
    } else {
        $_SESSION['feedback_msg'] = "Something went wrong. Please try again.";
    }
    $stmt->close();

    header("Location: my_pass.php");
    exit;
}
?>
