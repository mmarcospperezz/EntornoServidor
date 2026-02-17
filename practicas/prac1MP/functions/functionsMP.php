<?php
// 1. filterByType
function filterByType(array $numbers, string $type)
{
    array($result = []);

    foreach ($numbers as $num) {
        switch ($type) {
            case "par":
                if ($num % 2 === 0)
                    $result[] = $num;
                break;
            case "impar":
                if ($num % 2 !== 0)
                    $result[] = $num;
                break;
            case "primo":
                if ($num > 1) {
                    $isPrimo = true;
                    for ($i = 2; $i <= sqrt($num); $i++) {
                        if ($num % $i === 0) {
                            $isPrimo = false;
                            break;
                        }
                    }
                    if ($isPrimo)
                        $result[] = $num;
                }
                break;
            case "positivo":
                if ($num > 0)
                    $result[] = $num;
                break;
            case "negativo":
                if ($num < 0)
                    $result[] = $num;
                break;
        }
    }

    return $result;
}

// 2. calculateStatistics
function calculateStatistics(array $numbers)
{
    array($numbers);
    $count = count($numbers);
    $media = array_sum($numbers) / $count;
    $middle = intdiv($count, 2);
    if ($count % 2 === 0) {
        $median = ($numbers[$middle - 1] + $numbers[$middle]) / 2;
    } else {
        $median = $numbers[$middle];
    }

    $valuesCount = array_count_values($numbers);
    $maxFreq = max($valuesCount);
    $mode = array_keys($valuesCount, $maxFreq);

    return [
        "media" => $media,
        "mediana" => $median,
        "moda" => $mode
    ];
}

// 3. analizarPalabras
function analizarPalabras(string $texto)
{
    array(
        $words = preg_split('/\s+/', trim($texto)),
        $words = array_filter($words, fn($w) => $w !== "")
    );

    if (empty($words))
        return [
            "number_of_words" => 0,
            "longest_word" => "",
            "shortest_word" => ""
        ];

    $longest = $shortest = $words[0];

    foreach ($words as $word) {
        if (strlen($word) > strlen($longest))
            $longest = $word;
        if (strlen($word) < strlen($shortest))
            $shortest = $word;
    }

    return [
        "number_of_words" => count($words),
        "longest_word" => $longest,
        "shortest_word" => $shortest
    ];
}

// 4. convertTemperature
function convertTemperature(float $temperature, string $fromUnit = "celsius", string $toUnit = "fahrenheit"): float|false
{
    $fromUnit = strtolower($fromUnit);
    $toUnit = strtolower($toUnit);

    // Convertir a Celsius primero
    switch ($fromUnit) {
        case "celsius":
            $c = $temperature;
            break;
        case "fahrenheit":
            $c = ($temperature - 32) * 5 / 9;
            break;
        case "kelvin":
            $c = $temperature - 273.15;
            break;
        default:
            return false;
    }

    // Convertir de Celsius a destino
    switch ($toUnit) {
        case "celsius":
            return $c;
        case "fahrenheit":
            return ($c * 9 / 5) + 32;
        case "kelvin":
            return $c + 273.15;
        default:
            return false;
    }
}

/**
 * Lo que hace: multiplica cada valor del array por el multiplicador y devuelve un nuevo array con los resultados.
 * @param int $multiplier
 * @param array $data
 * @return array<float|int>
 */
function exampleFunction(int $multiplier, array $data)
{
    array($result = []);
    foreach ($data as $key => $value) {
        $result[$key] = $value * $multiplier;
    }
    return $result;
}

?>