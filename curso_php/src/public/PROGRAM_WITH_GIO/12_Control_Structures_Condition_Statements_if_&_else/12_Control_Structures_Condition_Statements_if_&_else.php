<?php

/*Control Structures (if / else / elseif / else if) */

$score = 5;
if ($score >= 90){
    echo 'A';
} elseif($score >= 80) {
    echo 'B';
} elseif($score >=70) {
    echo 'C';
} elseif($score >=60) {
    echo 'D';
} else{
    echo 'F';
}
