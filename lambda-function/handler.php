<?php

require __DIR__.'/vendor/autoload.php';

use Reports\CsvSummary;

// Bref calls the returned closure with each event.
return function (array $event): array {
    $summaries = [];
    foreach ($event['Records'] ?? [] as $record) {
        $key = $record['s3']['object']['key'];
        $csv = $record['csv'] ?? '';
        $summaries[$key] = CsvSummary::fromCsv($csv)->toArray();
    }

    return ['summaries' => $summaries];
};
