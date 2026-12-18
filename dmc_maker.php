<?php
$result = false;

if (isset($_POST["calculate"])) {
    $stdName = $_POST["stdName"];
    $stdRollNo = $_POST["stdRollNo"];

    $english = (int) $_POST["engMarks"];
    $math = (int) $_POST["mathMarks"];
    $computer = (int) $_POST["computerMarks"];
    $physics = (int) $_POST["phsMarks"];
    $chemistry = (int) $_POST["chmMarks"];

    $total = $english + $math + $computer + $physics + $chemistry;
    $totalMarks = 500;
    $percentage = ($total / $totalMarks) * 100;

    if (
        $english >= 33 &&
        $math >= 33 &&
        $computer >= 33 &&
        $physics >= 33 &&
        $chemistry >= 33
    ) {
        $status = "PASS";
    } else {
        $status = "FAIL";
    }

    $result = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMC Maker</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #e9ecef;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .form {
            width: 400px;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0 0 10px grey;
            margin: 30px auto;
            padding: 22px 30px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2 {
            color: #00008b;
            margin-bottom: 14px;
            text-align: center;
        }

        form {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        input {
            display: block;
            width: 100%;
            padding: 10px 8px;
            border-radius: 6px;
            outline: none;
            border: 1px solid gray;
        }

        input:focus {
            border: 2px solid black;
        }

        label {
            font-weight: 700;
        }

        .formContributer {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        #calculate {
            background-color: #00008b;
            color: white;
            font-size: medium;
            cursor: pointer;
        }

        #calculate:hover {
            background-color: blue;
        }

        .result-container {
            width: 550px;
            margin: 30px auto;
            padding: 25px;
            background: white;
            border: 2px solid #333;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }

        .student-info {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            font-size: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid black;
            padding: 12px;
            text-align: center;
        }

        th {
            background-color: lightblue;
        }

        .pass {
            color: green;
            font-weight: bold;
        }

        .fail {
            color: red;
            font-weight: bold;
        }

        .summary {
            margin-top: 20px;
            padding: 15px;
            background-color: #f1f5f9;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .summary p {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            margin: 8px 0;
        }
    </style>
</head>

<body>
    <div class="form">
        <h2>Student Result Form</h2>
        <form method="post">
            <div class="formContributer">
                <label for="stdName">Student Name</label>
                <input type="text" name="stdName" id="stdName" required>
            </div>
            <div class="formContributer">
                <label for="stdRollNo">Roll Number:</label>
                <input type="number" name="stdRollNo" id="stdRollNo" required>
            </div>
            <div class="formContributer">
                <label for="engMarks">English Marks:</label>
                <input type="number" name="engMarks" id="engMarks" required min="0" max="100">
            </div>
            <div class="formContributer">
                <label for="mathMarks">Mathematics Marks:</label>
                <input type="number" name="mathMarks" id="mathMarks" required min="0" max="100">
            </div>
            <div class="formContributer">
                <label for="computerMarks">Computer Marks:</label>
                <input type="number" name="computerMarks" id="computerMarks" required min="0" max="100">
            </div>
            <div class="formContributer">
                <label for="phsMarks">Physics Marks:</label>
                <input type="number" name="phsMarks" id="phsMarks" required min="0" max="100">
            </div>
            <div class="formContributer">
                <label for="chmMarks">Chemistry Marks:</label>
                <input type="number" name="chmMarks" id="chmMarks" required min="0" max="100">
            </div>
            <div class="formContributer">
                <input type="submit" name="calculate" id="calculate" value="Calculate Result">
            </div>
        </form>
    </div>
<!-- <?php  ?> -->
    <?php if ($result == true) { ?>
        <div class="result-container">
            <h2>STUDENT RESULT CARD</h2>

            <div class="student-info">
                <p><strong>Student Name:</strong> <?php echo $stdName; ?></p>
                <p><strong>Roll Number:</strong> <?php echo ($stdRollNo); ?></p>
            </div>

            <table>
                <tr>
                    <th>Subject</th>
                    <th>Obtained Marks</th>
                    <th>Total Marks</th>
                </tr>
                <tr>
                    <td>English</td>
                    <td><?php echo $english; ?></td>
                    <td>100</td>
                </tr>
                <tr>
                    <td>Mathematics</td>
                    <td><?php echo $math; ?></td>
                    <td>100</td>
                </tr>
                <tr>
                    <td>Computer</td>
                    <td><?php echo $computer; ?></td>
                    <td>100</td>
                </tr>
                <tr>
                    <td>Physics</td>
                    <td><?php echo $physics; ?></td>
                    <td>100</td>
                </tr>
                <tr>
                    <td>Chemistry</td>
                    <td><?php echo $chemistry; ?></td>
                    <td>100</td>
                </tr>
            </table>

            <div class="summary">
                <p><strong>Total Obtained Marks:</strong> <span><?php echo $total; ?></span></p>
                <p><strong>Total Maximum Marks:</strong> <span><?php echo $totalMarks; ?></span></p>
                <p><strong>Percentage:</strong> <span><?php echo number_format($percentage, 2); ?>%</span></p>
                <p>
                    <strong>Result Status:</strong>
                    <span class="<?php echo strtolower($status); ?>"><?php echo $status; ?></span>
                </p>
            </div>
        </div>
    <?php } ?>
</body>

</html>