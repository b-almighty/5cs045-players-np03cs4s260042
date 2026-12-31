<?php
require 'connect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
	$player_name=$_POST['player_name'];
	$age=$_POST['age'];
	$city_id=$_POST['city_id'];
try {
  $sql = "INSERT INTO exam_players (player_name, age, city_id)
  VALUES (:player_name,:age,:city_id);";
  $stmt=$pdo->prepare($sql);
  $stmt->execute(['player_name'=>$player_name,'age'=>$age,'city_id'=>$city_id]);

  //echo "New record created successfully";
  header('Location: index.php');
  exit();
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}
}


?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Add Students</title>
</head>
<body>
	<h1>Add Students</h1>
	<form action="add.php" method="post">
  <label for="player_name">Player name:</label><br>
  <input type="text" id="player_name" name="player_name"><br><br>

  <label for="age">Player Age:</label><br>
  <input type="number" id="age" name="age"><br><br>

  <label for="city_id">City ID(1-5):</label><br>
  <input type="city_id" id="city_id" name="city_id"><br><br>

  <input type="submit" value="Add">
</form> 

</body>
</html>