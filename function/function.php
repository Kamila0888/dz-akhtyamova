<?php

// Задание 1
function getColoredText($text)
{
    $words = explode(' ', $text);
    $result = '';
    for ($i = 0; $i < count($words); $i++) {
        if ($i % 2 == 0) {
            $result = $result . '<span style="color:#613700">' . $words[$i] . '</span> ';
        } else {
            $result = $result . '<span style="color:#ffc88b">' . $words[$i] . '</span> ';
        }
    }
    return $result;
}

// Задание 2
function countVowels($text)
{
    $vowels = 'аеёиоуыэюя';
    $count = 0;
    for ($i = 0; $i < mb_strlen($text); $i++) {
        $char = mb_substr($text, $i, 1);
        if (strpos($vowels, $char) !== false) {
            $count++;
        }
    }
    return $count;
}

// Задание 3
function countWords($text)
{
    $words = explode(' ', $text);
    return count($words);
}

// Задание 4
function getDaysLeft($days_in_year = 365)
{
    if (date('L') == 1) {
        $days_in_year = 366;
    }
    $days_left = $days_in_year - date('z');
    return $days_left;
}