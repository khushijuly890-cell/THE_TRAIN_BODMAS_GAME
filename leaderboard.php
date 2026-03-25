<?php
$conn = new mysqli("localhost","root","","bodmas_game");
$result = $conn->query("SELECT * FROM leaderboard ORDER BY score DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Leaderboard</title>

<style>
body { text-align:center; font-family:Arial; }
table { margin:auto; border-collapse:collapse; }
th,td { border:1px solid black; padding:10px; }
th { background:#ddd; }
</style>

</head>
<body>

<h1>🏆 LEADERBOARD</h1>

<table>
<tr>
<th>Name</th>
<th>Level</th>
<th>Score</th>
<th>Time</th>
<th>Penalties</th>
<th>Date</th>
</tr>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
        <td>".$row['name']."</td>
        <td>".$row['level']."</td>
        <td>".$row['score']."</td>
        <td>".$row['time_taken']."</td>
        <td>".$row['penalties']."</td>
        <td>".$row['date_time']."</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No data yet</td></tr>";
}?>

</table>

</body>
</html>