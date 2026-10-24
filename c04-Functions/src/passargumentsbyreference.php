<?php
    $cost = 20.00;
    $tax = 0.05;
    function calculateCost(&$cost, $tax)
    {
        // Modify the $cost variable
        $cost = $cost + ($cost * $tax);
        // Perform some random change to the $tax variable.
        $tax += 4;
    }
    calculateCost($cost,$tax);
    echo "Tax is: ". $tax*100 . "<br />";
    echo "Cost is: $". $cost."<br />";
