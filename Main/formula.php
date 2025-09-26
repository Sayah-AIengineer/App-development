<?php
$result = "";
if ($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $a = $_POST['a'];
        $b = $_POST['b'];
        $c = $_POST['c'];

        $discriminant = $b*$b - 4*$a*$c;


        if ($a == 0) {
            echo "This is not a quadratic equation. X cannot be equal 0";
        }
        elseif ($discriminant > 0){
            $x1 = (-$b + sqrt($discriminant))/(2*$a);
            $x2 = (-$b - sqrt($discriminant))/(2*$a);
            echo "<p>
            Two real root : <br> 
            x1 = $x1<br>
            x2 =$x2;
            </p>";
        }
        elseif ($discriminant == 0) {
            $x = -$b / (2*$a);
            echo "<p>One real root:
            x=$x</p>";
        }
        else{
            $realNum = -$b / (2*$a);
            $imaginaryNum = sqrt(-$discriminant) / (2*$a);
            echo "<p>Complex roots:<br> 
            X<sub>1</sub> = $realNum + {$imaginaryNum}i <br>
            X<sub>2</sub> = $realNum - {$imaginaryNum}i </p>";
        }
    }    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quadratic Formula</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Miniver&family=Poppins:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<link rel="icon" type="image/jpeg" href="img2.jpeg">
</head>
<body>
    <div class="cont">
        <form action="formula.php" method="post" class="inner-cont">
             <h1> Quadratic Equation Solver</h1>
            <div class="semi-cont">
                    <h2>Input value</h2>
                    
                <div class="input-bx1">
                    <input type="number" min="1" max="100" step="1" placeholder="a">
                </div>
                <div class="input-bx2">
                    <input type="number" min="1" max="100" step="1" placeholder="b">
                </div>
                <div class="input-bx3">
                    <input type="number" min="1" max="100" step="1" placeholder="c">
                </div>
                <div class="btn">  <button class="btn1" type="reset">Clear</button>
                <button class="btn2" type="submit">Solve</button></div>
            </div>
            </div>
    <?php if (!empty($result)): ?>
    <div class="result">
        <?php echo $result; ?>
    </div>
    <?php endif; ?>
        </form>
    
</body>
</html>