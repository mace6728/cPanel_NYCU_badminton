<?php
/**
 * The site menu, top to bottom. An item is either a link ['label', 'href'] or
 * a group ['label', 'items' => [...links]] that opens a dropdown.
 */
return [
    ['label' => '最新消息', 'href' => '/news'],
    ['label' => '關於球隊', 'items' => [
        ['label' => '球隊簡介', 'href' => '/team'],
        ['label' => '教練介紹', 'href' => '/coaches'],
        ['label' => '隊長介紹', 'href' => '/captains'],
        ['label' => '球員介紹', 'href' => '/members'],
    ]],
    ['label' => '比賽戰績', 'items' => [
        ['label' => '公開組', 'href' => '/results/open'],
        ['label' => '一般組', 'href' => '/results/general'],
    ]],
    ['label' => '勁竹盃', 'items' => [
        ['label' => '簡介', 'href' => '/jinzhu'],
        ['label' => '歷年成績', 'href' => '/jinzhu/results'],
    ]],
    ['label' => '風城盃', 'items' => [
        ['label' => '簡介', 'href' => '/windcup'],
        ['label' => '歷年成績', 'href' => '/windcup/results'],
    ]],
    ['label' => '名人堂', 'href' => '/hall-of-fame'],
    ['label' => '校友會', 'items' => [
        ['label' => '公告', 'href' => '/alumni'],
        ['label' => '組織架構', 'href' => '/alumni/organization'],
        ['label' => '歷屆會長', 'href' => '/alumni/presidents'],
    ]],
    ['label' => '活動照片', 'href' => '/gallery'],
    ['label' => '聯絡資訊', 'href' => '/contact'],
];
