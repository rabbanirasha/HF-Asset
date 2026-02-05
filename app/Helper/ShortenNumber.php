<?php

if (!function_exists('shortenNumber')) {
    function shortenNumber($number, $precision = 2) {
        if (!is_numeric($number)) {
            return $number;
        }

        if ($number >= 1_000_000_000) {
            return round($number / 1_000_000_000, $precision) . 'B';
        } elseif ($number >= 1_000_000) {
            return round($number / 1_000_000, $precision) . 'M';
        } elseif ($number >= 1_000) {
            return round($number / 1_000, $precision) . 'K';
        }

        return (string)$number;
    }
}

if (!function_exists('ceiling_excel')) {
    function ceiling_excel($number, $significance = 1) {
        if (!is_numeric($number) || !is_numeric($significance)) {
            return false; // Or handle error as needed
        }
        return ceil($number / $significance) * $significance;
    }
}