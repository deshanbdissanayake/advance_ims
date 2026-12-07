<?php

namespace App\Support;

class InventoryNumber
{
    public static function format($value): string
    {
        $value = (string) ($value ?? '0');
        return str_contains($value, '.') ? rtrim(rtrim($value, '0'), '.') : $value;
    }
}
