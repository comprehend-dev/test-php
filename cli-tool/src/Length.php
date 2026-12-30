<?php

namespace Convert;

final class Length
{
    /** Metres in one of each unit. */
    private const METRES = [
        'mm' => 0.001,
        'cm' => 0.01,
        'm' => 1.0,
        'km' => 1000.0,
        'in' => 0.0254,
        'ft' => 0.3048,
        'mi' => 1609.344,
    ];

    /** @return list<string> */
    public static function units(): array
    {
        return array_keys(self::METRES);
    }

    public function knows(string $unit): bool
    {
        return isset(self::METRES[$unit]);
    }

    public function convert(float $value, string $from, string $to): float
    {
        return $value * self::METRES[$from] / self::METRES[$to];
    }
}
