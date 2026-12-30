<?php

namespace Reports;

/** Row count and the sum of every numeric column of a CSV with a header row. */
final readonly class CsvSummary
{
    /** @param array<string, float> $totals */
    private function __construct(public int $rows, public array $totals)
    {
    }

    public static function fromCsv(string $csv): self
    {
        $lines = array_values(array_filter(explode("\n", trim($csv)), static fn (string $line) => $line !== ''));
        if ($lines === []) {
            return new self(0, []);
        }

        $header = str_getcsv(array_shift($lines), escape: '');
        $totals = [];
        foreach ($lines as $line) {
            foreach (str_getcsv($line, escape: '') as $index => $value) {
                if (is_numeric($value) && isset($header[$index])) {
                    $totals[$header[$index]] = ($totals[$header[$index]] ?? 0.0) + (float) $value;
                }
            }
        }

        return new self(count($lines), $totals);
    }

    public function toArray(): array
    {
        return ['rows' => $this->rows, 'totals' => $this->totals];
    }
}
