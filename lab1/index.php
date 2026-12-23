<?php
// Path to the file where the visitor count is stored
$counter_file = "visitor_count.txt";
// Check if the file exists, and if not, create it and set the count to 0
if (! file_exists($counter_file)) {
file_put_contents ($counter_file, 0);
}
// Read the current count from the file

$current_count = (int)file_get_contents($counter_file);
// Increment the visitor count
$current_count++;
// Save the updated count back to the file
file_put_contents ($counter_file, $current_count);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Visitor Counter</title>


</head>
<body>
<div class="container">
<h1>Welcome to Our Website!</h1>
<p>You are visitor number:</p>
<div class="counter"><?php echo $current_count; ?></div>
</div>
</body>
</html>