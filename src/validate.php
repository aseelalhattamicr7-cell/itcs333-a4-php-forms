<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — implement the three pure validation functions.
 * They are unit-tested by the autograder (tests/UnitTest.php).
 */

function validate_required(string $v): bool
{
    // TODO: return true when $v is not empty after trimming
    return trim($v) !== '';
}

function validate_email(string $v): bool
{
    // TODO: return true when $v is a valid email address
     return filter_var(trim($v), FILTER_VALIDATE_EMAIL) !== false;
}

function validate_length(string $v, int $min, int $max): bool
{
    // TODO: return true when mb_strlen($v) is within [$min, $max]
    if ($min < 0 || $max < $min) {
        return false;
    }

    if (function_exists('mb_strlen')) {
        $length = mb_strlen($v, 'UTF-8');
    } else {
        $count = preg_match_all('/./us', $v);

        $length = ($count !== false) ? $count : strlen($v);
    }

    return $length >= $min && $length <= $max;
}

