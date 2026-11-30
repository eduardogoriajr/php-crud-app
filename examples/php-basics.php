<?php
// PHP basics practice notes (originally Feb6.php): variables, operators, switch, if/else, foreach.
// Run it on its own:  php examples/php-basics.php

$age = 16;
var_dump($age);
$name = "string or name needs quote";
var_dump($name);
$height = 5.1;
var_dump($height);
echo "<br>";
echo "his height is: ";
var_dump($height);
echo "<br>";
echo "youre suppose to use a variable like this $age <br>";
echo 'youre suppose to use a "variable" like this '.$age.' <br>';
echo 'period is what you need to use "multiple quote" like above';
echo "<br>";
echo 'This is how you use multiple variable, my age is '.$age.' and my height is '.$height.' <br>';
echo "<br>";
echo $age ."is my age<br>";
echo "my age is" .$age. "<br>";
echo "<br>";
echo "jambo<br>";
echo "<i><b>hotdog</b></i>";
echo "<br><br><br><br>";
echo "Now its time for operators<br>";
//arithmetic operators
$x = 5;
$y = 76;
$total = $x - $y;

echo $x - $y;
echo "the total of the problem is ".$total. "<br>";
echo "the operators are +, -, /, * for multiplication and ** for exponent<br>";
echo "<hr>";
$favorite_subject = 'CSS';

switch(strtolower($favorite_subject)){
case 'programming';
		echo "weh?";
		break;
case 'css':
		echo "edi wow";
	break;
default;
		echo "none<br>";
}
echo "if else code<br>";
if (100 > 28) { #true && true, || false or true aslong as theres one true its true, xor only wants one
	echo "true1";
}else if (12 == '12'){
	echo "true2";
}
else{
	echo "false";
}
echo "loop<br>";
$grade_level = 12;
$tracks = 'TechVoc';
if ($grade_level == 11) {
	if ($tracks == 'Acads') {
		echo "I had past eduaction";}
	else if ($tracks == 'TechVoc') {
		echo "Im on the 11tvl track";	# code...
		}	# code...
	}
else if ($grade_level == 12) {
	if ($tracks == 'Acads') {
		echo "Im now grade 12";	# code...
	}else if ($tracks == 'TechVoc') {
		echo "Im on the 12 tvl track";
		# code...
	}
else{
	echo "false";
	}	
}
//foreach loop
$cars = array("BMW","Toyota","Ford","Oyota");

foreach ($cars as $print_cars) {
	echo $print_cars."<br>";
}
?>