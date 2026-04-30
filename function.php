<?php

function averageOvertimePay($employees) {
    $total = 0;
    $count = 0;

    foreach ($employees as $emp) {
        $ot = array_sum($emp['overtime_logs']);
        $total += $ot * ($emp['wage'] * 1.5);
        $count++;
    }

    return $count ? $total / $count : 0;
}

function totalOvertime($employees) {
    $sum = 0;

    foreach ($employees as $emp) {
        $sum += array_sum($emp['overtime_logs']) * ($emp['wage'] * 1.5);
    }

    return $sum;
}

function mostOvertime($employees) {
    $max = 0;
    $name = "None";

    foreach ($employees as $emp) {
        $ot = array_sum($emp['overtime_logs']);
        if ($ot > $max) {
            $max = $ot;
            $name = $emp['name'];
        }
    }

    return $name;
}

// Search filter
function filterEmployeesByName($employees, $search) {
    if ($search == '') return $employees;

    return array_filter($employees, function($emp) use ($search) {
        return stripos($emp['name'], $search) !== false;
    });
}