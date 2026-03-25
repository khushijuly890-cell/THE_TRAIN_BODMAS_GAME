<?php

$conn = new mysqli("localhost","root","","bodmas_game");

// Only run when data is sent
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name = $_POST['name'] ?? '';
    $level = $_POST['level'] ?? '';
    $score = $_POST['score'] ?? 0;
    $time = $_POST['time'] ?? 0;
    $penalties = $_POST['penalties'] ?? 0;

    $sql = "INSERT INTO leaderboard 
    (name, level, score, time_taken, penalties, date_time)
    VALUES 
    ('$name','$level','$score','$time','$penalties',NOW())";

    if($conn->query($sql)){
        echo "Saved";
    } else {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>