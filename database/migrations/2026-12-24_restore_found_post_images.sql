-- 2026-12-21_remove_lost_post_images.sql removed seven broken <img> tags. For
-- three of them, photos of the same event turned out to be in the repository
-- (public/img/newest/) under slightly different names. This puts those photos
-- where the old tags were:
--   * 115球隊聚餐: 保齡球.jpg (was 保齡球1.jpg)
--   * 115全國大專院校運動會: 女羽第三名5.jpg and 男羽第五名5.jpg
-- Still missing: IMG_8859, IMG_8779, IMG_8865 (115球隊送舊活動) and 響食 (115球隊聚餐).
-- Back up the `article` table first. Safe to run more than once.

-- 1. Fix. Each statement should change one row the first time.
UPDATE `article` SET `content` = REPLACE(`content`, '接下來也一起繼續加油！</p>', '接下來也一起繼續加油！<img src="/img/newest/保齡球.jpg" alt="115球隊聚餐保齡球合照" /></p>')
WHERE `heading` = '115球隊聚餐';
UPDATE `article` SET `content` = REPLACE(`content`, '<p></p>', '<p><img src="/img/newest/女羽第三名5.jpg" alt="女子組一般女團第三名" /><img src="/img/newest/男羽第五名5.jpg" alt="男子組一般男團第五名" /></p>')
WHERE `heading` = '115全國大專院校運動會';

-- 2. Verify: should list both posts.
SELECT `id`, `heading` FROM `article`
WHERE `content` LIKE '%/img/newest/保齡球.jpg%' OR `content` LIKE '%/img/newest/女羽第三名5.jpg%';
