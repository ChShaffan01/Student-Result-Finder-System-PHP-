

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
<title>Title</title>
</head>
<body>


    <div class="container-fluid">
    <div style="margin-top: 40px;">
    <h1 style="text-align: center; color: #6A33D3; margin: 0; padding: 0;">Find Student</h1>
    <div style="background: #fff; padding: 30px; border-radius: 10px; box-shadow: 6px 6px 10px 0px #6A33D3; max-width: 500px ; margin: auto;" >
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
    <div class="form-group">
    <input class="form-control" type="text" placeholder="Enter Student Name" name="first">
    </div>
  


    <?php

$student_Name = $_POST['first'];
 $students = array("ahmad", "sara", "ali", "hassan", "fawad");
 $students_Marks = array("10", "70", "20", "60", "80");
$marks;

for($i = 0; $i < count($students); $i++){
    if($student_Name == $students[$i]){
        $marks = $students_Marks[$i];
        if($marks >= 50){
            echo "<h3> Welcome " . $student_Name . ", You have passed the exam. </h3>";
            break;
        }
        else{
            echo "<h3> Sorry " . $student_Name . ", You have failed the exam. </h3>";
        }
    }

}

?>
    <div class="form-group">
    <button class="btn btn-success btn-lg" type="submit" name="submit">Find</button>
    </div>
    </form>
    </div>
    </div>
    </div>



<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></scr>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
</body>
</html>


