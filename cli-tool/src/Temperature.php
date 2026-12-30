<?php

namespace Convert;

enum Temperature: string
{
    case Celsius = 'C';
    case Fahrenheit = 'F';
    case Kelvin = 'K';

    public function convert(float $value, Temperature $to): float
    {
        $celsius = match ($this) {
            self::Celsius => $value,
            self::Fahrenheit => ($value - 32) * 5 / 9,
            self::Kelvin => $value - 273.15,
        };

        return match ($to) {
            self::Celsius => $celsius,
            self::Fahrenheit => $celsius * 9 / 5 + 32,
            self::Kelvin => $celsius + 273.15,
        };
    }
}
