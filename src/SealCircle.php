<?php

declare(strict_types=1);
namespace Xiansin\SealUtil;
/**
 * 印章圆圈配置类
 */
readonly class SealCircle
{
    /**
     * @param int|null $lineSize 线宽度
     * @param int      $width    宽度半径
     * @param int      $height   高度半径
     */
    public function __construct(
        public ?int $lineSize = null,
        public int  $width = 0,
        public int  $height = 0,
    ) {
    }
}
