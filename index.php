<?php
$style = "style.css";
$data = file_get_contents("https://emo.lv/weather-api/forecast/?city=cesis,latvia");
$weatherData = json_decode($data, true);





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>weatherApp</title>
</head>
<body>
    <header class="navbar">
        <p>VTDT Sky</p>
</header>
    <div class="container">
    
    <p>Pilsēta: <?php echo $weatherData['city']['name']; ?></p>
    <p>Videjie gradi: <?php echo $weatherData['list']['0']['temp']['day']?></p>



</div>


</body>
</html>