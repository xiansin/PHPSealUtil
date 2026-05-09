<?php

declare(strict_types=1);


require_once __DIR__.'/../src/ArcText.php';
require_once __DIR__.'/../src/SealUtil.php';
require_once __DIR__.'/../src/SealConfiguration.php';
require_once __DIR__.'/../src/SealFont.php';
require_once __DIR__.'/../src/SealCircle.php';

use Xiansin\SealUtil\SealUtil;
use Xiansin\SealUtil\SealConfiguration;
use Xiansin\SealUtil\SealFont;
use Xiansin\SealUtil\SealCircle;



try {
    //主文字
    $configuration = new SealConfiguration();

    $mainFont = new SealFont();
    $mainFont->setFontSize(36)
        ->setFontFamily(SealFont::FONT_FAMILY_FANGSONG_CHANG)
        ->setFontText('XXX科技技术有限公司');

    //副文字
    $viceFont = new SealFont();
    $viceFont->setBold(true)
        ->setFontFamily(SealFont::FONT_FAMILY_KAI)
        ->setFontText('900xxxxxxx564')
        ->setFontSize(12);

    //
    $titleFont = new SealFont();
    $titleFont->setBold(true)
        ->setFontFamily(SealFont::FONT_FAMILY_FANGSONG_CHANG)
        ->setFontText('财务专用章')
        ->setFontSize(24);


    $centerFont = new SealFont();
    $centerFont->setBold(true)
        ->setFontFamily(SealFont::FONT_FAMILY_SONG)
        ->setFontText("★")
        ->setFontSize(58);


    $configuration
        ->setImageSize(480)
        ->setBackgroudColor(0xFF0000)
        ->setMainFont($mainFont)
        ->setViceFont($viceFont)
        ->setTitleFont($titleFont)
        ->setCenterFont($centerFont)
        ->setBorderCircle(new SealCircle(15, 400, 270))
//        ->setBorderInnerCircle(new SealCircle(2 , 400, 400))
//        ->setInnerCircle(new SealCircle(2 , 300, 300))
        ;

    SealUtil::buildAndStoreSeal($configuration, __DIR__ . '/../output/椭圆公章.png');
    echo "椭圆公章已生成: \n";
} catch (\Throwable $e) {
    echo "公章1生成失败: " . $e->getMessage() . "\n";
}

