<?php
require __DIR__ .    '/connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') { 

    $festivalName = $_POST['festivalName'];
    $days = $_POST['days'];
    $festival_ID = $_POST['userID'];
    $city_ID = $_POST['rating'];

    // Insert movie
    $query = "INSERT INTO movies (movieName, days)
            VALUES (:festivalName, :days)";

    $stmt = $pdo->prepare($query);

    $stmt->execute([
        ':festivalName' => $festivalName,
        ':days' => $days
    ]);

    // Get the newly generated festival ID
    $festivalID = $pdo->lastInsertId();

    // Insert rating
    $query = "INSERT INTO ratings (city_ID, festival_ID, days)
            VALUES (:city_ID, :festival_ID, :days)";

    $stmt = $pdo->prepare($query);

    $stmt->execute([
        ':city_ID' => $city_ID,
        ':festival_ID' => $festival_ID,
        ':days' => $days
    ]);



    header("Location: index.php");
    exit();
}
$sql = "SELECT
            festival.festival_ID,
            festival.festivalName,
            city.city_ID,
            days.days,
        FROM festivalName
        LEFT JOIN days
        ON festival.festival_ID = city_ID.festival_ID
        ORDER BY festival.festival_ID";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$movies = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Exam</title>
</head>
<body>
	<h1>Festival</h1>
	<h2>Enter Festival Details:</h2>
	<form method="POST">
        <label>Festival Name:</label>
        <input type="text" name="festivalname" >

        <label>Genre:</label>
        <input type="text" name="festival_ID" >

        <label>User ID:</label>
        <input type="number" name="city_ID" >

        <label>Rating:</label>
        <input type="number" name="days"
            min="1" max="10" >

        <button type="submit" name="addfestival">Add Festival</button>
    </form>


       <h2>Festival List</h2>

    <table border="1">
        <tr>
            <th>Festival ID</th>
            <th>Festival Name</th>
            <th>City ID</th>
            <th>Days</th>

        </tr>

        <?php foreach ($festival as $festival) { ?>
            <tr>
                <td><?= htmlspecialchars($festival['festival_ID']) ?></td>
                <td><?= htmlspecialchars($festival['festivalName']) ?></td>
                <td><?= htmlspecialchars($festival['city_ID']) ?></td>
                <td><?= htmlspecialchars($festival['days']) ?></td>
            </tr>
        <?php } ?>

</body>
</html>