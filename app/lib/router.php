<?php
/**
 * Turn a request path into a page, using app/routes.php.
 */

/** @return array{0:string, 1:string[]}|null [view, params] for a path, or null if no route matches. */
function match_route(string $path, array $routes): ?array
{
    $path = $path === '/' ? '/' : rtrim($path, '/');
    foreach ($routes as $pattern => $view) {
        if (preg_match('#^' . $pattern . '$#', $path, $m)) {
            return [$view, array_slice($m, 1)];
        }
    }

    return null;
}

/** Answer one request. Called by public/index.php. */
function handle_request(string $uri): void
{
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    $route = match_route($path, require APP_DIR . '/routes.php');

    try {
        if ($route === null) {
            throw new NotFound();
        }
        render($route[0], ['params' => $route[1], 'path' => $path]);
    } catch (NotFound) {
        http_response_code(404);
        render('errors/404', ['path' => $path]);
    } catch (Throwable $e) {
        error_log((string) $e);
        http_response_code(500);
        render('errors/500', ['path' => $path]);
    }
}
