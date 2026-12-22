<?php

namespace Tests;

use PHPUnit\Framework\TestCase;

final class RouterTest extends TestCase
{
    private array $routes;

    protected function setUp(): void
    {
        $this->routes = require __DIR__ . '/../../app/routes.php';
    }

    public function testFixedPathsAndTrailingSlash(): void
    {
        $this->assertSame(['home', []], match_route('/', $this->routes));
        $this->assertSame(['pages/team', []], match_route('/team', $this->routes));
        $this->assertSame(['pages/team', []], match_route('/team/', $this->routes));
    }

    public function testGroupsBecomeParams(): void
    {
        $this->assertSame(['news/show', ['42']], match_route('/news/42', $this->routes));
        $this->assertSame(['gallery/category', ['jinzhu']], match_route('/gallery/jinzhu', $this->routes));
        $this->assertSame(['gallery/album', ['jinzhu/2017']], match_route('/gallery/jinzhu/2017', $this->routes));
    }

    public function testUnknownOrMalformedPathsMatchNothing(): void
    {
        foreach (['/nope', '/news/abc', '/news/1/2', '/team.php', '/gallery/a/b/c', '/gallery/../etc'] as $path) {
            $this->assertNull(match_route($path, $this->routes), $path);
        }
    }

    public function testEveryRouteHasAView(): void
    {
        foreach ($this->routes as $pattern => $view) {
            $this->assertFileExists(APP_DIR . "/views/$view.php", "route $pattern");
        }
    }

    public function testEveryMenuLinkIsARoute(): void
    {
        foreach (data('nav') as $item) {
            foreach ($item['items'] ?? [$item] as $link) {
                $this->assertNotNull(match_route($link['href'], $this->routes), $link['href']);
            }
        }
    }
}
