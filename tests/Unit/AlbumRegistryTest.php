<?php

namespace Tests;

use PHPUnit\Framework\TestCase;

/**
 * Guards the real config/albums.php against the real files in public/, so a typo
 * in a folder name, or a deleted cover fails here, not live.
 */
final class AlbumRegistryTest extends TestCase
{
    private \GalleryService $gallery;
    private string $webRoot;

    protected function setUp(): void
    {
        $this->webRoot = __DIR__ . '/../../public';
        $this->gallery = new \GalleryService(require __DIR__ . '/../../config/albums.php', $this->webRoot);
    }

    public function testRegistryMatchesTheFilesOnDisk(): void
    {
        $this->assertSame([], $this->gallery->problems());
    }

    public function testEveryAlbumAndCategoryHasAValidUrl(): void
    {
        $routes = require __DIR__ . '/../../app/routes.php';
        foreach (array_merge(array_keys($this->gallery->categories()), array_keys($this->gallery->albums())) as $slug) {
            $this->assertNotNull(match_route("/gallery/$slug", $routes), "/gallery/$slug matches no route");
        }
    }
}
