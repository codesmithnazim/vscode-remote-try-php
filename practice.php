<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DMC Maker</title>
    <style>
        * {
            margin: none;
            padding: 0px;
            box-sizing: border-box;
        }

        body {
            background-color: #e9ecef;
            font-family: Arial, sans-serif;
        }

        .form {
            width: 400px;
            box-sizing: border-box;
            background-color: white;
            border-radius: 16px;
            box-shadow: 0px 0px 10px grey;
            margin: 30px auto;
            padding: 22px 30px;

        }

        .form {
            display: flex;
            flex-direction: column;
            align-items: center;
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
    </style>
</head>

<body>
    <div class="">
        <div class="form">
            <h2>Student Result Form</h3>
                <form method="post">
                    <div class="formContributer">
                        <label for="stdName">Student Name </label>
                        <input type="text" name="stdName" id="stdName" require>
                    </div>
                    <div class="formContributer">
                        <label for="stdRollNo">Roll Number: </label>
                        <input type="number" name="stdRollNo" id="stdRollNo" require>
                    </div>
                    <div class="formContributer">
                        <label for="engMarks">English Marks: </label>
                        <input type="number" name="engMarks" id="engMarks" require min="0" max="100">
                    </div>
                    <div class="formContributer">
                        <label for="mathMarks">Mathematics Marks: </label>
                        <input type="number" name="mathMarks" id="mathMarks" require min="0" max="100">
                    </div>
                    <div class="formContributer">
                        <label for="computerMarks">Computer Marks: </label>
                        <input type="number" name="computerMarks" id="computerMarks" require min="0" max="100">
                    </div>
                    <div class="formContributer">
                        <label for="phsMarks">Physics Marks: </label>
                        <input type="number" name="phsMarks" id="phsMarks" require min="0" max="100">
                    </div>
                    <div class="formContributer">
                        <label for="chmMarks">Chemistry Marks: </label>
                        <input type="number" name="chmMarks" id="chmMarks" require min="0" max="100">
                    </div>
                    <div class="formContributer">
                        <input type="submit" name="calculate" id="calculate" value="Calculate Result">
                    </div>

                </form>
        </div>
    </div>
</body>

</html>