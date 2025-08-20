<?php
    $student = 1;
    // John 0
    // Mark 1
    // James 2
    // May 3
    switch ($student) {
        case 0:
            echo "Business: 98%<br>";
            echo "Math: 90%<br>";
            echo "English: 80%<br>";
            break;
        case 1:
            echo "Business: 85%";
            echo "Math: 88%";
            echo "English: 92%";
            break;
        case 2:
            echo "Business: 75%";
            echo "Math: 80%";
            echo "English: 78%";
            break;
        case 3:
            echo "Business: 90%";
            echo "Math: 95%";
            echo "English: 89%";
            break;
        default:
            echo "No student found.";
    }

?>