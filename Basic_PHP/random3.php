<?php
#mutudimesional arrays in array
$students = [
[
'id' => 1001,
'name' => 'Abebe',
'age' => 21
],
[
'id' => 1002,
'name' => 'Kebede',
'age' => 20
]
];
echo '<pre>';
var_dump($students);
echo '</pre>';
echo '<br>';
print_r($students['0']['age']);
print("\n");//new line
echo gettype(1);//to get datatype or u caan use var_dump