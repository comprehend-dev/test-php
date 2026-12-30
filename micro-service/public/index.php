<?php

require __DIR__.'/../vendor/autoload.php';

use RateLimit\Routes;
use RateLimit\TokenBucketStore;
use Slim\Factory\AppFactory;

// PHP starts every request afresh, so the buckets live in a file, locked while a request uses them.
$stateFile = fopen(getenv('BUCKETS_FILE') ?: sys_get_temp_dir().'/rate-limit-buckets.json', 'c+');
flock($stateFile, LOCK_EX);
$buckets = json_decode(stream_get_contents($stateFile) ?: '{}', true) ?? [];
$store = new TokenBucketStore(capacity: 10, refillPerSecond: 1.0, buckets: $buckets);

$app = AppFactory::create();
$app->addBodyParsingMiddleware();
$app->addErrorMiddleware(false, true, true);
Routes::register($app, $store);
$app->run();

ftruncate($stateFile, 0);
rewind($stateFile);
fwrite($stateFile, json_encode($store->buckets(), JSON_THROW_ON_ERROR));
flock($stateFile, LOCK_UN);
fclose($stateFile);
