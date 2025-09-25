<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo</title>
</head>

<style>
    body {
        display: grid;
        place-items: center;
        height: 100vh;
        margin: 0;
        font-family: sans-serif;
    }
</style>
<body>
    <?php 
            $book = "Flowers for Algernon";
            $read = true;
    ?>
    <h1>
        <?php
        if ($read) {
                $message = "You have read $book.";
            } else {
                $message = "You have not read $book.";
            }
            echo $message;
        ?>
    </h1>
</body>
</html>