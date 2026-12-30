<?php

namespace RateLimit;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;

final class Routes
{
    public static function register(App $app, TokenBucketStore $store): void
    {
        $app->post('/limits/{key}/take', function (Request $request, Response $response, array $args) use ($store) {
            $cost = (int) ($request->getParsedBody()['cost'] ?? 1);
            $allowed = $store->take($args['key'], $cost);

            return self::json($response, ['allowed' => $allowed, 'remaining' => $store->remaining($args['key'])],
                $allowed ? 200 : 429);
        });

        $app->get('/limits/{key}', function (Request $request, Response $response, array $args) use ($store) {
            return self::json($response, ['remaining' => $store->remaining($args['key'])]);
        });

        $app->get('/health', fn (Request $request, Response $response) => self::json($response, ['status' => 'ok']));
    }

    private static function json(Response $response, array $body, int $status = 200): Response
    {
        $response->getBody()->write(json_encode($body, JSON_THROW_ON_ERROR));

        return $response->withHeader('Content-Type', 'application/json')->withStatus($status);
    }
}
