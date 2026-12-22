-- Run together with the deploy of the rewritten site (front controller, /news/<id>).
-- Two kinds of image links in stored posts that don't work:
--   * 114 年全國大專院校運動會 決賽: three images use a relative src="img/...".
--     It only worked while posts were shown at the site root; under /news/ it
--     points at /news/img/... Make them absolute.
--   * 113體育室全校送舊: images 1.jpg-9.jpg in img/newest/0711/ are named
--     01.jpg-09.jpg on disk. Point the links at the real files.
-- Back up the `article` table first. Safe to run more than once.

-- 1. Review: should list those two posts.
SELECT `id`, `heading` FROM `article`
WHERE `content` LIKE '%src="img/%' OR `content` LIKE '%/img/newest/0711/_.jpg%';

-- 2. Fix.
UPDATE `article` SET `content` = REPLACE(`content`, 'src="img/', 'src="/img/') WHERE `content` LIKE '%src="img/%';
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/1.jpg', '/img/newest/0711/01.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/2.jpg', '/img/newest/0711/02.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/3.jpg', '/img/newest/0711/03.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/4.jpg', '/img/newest/0711/04.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/5.jpg', '/img/newest/0711/05.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/6.jpg', '/img/newest/0711/06.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/7.jpg', '/img/newest/0711/07.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/8.jpg', '/img/newest/0711/08.jpg');
UPDATE `article` SET `content` = REPLACE(`content`, '/img/newest/0711/9.jpg', '/img/newest/0711/09.jpg');

-- 3. Verify: should return no rows.
SELECT `id`, `heading` FROM `article`
WHERE `content` LIKE '%src="img/%' OR `content` LIKE '%/img/newest/0711/_.jpg%';
