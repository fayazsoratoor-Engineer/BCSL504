>$php
$counter_file="vistor.txt"
if (!file_exists($counter_file)){
    file_put_contents($counter_file,0);
}

$current_count=(int)file_get_contents($counter_file);
$current_count++;
file_put_contents($counter_file,$current_count)
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h1>Welcome to Our Website !</h1>
        <p>You are Visitor number</p>
        <div class="counter"><?Php echo $current_count:?</div>
    </div>
</body>
</html>