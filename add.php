<?php
require 'connect.php';

$hotelName= '';
$price= '';
$cityId= '';
$errors=[];

if($_SERVER['REQUEST_METHOD']==='POST'){
	$hotelName= trim($_POST['hotel_name']??'');
	$price= (int) ($_POST['price']??'');
	$cityId= (int) ($_POST['city_id']??0);

	if($hotelName===''){
		$errors[]= "Please enter hotel name.";
	}
	if(!is_numeric($price) || $price<0){
		$errors[]= "Please enter a valid price.";
	}
	if(!is_numeric($cityId) || $cityId<=0 || $cityId>5){
		$errors[]= "Please enter valid Id.";
	}

	if(!$errors){
		$stmt= $pdo->prepare('INSERT INTO exam_hotels(hotel_name, price, city_id) VALUES(?,?,?)');
		$stmt->execute([$hotelName, $price, $cityId]);
		header('Location:index.php');
		exit();
	}
}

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
	<?php foreach ($errors as $error): ?>
		<p><?php echo htmlspecialchars($error); ?></p>
	<?php endforeach; ?>

	<form method="post" class="form-panel">
		<label>
			Hotel Name
			<input type="text" name="hotel_name" value="<?php echo htmlspecialchars($hotelName); ?>">
		</label>
		<label>
			Price
			<input type="number" name="price" value="<?php echo htmlspecialchars($price); ?>" min=0>
		</label>
		<label>
			City Id
			<input type="number" name= "city_id" value="<?php echo htmlspecialchars($cityId); ?>" min=1>
		</label>
		<button type="submit">Add hotel</button>
		

	</form>
</body>
</html>