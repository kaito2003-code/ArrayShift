<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
      $colors = ["indigo", "blue" ,"green", "yellow"];
      $colors[] = "purple";
      
      array_shift($colors);
      print_r($colors);
    ?>
</body>
</html>