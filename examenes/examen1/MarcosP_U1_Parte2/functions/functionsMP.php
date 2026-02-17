<?php
function numberAnalysis(...$nums) {
    if (count($nums) === 0) {
        return false;
    }

    $total = count($nums);
    $sum = array_sum($nums);
    $max = max($nums);
    $avg = $sum / $total;
    $pos = 0;
    $squares = [];

    foreach ($nums as $n) {
        if ($n > 0) $pos++;
        $squares[] = $n * $n;
    }

    return [
        "total" => $total,
        "sum" => $sum,
        "max" => $max,
        "avg" => round($avg, 2),
        "pos" => $pos,
        "squares" => $squares
    ];
}

function calculate(array $numbers, string $operation = "sum", bool $round = false) {
    if (empty($numbers)) return false;

    switch ($operation) {
        case "sum":
            $result = array_sum($numbers);
            break;
        case "product":
            $result = array_product($numbers);
            break;
        case "order":
            rsort($numbers);
            return $numbers;
        default:
            return false;
    }

    if ($round) {
        $result = round($result);
    }

    return $result;
}
?>