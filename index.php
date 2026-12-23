
<?php

require 'connect.php';

?>

<!DOCTYPE html>
<html>
<head>
<title>Page Title</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Exam Movies</h1>
<p>Exam</p>

<form>
  <label for="fname">Title</label><br>
  <input type="text" id="fname" name="fname"><br>

  <label for="rating">Rating</label>

 <select name="rating" id="rating">
  <option value="1">1</option>
  <option value="2">2</option>
  <option value="3">3</option>
  <option value="4">4</option>
  <option value="5">5</option>
</select>
  
</form>

<button type="button">Click Me!</button>

</body>
</html>



