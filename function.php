<?php

function calculateOTPay($wage, $otLogs) {
    if (empty($otLogs)) return 0;
    $totalOTHours = array_sum($otLogs);
    return $wage * 1.5 * $totalOTHours;
}

function calculateTotalWage($wage, $regHours, $otLogs) {
    $regPay = $wage * $regHours;
    $otPay = calculateOTPay($wage, $otLogs);
    return $regPay + $otPay;
}
function filterEmployeesByName($employees, $searchTerm) {
    if (empty($searchTerm)) return $employees;
    return array_filter($employees, function($emp) use ($searchTerm) {
        return stripos($emp['name'], $searchTerm) !== false;
    });
}

function getEmployeeWithMostOvertime($employees) {
    if (empty($employees)) return "None";
    $maxOT = -1;
    $topName = "None";
    foreach ($employees as $emp) {
        $currentTotal = array_sum($emp['overtime_logs']);
        if ($currentTotal > $maxOT) {
            $maxOT = $currentTotal;
            $topName = $emp['name'];
        }
    }
    return $topName;
}


function calculateTotalOvertimePayout($employees) {
    $total = 0;
    foreach ($employees as $emp) {
        $total += calculateOTPay($emp['wage'], $emp['overtime_logs']);
    }
    return $total;
}
?>
