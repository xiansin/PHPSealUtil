<?php

declare(strict_types=1);
namespace Xiansin\SealUtil;
/**
 * 印章配置类
 */
class SealConfiguration
{
    /**
     * @param SealFont|null  $mainFont         主文字
     * @param SealFont|null  $viceFont         副文字
     * @param SealFont|null  $titleFont        抬头文字
     * @param SealFont|null  $centerFont       中心文字
     * @param SealCircle|null $borderCircle     边线圆
     * @param SealCircle|null $borderInnerCircle 内边线圆
     * @param SealCircle|null $innerCircle       内线圆
     * @param int            $backgroudColor    背景色，默认红色 0xFF0000
     * @param int            $imageSize         图片输出尺寸，默认300
     */
    public function __construct(
        public ?SealFont $mainFont = null,
        public ?SealFont $viceFont = null,
        public ?SealFont $titleFont = null,
        public ?SealFont $centerFont = null,
        public ?SealCircle $borderCircle = null,
        public ?SealCircle $borderInnerCircle = null,
        public ?SealCircle $innerCircle = null,
        public int $backgroudColor = 0xFF0000,
        public int $imageSize = 300,
    ) {
    }

    /**
     * 设置主文字
     */
    public function setMainFont(SealFont $mainFont): static
    {
        $this->mainFont = $mainFont;
        return $this;
    }

    /**
     * 设置副文字
     */
    public function setViceFont(SealFont $viceFont): static
    {
        $this->viceFont = $viceFont;
        return $this;
    }

    /**
     * 设置抬头文字
     */
    public function setTitleFont(SealFont $titleFont): static
    {
        $this->titleFont = $titleFont;
        return $this;
    }

    /**
     * 设置中心文字
     */
    public function setCenterFont(SealFont $centerFont): static
    {
        $this->centerFont = $centerFont;
        return $this;
    }

    /**
     * 设置边线圆
     */
    public function setBorderCircle(SealCircle $borderCircle): static
    {
        $this->borderCircle = $borderCircle;
        return $this;
    }

    /**
     * 设置内边线圆
     */
    public function setBorderInnerCircle(SealCircle $borderInnerCircle): static
    {
        $this->borderInnerCircle = $borderInnerCircle;
        return $this;
    }

    /**
     * 设置内线圆
     */
    public function setInnerCircle(SealCircle $innerCircle): static
    {
        $this->innerCircle = $innerCircle;
        return $this;
    }

    /**
     * 设置背景色
     */
    public function setBackgroudColor(int $backgroudColor): static
    {
        $this->backgroudColor = $backgroudColor;
        return $this;
    }

    /**
     * 设置图片输出尺寸
     */
    public function setImageSize(int $imageSize): static
    {
        $this->imageSize = $imageSize;
        return $this;
    }
}
