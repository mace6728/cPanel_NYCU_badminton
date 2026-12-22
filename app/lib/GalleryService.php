<?php
/**
 * Photo albums, driven by the folders on disk.
 *
 * config/albums.php says which albums exist (title, folder, cover); the photos
 * are whatever image files sit in the album's folder, so adding a photo means
 * copying a file, never editing a page. See README ("Photo albums").
 *
 * Paths handled here are relative to the web root, e.g. "img/jinzhu/2017".
 */
class GalleryService
{
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    /** Thumbnail naming conventions found in the existing albums, in lookup order. */
    private const THUMBNAIL_PREFIXES = ['tn_', ''];

    private string $webRoot;

    public function __construct(private array $registry, string $webRoot)
    {
        $this->webRoot = rtrim($webRoot, '/\\');
    }

    /** @return array<string, array> category slug => category (with its own 'slug') */
    public function categories(): array
    {
        $out = [];
        foreach ($this->registry['categories'] ?? [] as $slug => $category) {
            $out[$slug] = ['slug' => $slug] + $category;
        }

        return $out;
    }

    public function category(string $slug): ?array
    {
        return $this->categories()[$slug] ?? null;
    }

    /**
     * Every album of every category, keyed by its slug "<category>/<name>",
     * which is also its URL: /gallery/<category>/<name>.
     *
     * @return array<string, array> slug => album (with its 'slug' and 'category')
     */
    public function albums(): array
    {
        $out = [];
        foreach ($this->categories() as $categorySlug => $category) {
            foreach ($category['albums'] ?? [] as $name => $album) {
                $slug = "$categorySlug/$name";
                $out[$slug] = ['slug' => $slug, 'category' => $categorySlug] + $album;
            }
        }

        return $out;
    }

    public function album(string $slug): ?array
    {
        return $this->albums()[$slug] ?? null;
    }

    /**
     * The photos of an album in display order.
     *
     * @return array<int, array{src:string, thumb:string, name:string}>
     *         `thumb` falls back to `src` when the photo has no thumbnail yet.
     */
    public function photos(string $albumSlug): array
    {
        $album = $this->album($albumSlug);
        if ($album === null) {
            return [];
        }

        $exclude = array_flip($album['exclude'] ?? []);
        $photos = [];
        foreach ((array) $album['dir'] as $dir) {
            foreach ($this->imagesIn($dir) as $name) {
                if (!isset($exclude[$name])) {
                    $photos[] = ['src' => "$dir/$name", 'thumb' => $this->thumbnailFor($dir, $name), 'name' => $name];
                }
            }
        }

        usort($photos, static fn(array $a, array $b): int => strnatcasecmp($a['src'], $b['src']));

        return $this->applyOrder($photos, $album['order'] ?? []);
    }

    /**
     * Everything wrong with the registry: missing folders or covers, stale
     * `exclude`/`order` names, empty albums. Empty list = healthy.
     *
     * @return string[]
     */
    public function problems(): array
    {
        $problems = [];

        foreach ($this->categories() as $slug => $category) {
            $this->expectFile($problems, "category '$slug'", 'cover', $category['cover'] ?? '');
            if (($category['title'] ?? '') === '') {
                $problems[] = "category '$slug' has no title";
            }
        }

        foreach ($this->albums() as $slug => $album) {
            $where = "album '$slug'";
            $this->expectFile($problems, $where, 'cover', $album['cover'] ?? '');
            if (($album['title'] ?? '') === '') {
                $problems[] = "$where has no title";
            }

            try {
                $names = [];
                foreach ((array) ($album['dir'] ?? []) as $dir) {
                    $names = array_merge($names, $this->imagesIn($dir));
                }
                if ($this->photos($slug) === []) {
                    $problems[] = "$where shows no photos";
                }
                foreach (['exclude', 'order'] as $key) {
                    foreach (array_diff($album[$key] ?? [], $names) as $stale) {
                        $problems[] = "$where: '$key' names a file that is not in the folder: $stale";
                    }
                }
            } catch (RuntimeException $e) {
                $problems[] = "$where: " . $e->getMessage();
            }
        }

        return $problems;
    }

    /** @return string[] image file names in a folder (relative to the web root) */
    public function imagesIn(string $dir): array
    {
        $absolute = $this->resolveDir($dir);

        return array_values(array_filter(scandir($absolute) ?: [], function (string $name) use ($absolute): bool {
            return $name[0] !== '.'
                && is_file("$absolute/$name")
                && in_array(strtolower(pathinfo($name, PATHINFO_EXTENSION)), self::IMAGE_EXTENSIONS, true);
        }));
    }

    private function expectFile(array &$problems, string $where, string $what, string $path): void
    {
        if ($path === '' || !is_file($this->webRoot . '/' . $path)) {
            $problems[] = "$where: $what not found: $path";
        }
    }

    /** Absolute path of an album folder, refusing anything outside the web root. */
    private function resolveDir(string $dir): string
    {
        $root = realpath($this->webRoot);
        $absolute = realpath($this->webRoot . '/' . $dir);

        if ($root === false || $absolute === false || !is_dir($absolute)
            || !str_starts_with($absolute, $root . DIRECTORY_SEPARATOR)) {
            throw new RuntimeException("Album folder not found or outside the web root: $dir");
        }

        return $absolute;
    }

    private function thumbnailFor(string $dir, string $name): string
    {
        foreach (self::THUMBNAIL_PREFIXES as $prefix) {
            $candidate = "$dir/thumbnails/$prefix$name";
            if (is_file($this->webRoot . '/' . $candidate)) {
                return $candidate;
            }
        }

        return "$dir/$name";
    }

    /** Photos named in `$order` come first, in that order; the rest keep their natural order. */
    private function applyOrder(array $photos, array $order): array
    {
        if ($order === []) {
            return $photos;
        }

        $rank = array_flip($order);
        usort($photos, static fn(array $a, array $b): int
            => ($rank[$a['name']] ?? PHP_INT_MAX) <=> ($rank[$b['name']] ?? PHP_INT_MAX));

        return $photos;
    }
}
