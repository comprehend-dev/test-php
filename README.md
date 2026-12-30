# PHP Test Repository

PHP applications for testing component discovery and code analysis. Each directory is a
separate component with its own `composer.json` and `composer.lock`.

| Directory | Framework | Kind |
|---|---|---|
| `web-api/` | Laravel | HTTP web service |
| `cli-tool/` | Symfony Console | Command-line application |
| `micro-service/` | Slim | HTTP rate-limit service |
| `lambda-function/` | Bref | Serverless function |
| `user-library/` | none (`"type": "library"`) | Library |

Inside a directory, run `composer install`, then the tests with `vendor/bin/phpunit` where there
are any (`web-api`, `user-library`). PHP 8.3 or later.
