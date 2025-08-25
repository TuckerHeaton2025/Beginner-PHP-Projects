
<!--

__   __                 _ _  __        _       
\ \ / /__  _   _ _ __  | (_)/ _| ___  (_)_ __    _ __ ___   ___  _ __ | |_| |__  ___           
 \ V / _ \| | | | '__| | | | |_ / _ \ | | '_ \  | '_ ` _ \ / _ \| '_ \| __| '_ \/ __|    
  | | (_) | |_| | |    | | |  _|  __/ | | | | | | | | | | | (_) | | | | |_| | | \__ \ 
  |_|\___/ \__,_|_|    |_|_|_|  \___| |_|_| |_| |_| |_| |_|\___/|_| |_|\__|_| |_|___/    
      
    This is a fun, beginner-friendly project meant to demonstrate 
    the use of fundamental concepts such as conditionals and for loops!

    If your confused the comments should help 😁

-->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <style>
            
            /* if your into CSS Design try making this cleaner! 🧽 */
        
            body{
                font-family: Arial, Helvetica, sans-serif;
                text-align: center;
            }

            h1{
                text-align: center;
            }

            h3{
                margin: 0px;
            }

            h2{
                font-size: 3em;
            }

            #num_label
            {
                margin-top: 10px;
                font-size: 1.5em;
                width: 80px;
            }

            #label{
                font-size: 1.3em;
            }
            
            #submit{
                margin: 10px;
                font-size: 1.6em;
            }
        </style>

        <title>Your life in Circles!</title>
    </head>
    <body>
        <h1>Your life in circles</h1>
        <hr>
        <br>
        <form action="life_in_months.php" method="get">
            <label id="label">Enter your age</label>
            <br>
            <input type="number" name="age" id="num_label" min="0" max="200">
            <br>
            <input type="submit" id="submit">
        </form>
    </body>
</html>

<?php
    $age = $_GET["age"];
    $months = $age * 12;
    $months_left = (73 - $age) * 12;

    echo "<br><h3>⭕ = 1 month<br><br>";
    echo "You have been alive for {$months} months<br><br>";
     
    if($age == 0)
    {
        echo "Congrats on being born 👶!";
    }

    // The count variable lets us create a clean square for our ⭕'s to go in.

    $count = 0;

    for($i = 1; $i <= $months; $i++)
    {
        echo "⭕";
        $count++;

        // When the length is 35 we add a new line and reset the count.

        if($count == 35)
        {
            echo "<br>";
            $count = 0;
        }


    }

    echo "</h3>";
    // Stops it from applying to all text.


    if($age > 73)
    {
        // Adding it as an h2 element allows us to easily control its style
        echo "<br><br><h2>Wow you cheated death!🥇</h2>";
    }
    elseif($age == 73)
    {
        echo "<br><br><h2>You dont have much time left ⚰️</h2>";
    }
    else
    {
        echo "<br><br><h3>This is how many months you have left 
        according<br> to the average lifespan of 73 years<br><br>";

        echo "{$months_left} months<br><br>";

        $count = 0;

        for($i = 1; $i <= $months_left; $i++)
        {
            echo "⭕";
            $count++;

            if($count == 35)
            {
            echo "<br>";
            $count = 0;
            }
        }

        echo "</h3>";
    }

?>