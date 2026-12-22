<?php

namespace Tests;

use ArticleService;
use PDO;
use PHPUnit\Framework\TestCase;

final class ArticleServiceTest extends TestCase
{
    private ArticleService $service;

    protected function setUp(): void
    {
        $pdo = db_connect('sqlite::memory:');
        create_sqlite_schema($pdo);

        $this->service = new ArticleService($pdo);
    }

    public function testCreateReturnsIdAndFindJoinsCategory(): void
    {
        $id = $this->service->create(2, '標題', '內容', '2026-01-01');

        $row = $this->service->find($id);
        $this->assertNotNull($row);
        $this->assertSame('標題', $row['heading']);
        $this->assertSame('比賽成果', $row['category']);
        $this->assertSame('gameResult', $row['category_slug']);
    }

    public function testFindReturnsNullWhenMissing(): void
    {
        $this->assertNull($this->service->find(999));
    }

    public function testCategories(): void
    {
        $this->assertSame(['一般消息', '比賽成果', '競賽資訊', '球隊活動'], array_column($this->service->categories(), 'name'));
    }

    public function testUpdate(): void
    {
        $id = $this->service->create(1, '原標題', '原內容', '2026-01-01');
        $this->service->update($id, 2, '新標題', '新內容', '2026-02-02');

        $row = $this->service->find($id);
        $this->assertSame('新標題', $row['heading']);
        $this->assertSame('2026-02-02', $row['date']);
        $this->assertSame('比賽成果', $row['category']);
    }

    public function testDelete(): void
    {
        $id = $this->service->create(1, '標題', '內容', '2026-01-01');
        $this->service->delete($id);

        $this->assertNull($this->service->find($id));
    }

    public function testListIsOrderedByDateThenIdDescending(): void
    {
        $this->service->create(1, 'A', '內容', '2026-01-01');
        $this->service->create(1, 'B', '內容', '2026-03-01');
        $this->service->create(1, 'C', '內容', '2026-03-01');

        $this->assertSame(['C', 'B', 'A'], array_column($this->service->list(), 'heading'));
    }

    public function testListRespectsLimit(): void
    {
        $this->service->create(1, 'A', '內容', '2026-01-01');
        $this->service->create(1, 'B', '內容', '2026-02-01');
        $this->service->create(1, 'C', '內容', '2026-03-01');

        $rows = $this->service->list(limit: 2);

        $this->assertCount(2, $rows);
        $this->assertSame('C', $rows[0]['heading']);
    }

    public function testListFiltersByCategorySlug(): void
    {
        $this->service->create(1, 'A', '內容', '2026-01-01');
        $this->service->create(2, 'B', '內容', '2026-01-02');

        $rows = $this->service->list('gameResult');

        $this->assertCount(1, $rows);
        $this->assertSame('B', $rows[0]['heading']);
    }
}
