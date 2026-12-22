<?php
/**
 * News posts: the `article` table, joined to `category` for display.
 * Rows come back with `category` (display name) and `category_slug` (URL and
 * CSS key) next to the article's own columns.
 */
class ArticleService
{
    private const SELECT = 'SELECT a.`id`, a.`category_id`, c.`name` AS `category`, c.`slug` AS `category_slug`,
            a.`heading`, a.`content`, a.`date`, a.`created_at`, a.`updated_at`
        FROM `article` a
        JOIN `category` c ON c.`id` = a.`category_id`';

    private const ORDER = ' ORDER BY a.`date` DESC, a.`id` DESC';

    public function __construct(private PDO $db)
    {
    }

    /** @return array<int, array{id:int,name:string,slug:string}> */
    public function categories(): array
    {
        return $this->db->query('SELECT `id`, `name`, `slug` FROM `category` ORDER BY `id`')->fetchAll();
    }

    /** Newest first; all of them, or only one category's. */
    public function list(?string $categorySlug = null, ?int $limit = null): array
    {
        $sql = self::SELECT . ($categorySlug === null ? '' : ' WHERE c.`slug` = :slug') . self::ORDER
            . ($limit === null ? '' : ' LIMIT :limit');
        $sth = $this->db->prepare($sql);
        if ($categorySlug !== null) {
            $sth->bindValue(':slug', $categorySlug);
        }
        if ($limit !== null) {
            $sth->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        $sth->execute();

        return $sth->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sth = $this->db->prepare(self::SELECT . ' WHERE a.`id` = ?');
        $sth->execute([$id]);

        return $sth->fetch() ?: null;
    }

    /** @return int the new article's id */
    public function create(int $categoryId, string $heading, string $content, string $date): int
    {
        $sth = $this->db->prepare(
            'INSERT INTO `article` (`category_id`, `heading`, `content`, `date`) VALUES (?, ?, ?, ?)'
        );
        $sth->execute([$categoryId, $heading, $content, $date]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, int $categoryId, string $heading, string $content, string $date): void
    {
        $this->db->prepare(
            'UPDATE `article` SET `category_id` = ?, `heading` = ?, `content` = ?, `date` = ?,
                `updated_at` = CURRENT_TIMESTAMP WHERE `id` = ?'
        )->execute([$categoryId, $heading, $content, $date, $id]);
    }

    public function delete(int $id): void
    {
        $this->db->prepare('DELETE FROM `article` WHERE `id` = ?')->execute([$id]);
    }
}
