-- Three posts show images that were uploaded straight to
-- public_html/img/newest/ on the server: 115球隊送舊活動 and 115球隊聚餐 (five
-- images), and 115全國大專院校運動會 (two of its images). They were never
-- committed, so the next deploy's `rsync --delete` removed them, and no copy is
-- left. This removes the broken <img> tags from the stored article HTML.
-- Back up the `article` table first. Safe to run more than once.

-- 1. Review: should list the three posts.
SELECT `id`, `heading` FROM `article`
WHERE `content` LIKE '%/img/newest/IMG_8859.jpg%'
   OR `content` LIKE '%/img/newest/IMG_8779.jpg%'
   OR `content` LIKE '%/img/newest/IMG_8865.jpg%'
   OR `content` LIKE '%/img/newest/響食.jpg%'
   OR `content` LIKE '%/img/newest/保齡球1.jpg%'
   OR `content` LIKE '%/img/newest/女羽第三名_(2)1.jpg%'
   OR `content` LIKE '%/img/newest/男羽第五名_(2).jpg%';

-- 2. Remove each tag, written exactly as the live site serves it.
UPDATE `article` SET `content` = REPLACE(`content`, '<img src="/img/newest/IMG_8859.jpg" />', '');
UPDATE `article` SET `content` = REPLACE(`content`, '<img src="/img/newest/IMG_8779.jpg" />', '');
UPDATE `article` SET `content` = REPLACE(`content`, '<img src="/img/newest/IMG_8865.jpg" />', '');
UPDATE `article` SET `content` = REPLACE(`content`, '<img src="/img/newest/響食.jpg" />', '');
UPDATE `article` SET `content` = REPLACE(`content`, '<img src="/img/newest/保齡球1.jpg" />', '');
UPDATE `article` SET `content` = REPLACE(`content`, '<img src="/img/newest/女羽第三名_(2)1.jpg" />', '');
UPDATE `article` SET `content` = REPLACE(`content`, '<img src="/img/newest/男羽第五名_(2).jpg" />', '');

-- 3. Verify: should return no rows. If a post still shows up, its tag has other
--    attributes; delete that image by hand in the admin editor.
SELECT `id`, `heading` FROM `article`
WHERE `content` LIKE '%/img/newest/IMG_8859.jpg%'
   OR `content` LIKE '%/img/newest/IMG_8779.jpg%'
   OR `content` LIKE '%/img/newest/IMG_8865.jpg%'
   OR `content` LIKE '%/img/newest/響食.jpg%'
   OR `content` LIKE '%/img/newest/保齡球1.jpg%'
   OR `content` LIKE '%/img/newest/女羽第三名_(2)1.jpg%'
   OR `content` LIKE '%/img/newest/男羽第五名_(2).jpg%';
