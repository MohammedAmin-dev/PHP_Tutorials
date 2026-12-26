<?php

$info = [
['name' => 'Abebe',
'age' => 21,
'department' => 'IT'],
['name' => 'Kebede',
'age' => 20,
'department' => 'Computer Science']
];
$info[1]['country'] = 'Eth';//add in the last
$info[0]['age'] = 40;//Modify

print_r($info);
//const ARRAY = array(1,2,3);
print("\n");
print_r(1);
//object
echo '<br>';
class hey{
public $name = 'abebe';
public $age = 21;
}
$n = new hey();
echo $n -> name;
echo '<br>';
//object with method
class sayHello{
public $name = 'Mohammedamin';
public function hey($name){
return 'Hello '.$name;
}
}
$na = new sayHello();
echo $na -> hey('Mohammed');
?>