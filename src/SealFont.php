<?php

declare(strict_types=1);

namespace Xiansin\SealUtil;
/**
 * 印章字体配置类
 */
class SealFont
{

    const FONT_FAMILY_SONG = '宋体';
    const FONT_FAMILY_KAI = '楷体';
    const FONT_FAMILY_HEITI = '黑体';
    const FONT_FAMILY_FANGSONG = '仿宋';
    const FONT_FAMILY_FANGSONG_CHANG = '长仿宋';
    const FONT_FAMILY_FANGSONG_ZHONG = '中长仿宋';
    const FONT_FAMILY_YAHEI = '微软雅黑';
    const FONT_FAMILY_ARIAL = 'Arial';
    /** 字体文件路径映射 */
    private const FONT_PATH_MAP = [
        self::FONT_FAMILY_SONG           => __DIR__ . '/fonts/simsun.ttc',
        self::FONT_FAMILY_KAI            => __DIR__ . '/fonts/simkai.ttf',
        self::FONT_FAMILY_HEITI          => __DIR__ . '/fonts/simhei.ttf',
        self::FONT_FAMILY_FANGSONG       => __DIR__ . '/fonts/simfang.ttf',
        self::FONT_FAMILY_FANGSONG_CHANG => __DIR__ . '/fonts/ChangFangSong.ttf',
        self::FONT_FAMILY_FANGSONG_ZHONG => __DIR__ . '/fonts/zcsongti.ttf',
        self::FONT_FAMILY_YAHEI          => __DIR__ . '/fonts/msyh.ttc',
        self::FONT_FAMILY_ARIAL          => __DIR__ . '/fonts/arial.ttf',
    ];

    /**
     * @param string     $fontText   字体内容
     * @param bool       $isBold     是否加粗，默认 true
     * @param string     $fontFamily 字形名，默认宋体
     * @param int|null   $fontSize   字体大小
     * @param float|null $fontSpace  字距
     * @param int|null   $marginSize 边距（环边距或上边距）
     */
    public function __construct(
        public string $fontText = '',
        public bool   $isBold = true,
        public string $fontFamily = '宋体',
        public ?int   $fontSize = null,
        public ?float $fontSpace = null,
        public ?int   $marginSize = null,
    )
    {
    }

    /**
     * 设置字体内容
     */
    public function setFontText(string $fontText): static
    {
        $this->fontText = $fontText;
        return $this;
    }

    /**
     * 设置是否加粗
     */
    public function setBold(bool $isBold): static
    {
        $this->isBold = $isBold;
        return $this;
    }

    /**
     * 设置字形名
     */
    public function setFontFamily(string $fontFamily): static
    {
        $this->fontFamily = $fontFamily;
        return $this;
    }

    /**
     * 设置字体大小
     */
    public function setFontSize(int $fontSize): static
    {
        $this->fontSize = $fontSize;
        return $this;
    }

    /**
     * 设置字距
     */
    public function setFontSpace(float $fontSpace): static
    {
        $this->fontSpace = $fontSpace;
        return $this;
    }

    /**
     * 设置边距
     */
    public function setMarginSize(int $marginSize): static
    {
        $this->marginSize = $marginSize;
        return $this;
    }

    /**
     * 根据字体名称获取字体文件路径
     */
    public function getFontPath(): string
    {
        return self::FONT_PATH_MAP[$this->fontFamily] ?? $this->fontFamily;
    }
}
