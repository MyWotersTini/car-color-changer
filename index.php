<?php
include 'db.php';

$positions = get_circle_position($connection);

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Car Color Switcher</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Car Color Switcher</h1>
  <div id="image-container">
    <img id="car-image" src="images/car-black.webp" alt="Black car" class="car-image visible">
  </div>
  <div class="buttons">
    <button class="black" onclick="changeColor('black')">Чёрный</button>
    <button class="white" onclick="changeColor('white')">Белый</button>
    <button class="red" onclick="changeColor('red')">Красный</button>
    <button class="blue" onclick="changeColor('blue')">Синий</button>
  </div>

  <!-- Array
  <div id="container">
    <div id="circle" style="left: <?php //echo $positions['left_coord'] ?>px; top: <?php //echo $positions['top_coord'] ?>px;" draggable="true"></div>
  </div> -->

  <script src="script.js" defer></script>
</body>
</html>