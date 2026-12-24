<?php

function calculateSalary($basic)
{

    $hra = $basic * 0.20;

    $da = $basic * 0.10;

    $pf = $basic * 0.12;

    $gross = $basic + $hra + $da;

    $net = $gross - $pf;

    return [

        "basic" => $basic,
        "hra" => $hra,
        "da" => $da,
        "pf" => $pf,
        "gross" => $gross,
        "net" => $net

    ];

}

$salary = calculateSalary(25000);

echo "<h2>Employee Salary Details</h2>";

echo "Basic Salary: " . $salary["basic"] . "<br>";

echo "HRA: " . $salary["hra"] . "<br>";

echo "DA: " . $salary["da"] . "<br>";

echo "PF: " . $salary["pf"] . "<br>";

echo "Gross Salary: " . $salary["gross"] . "<br>";

echo "Net Salary: " . $salary["net"] . "<br>";

?>