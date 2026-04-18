<?php

// // ARRAYS
// $programmingLanguages = ['PHP', 'JAVA', 'PYTHON'];

// echo '<pre>';
// print_r($programmingLanguages);
// echo '</pre>';

// echo count($programmingLanguages);

// array_push($programmingLanguages, 'C++', 'C', 'Go');


// echo '<pre>';
// print_r($programmingLanguages);
// echo '</pre>';

// echo count($programmingLanguages);



// // ARRAY ASSOCIATIVE

// $programmingLanguages = [
//     'php' => '8.0',
//     'python' => '3.9'
// ];

// $newLanguage = 'go';

// $programmingLanguages[$newLanguage] = '1.15';

// echo '<pre>';
// print_r($programmingLanguages);
// echo '</pre>';


// MULTI_DIMENSIONAL ARRAY

$programmingLanguages = [
    'PHP' =>[
        'creator' => 'Resmus Lerdorf',
        'extension' => 'php',
        'website' => 'www.php.net',
        'isOperaSource' => true,
        'version' =>[
            ['version' => 8, 'releaseDate' => 'Nov 26, 2020'],
            ['version' => 7.4, 'releaseDate' =>'Nov 28, 2019'],
        ],
    ],

    'python' =>[
        'creator' => 'Guido Van Rossum',
        'extension' => 'py',
        'website' => 'www.python.org',
        'isOperaSource' => true,
        'version' =>[
            ['version' => 3.9, 'releaseDate' => 'Oct 5, 2020'],
            ['version' => 3.8, 'releaseDate' =>'Oct 14, 2019'],
        ],
    ],
];

echo '<pre>';
print_r($programmingLanguages);
echo '</pre>';

echo $programmingLanguages['PHP']['version'][0]['releaseDate'];

