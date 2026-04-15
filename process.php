<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $team1 = $_POST['team1'];
    $team2 = $_POST['team2'];
    $winner = $_POST['winner'];

    echo "<h2>Prediction Submitted</h2>";
    echo "<p>$team1 vs $team2</p>";
    echo "<p>Predicted Winner: $winner</p>";
}
?>