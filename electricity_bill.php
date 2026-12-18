<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        body {
            background-color: #f4f7f6;
            font-family: Arial, sans-serif;
            padding: 30px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #12354b;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .gender input {
            width: auto;
            margin-right: 5px;
        }
        .gender label.inline {
            display: inline-block;
            font-weight: normal;
            margin-right: 15px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #12354b;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #1a4b6a;
        }
        .result {
            background-color: #e8f5e9;
            border-left: 5px solid #2e7d32;
            padding: 15px;
            margin-top: 20px;
            border-radius: 6px;
            color: #1b5e20;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Electricity Bill calculator</h1>
        <form action="" method="post">
            <label>Customer Name</label>
            <input type="text" name="name" required>

            <label>Customer ID</label>
            <input type="number" name="customer_id" required>

            <label>Unit consumed</label>
            <input type="number" name="unit_consumed" required>

            

            <button type="submit" name="register">Calculate</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {
            $name       = htmlspecialchars($_POST["name"] ?? "");
            $customer_id     = htmlspecialchars($_POST["customer_id"] ?? "");
            $unit_consumed      = htmlspecialchars($_POST["unit_consumed"] ?? "");
            $first = 100;
            $next = $unit_consumed - $first;
            $firstprice = 100*10;
            $remaining = $next;
            $remaining *=15;

            echo "<div class='result'>";
            echo "<h2>Total Bill </h2>";
            echo "<strong>Customer Name:</strong> $name <br>";
            echo "<strong>Customer ID:</strong> $customer_id <br>";
            echo "<strong>unit_consumed:</strong> $unit_consumed <br>";
            echo"<hr>";
            echo" <h1> Bill Calculation</h1>" ;
            echo" <br>";
            
            echo" First Unit $first:  $firstprice" ;
            echo"<br>";
            echo" Next $next unit :  $remaining";
            echo"<br>";
            echo"<hr>";
                
            
            
            if ($unit_consumed <=100){
                echo " First 100 Unit Bill is :";
                $first *=10;
                echo $first;
                
            }
            elseif( $unit_consumed <=200) {
                 echo " First 100 Unit Bill is :";
                $first *=10;
                echo $first;
                echo "<br>";
                echo" Next $next unit :  $remaining";
                echo"<br>";



                echo" Total Bill is :";
                $total = $firstprice + $remaining;
                echo "$total";
            }
            else{
                 echo " First 100 Unit Bill is :";
                $first *=10;
                echo $first;
                echo "<br>";
                echo" Next $next unit :  $remaining";
                echo"<br>";
                echo" Above 200 : ($unit_consumed - 200 = $)" ;
                echo"<hr>";
                



                echo" Total Bill is :";
                $total = (100*10) + (100*15) + ($unit_consumed -200) *20 ;
                echo "$total";
                echo "<h1> High Consumption Rate</h1>";

            }
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>