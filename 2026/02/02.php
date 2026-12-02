<?php
define("ORDER", "roygbv");
define("ORDER_LEN", strlen(ORDER));

$program = str_split(trim(fgets(STDIN)));

function find_distance($program)
{
	$result = $current = 0;
	foreach ($program as $step) {
		$next = strpos(ORDER, $step);
		$result += ($next - $current + ORDER_LEN - 1) % ORDER_LEN + 1;
		$current = $next;
	}
	return $result;
}

function rearrange($program)
{
	$counts = array_count_values($program);
	$colors = array_intersect(
		str_split(ORDER[0] . strrev(substr(ORDER, 1))),
		array_keys($counts)
	);
	return array_merge(...array_map(fn($c) => array_fill(0, $counts[$c], $c), $colors));
}

echo 'Part 1: ', find_distance($program), PHP_EOL;
echo 'Part 2: ', find_distance(rearrange($program)), PHP_EOL;
