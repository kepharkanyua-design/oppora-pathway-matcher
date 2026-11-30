<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/helpers.php';

$expected = ['A'=>12,'A-'=>11,'B+'=>10,'B'=>9,'B-'=>8,'C+'=>7,'C'=>6,'C-'=>5,'D+'=>4,'D'=>3,'D-'=>2,'E'=>1];
foreach ($expected as $grade=>$points) {
    if (grade_points($grade) !== $points) throw new RuntimeException("Unexpected grade points for {$grade}");
}
if (grade_points('Z') !== null) throw new RuntimeException('Invalid grade should return null.');
if (count(csv_tags('technology, business; education')) !== 3) throw new RuntimeException('Tag parser smoke test failed.');
if (count(grade_order()) !== 12) throw new RuntimeException('Grade order smoke test failed.');
if (verification_status(null) !== 'unverified') throw new RuntimeException('Missing verification date should be unverified.');
if (verification_status('2000-01-01') !== 'stale') throw new RuntimeException('Old verification date should be stale.');
if (verification_status(date('Y-m-d')) !== 'recent') throw new RuntimeException('Current verification date should be recent.');
echo "Oppora PHP smoke tests passed.\n";
