<?php
// Path to the file where the visitor count is stored
$counter_file = "visitor_count.txt";
// Check if the file exists, and if not, create it and set the count to 0
if (! file_exists($counter_file)) {
file_put_contents ($counter_file, 0);
}
// Read the current count from the file
Web Technology Laboratory Manual Basics of HTML
CSE, AGMRCET – Varur 33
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
<style>
body {
font-family: Arial, sans-serif;
background-color: #f0f8ff;
display: flex;
flex-direction: column;
justify-content: center;
align-items: center;
height: 100vh;
margin: 0;
}
.container {
text-align: center;
background-color: #ffffff;
padding: 30px;
border-radius: 8px;
box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
}
h1 {
color: #333;
font-size: 2.5rem;
margin-bottom: 10px;
}
p {
font-size: 1.5rem;
color: #555;
}
.counter {
font-size: 3rem;
font-weight: bold;
Web Technology Laboratory Manual Basics of HTML
CSE, AGMRCET – Varur 34
color: #2e8b57;
}
</style>
</head>
<body>
<div class="container">
<h1>Welcome to Our Website!</h1>
<p>You are visitor number:</p>
<div class="counter"><?php echo $current_count; ?></div>
</div>
</body>
</html>