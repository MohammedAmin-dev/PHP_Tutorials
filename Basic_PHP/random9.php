<?php
//Basic array Function
//array map - value changing
$names = ['abebe','sara'];
$n = array_map('strtoupper',$names);
print_r($n);
echo '<br>';
foreach($names as $name){
echo $name."<br>";#small why
}
$nums = [1,2,3,4,5];
$number = array_map(function($n){
return $n * 2;
},$nums);
print_r($number);
//muktidimesional data
$users = [
    ["name" => "abel"],
    ["name" => "sara"]
];

$names = array_map(function ($user) {
    return strtoupper($user["name"]);
}, $users);


$randomNumbers = [10, 23, 45 ,67, 43 , 67, 78 ,98 ,100, 45, 30];
$evenNumbers = array_filter($randomNumbers,function($n){
return $n%2 === 0;
});
print_r($evenNumbers);

$students = [
['name' => 'abebe', 'age' => 21],
['name' => 'sara', 'age' => 10]
];
$adults = array_filter($students,function($s){
return $s['age'] > 18;
});
echo "<br>";
print_r($adults);

?>