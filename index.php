<?php
function displayStudentCard($name, $business, $math, $english) {
    $total = $business + $math + $english;
    $average = $total / 3;
    echo '
    <div class="card mb-3" style="width: 18rem;">
        <div class="card-body">
            <h5 class="card-title">' . $name . '</h5>
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item">Business: <span class="badge bg-primary">' . $business . '</span></li>
                <li class="list-group-item">Math: <span class="badge bg-success">' . $math . '</span></li>
                <li class="list-group-item">English: <span class="badge bg-warning">' . $english . '</span></li>
            </ul>
            <p class="card-text"><strong>Total:</strong> <span class="badge bg-info">' . $total . '</span></p>
            <p class="card-text"><strong>Average:</strong> <span class="badge bg-secondary">' . round($average, 2) . '</span></p>
        </div>
    </div>
    ';
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>
    <!-- <h1>Student Grades</h1> -->
     displayStudentCard("John", 98, 90, 80);
    displayStudentCard("Mark", 85, 88, 92);
    displayStudentCard("James", 75, 80, 78);
    displayStudentCard("May", 90, 95, 89);
    <div class="card" style="width: 18rem;">
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>

</html>