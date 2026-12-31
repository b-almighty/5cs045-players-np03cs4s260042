<?php 
require 'connect.php';
try {
  $sql = "SELECT p.player_name,p.age,c.city_name
          FROM exam_players p 
          JOIN exam_cities c
          ON p.city_id=c.city_id;";
  $stmt=$pdo->prepare($sql);
  $stmt->execute();
  $students=$stmt->fetchAll();
  //echo"Running";
 
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}



?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Players</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<h1>Players</h1>
	<a href="add.php">Add Students</a>
	<table>
  <tr>
    <th>player_name</th>
    <th>age</th>
    <th>city_name</th>
  </tr>
  <?php foreach($students as $student):?>
  <tr>
    <td><?=htmlspecialchars($student['player_name'])?></td>
    <td><?=htmlspecialchars($student['age'])?></td>
    <td><?=htmlspecialchars($student['city_name'])?></td>
  </tr>
<?php endforeach; ?>
    
</table>


</body>
</html>