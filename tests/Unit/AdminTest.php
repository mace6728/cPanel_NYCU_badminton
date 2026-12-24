<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use RuntimeException;

final class AdminTest extends TestCase
{
    private const VALID = ['category_id' => '2', 'heading' => ' 標題 ', 'content' => '<p>內容</p>', 'date' => '2026-05-06'];

    public function testValidArticleIsCleaned(): void
    {
        $this->assertSame(
            ['category_id' => 2, 'heading' => '標題', 'content' => '<p>內容</p>', 'date' => '2026-05-06'],
            validate_article(self::VALID, [1, 2, 3, 4])
        );
    }

    public function testImageOnlyPostIsAllowed(): void
    {
        $this->assertSame('<p><img src="/uploads/a.jpg"></p>', validate_article(['content' => '<p><img src="/uploads/a.jpg"></p>'] + self::VALID, [2])['content']);
    }

    public function testEmptyDateMeansToday(): void
    {
        $this->assertSame(date('Y-m-d'), validate_article(['date' => ''] + self::VALID, [2])['date']);
    }

    /** @return array<string, array{array, string}> */
    public static function invalid(): array
    {
        return [
            'unknown category' => [['category_id' => '9'], '類別'],
            'empty heading'    => [['heading' => '  '], '標題不能為空'],
            'long heading'     => [['heading' => str_repeat('字', 256)], '255'],
            'empty content'    => [['content' => '<p> </p>'], '內文不能為空'],
            'bad date'         => [['date' => '2026-02-30'], '日期'],
            'not a date'       => [['date' => 'tomorrow'], '日期'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('invalid')]
    public function testInvalidArticleIsRejected(array $change, string $message): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage($message);
        validate_article($change + self::VALID, [1, 2, 3, 4]);
    }

    public function testCsrfToken(): void
    {
        $token = csrf_token();
        $this->assertTrue(csrf_valid($token));
        $this->assertFalse(csrf_valid('wrong'));
        $this->assertFalse(csrf_valid(null));
    }

    public function testBackupWarning(): void
    {
        $dir = sys_get_temp_dir() . '/backup-test-' . bin2hex(random_bytes(4));
        mkdir($dir);
        $this->assertSame('自動備份已經停止。請通知網站維護人員。', backup_warning($dir));

        touch("$dir/old.sql.gz", strtotime('2026-01-05'));
        $this->assertStringContainsString('最後一次是 2026-01-05', backup_warning($dir));

        touch("$dir/new.sql.gz");
        $this->assertNull(backup_warning($dir));

        array_map('unlink', glob("$dir/*"));
        rmdir($dir);
    }
}
