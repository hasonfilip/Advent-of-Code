<?php

for ($numbers = []; $number = trim(fgets(STDIN));)
	$numbers[] = $number;

$counts = array_count_values($numbers);

$multiply_first_three = fn($arr) => array_product(array_slice(array_keys($arr), 0, 3));

arsort($counts);
echo 'Part 1: ', $multiply_first_three($counts), PHP_EOL;

asort($counts);
echo 'Part 2: ', $multiply_first_three($counts), PHP_EOL;
