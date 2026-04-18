<?php

/** LOOPS */

// while
$i = 0;
while ($i <= 15){
    
    echo $i++;
}
 echo '<br>';

// do-while
$i = 0;
do {
    echo $i++;

} while ($i <= 15);

echo '<br>';
// for
for ($i = 0; $i < 15; $i++){
    echo $i;
}

 echo '<br>';
// foreach
$programmingLuanguages = ['php', 'java', 'c++', 'go', 'rust'];

foreach($programmingLuanguages as $key => $luanguage) {
    echo $key .': ' . $luanguage . '<br />';
}

