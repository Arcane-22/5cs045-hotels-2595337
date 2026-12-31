<?php
require 'connect.php';

$stmt= $pdo->query('SELECT h.*, c.city_name FROM exam_hotels h INNER JOIN exam_cities c ON h.city_id= c.city_id');
$hotels= $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Hotel App</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header class="site-header">
		<a href="index.php">Hotels</a>
		<nav class="navbar">
			<a href="add.php">Add hotels</a>
		</nav>
		<a href="index.php">Login</a>
	</header>
	
	<h1>Hotels</h1>
	<?php require 'add.php'; ?>
	<?php if(!$hotels): ?>
		<p>No records found.</p>
	<?php endif; ?>
	<table>
		<thead>
			<tr>
				<th>hotel_name</th>
				<th>price</th>
				<th>city_name</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach($hotels as $hotel): ?>
				<tr>
					<td><?php echo htmlspecialchars($hotel["hotel_name"]); ?></td>
					<td><?php echo htmlspecialchars($hotel["price"]); ?></td>
					<td><?php echo htmlspecialchars($hotel["city_name"]); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>

</body>
</html>