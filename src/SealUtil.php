<?php

namespace Xiansin\SealUtil;
class SealUtil
{


    public static function buildAndStoreSeal(SealConfiguration $conf, string $outPath): string
    {
        return self::storeBytes(self::buildBytes(self::buildSeal($conf)), $outPath);
    }


    public static function buildSeal(SealConfiguration $conf): \GdImage
    {
        $size = $conf->imageSize;
        $img = self::createCanvas($size);
        // 画笔颜色
        $color = self::createColor($img, $conf->backgroudColor);

        if ($conf->borderCircle === null) {
            throw new \RuntimeException('BorderCircle can not null！');
        }

        // 中心点
        $centerPos = $size / 2;

        // 画边线圆
        self::drawCircle($img, $color, $conf->borderCircle, $centerPos, $centerPos);

        // 画内边线圆
        if ($conf->borderInnerCircle !== null) {
            self::drawCircle($img, $color, $conf->borderInnerCircle, $centerPos, $centerPos);
        }

        // 画内环线圆
        if ($conf->innerCircle !== null) {
            self::drawCircle($img, $color, $conf->innerCircle, $centerPos, $centerPos);
        }

        $borderCircleWidth = $conf->borderCircle->width;
        $borderCircleHeight = $conf->borderCircle->height;

        // 主文字
        if ($borderCircleHeight !== $borderCircleWidth) {
            self::drawArcFont4Ellipse($img, $color, $centerPos, $centerPos, $conf->borderCircle, $conf->mainFont, true);

        } else {
            self::drawArcFont4Circle($img, $color, $centerPos, $centerPos, $conf->borderCircle, $conf->mainFont, true);
        }

        // 副文字
        if ($borderCircleHeight !== $borderCircleWidth) {
            self::drawArcFont4Ellipse($img, $color, $centerPos, $centerPos, $conf->borderCircle, $conf->viceFont, false);
        } else {
            self::drawArcFont4Circle($img, $color, $centerPos, $centerPos, $conf->borderCircle, $conf->viceFont, false);
        }

        if ($borderCircleHeight !== $borderCircleWidth) {
            // 画抬头文字
            self::drawFont($img, $color, $size, $borderCircleHeight * 2.2, $conf->titleFont);
        } else {
            // 画抬头文字
            self::drawFont($img, $color, $size, $size * 1.5, $conf->titleFont);

        }
        // 中心文字
        if ($conf->centerFont) {
            self::drawFont($img, $color, $size, $size, $conf->centerFont);
        }

        // 弧形文字
        return $img;
    }

    private static function drawArcFont4Circle(
        \GdImage   $img,
        int        $color,
        float      $xc,
        float      $yc,
        SealCircle $borderCircle,
        ?SealFont  $font,
        bool       $isTop
    ): void
    {
        if ($font === null) {
            return;
        }
        $fontText = $font->fontText;
        $fontTextLen = mb_strlen($fontText);
        $fontPath = $font->getFontPath();
        $fontSize = $font->fontSize ?? (55 - $fontTextLen * 2);

        $radius = $borderCircle->height / 2 - 20;
        if ($isTop) {
            $arcText = new ArcText($xc, $yc, $radius, -215, 35, $font);
            $textPositions = $arcText->distributeByAngle();
        } else {
            $arcText = new ArcText($xc, $yc, $radius, 60, 120, $font);
            $textPositions = $arcText->distributeInnerByAngle();
        }

        foreach ($textPositions as $item) {
            self::drawTTFText($img, $fontSize, $item['angle'], $item['drawX'], $item['drawY'], $color, $fontPath, $item['text'], $font->isBold);
        }

    }

    private static function drawArcFont4Ellipse(
        \GdImage   $img,
        int        $color,
        float      $xc,
        float      $yc,
        SealCircle $borderCircle,
        ?SealFont  $font,
        bool       $isTop
    ): void
    {
        if ($font === null) {
            return;
        }
        $fontText = $font->fontText;
        $fontTextLen = mb_strlen($fontText);
        $fontPath = $font->getFontPath();
        $fontSize = $font->fontSize ?? (55 - $fontTextLen * 2);

        $radius = $borderCircle->height / 2;
        $loginRadius = ($borderCircle->width - 40 - $font->fontSize) / 2;
        $sortRadius = ($borderCircle->height - 40 - $font->fontSize) / 2;
        if ($isTop) {
            $arcText = new ArcText($xc, $yc, $radius, -190, 10, $font);
            $textPositions = $arcText->distributeByEllipseAngle($loginRadius, $sortRadius);
        } else {
            $arcText = new ArcText($xc, $yc, $radius, 60, 120, $font);
            $textPositions = $arcText->distributeByInnerEllipseAngle($loginRadius, $sortRadius);
        }


        foreach ($textPositions as $item) {
            self::drawTTFText($img, $fontSize, $item['angle'], $item['drawX'], $item['drawY'], $color, $fontPath, $item['text'], $font->isBold);
        }
    }


    private static function drawFont(
        \GdImage  $img,
        int       $color,
        int       $circleWidth,
        int       $circleHeight,
        ?SealFont $font
    ): void
    {
         if ($font === null) {
            return;
        }
        $fontPath = $font->getFontPath();
        $fontText = $font->fontText;
        $fontSize = $font->fontSize;
        $bbox = imagettfbbox($fontSize, 0, $fontPath, $fontText);

        // 确定文字中心点
        $textCenterY = ($bbox[1] + $bbox[7]) / 2;
        $textCenterX = ($bbox[0] + $bbox[2]) / 2;
        $marginSize = $font->marginSize !== null
            ? ($circleHeight / 2 - $textCenterY) + $font->marginSize
            : ($circleHeight / 2 - $textCenterY);

        self::drawTTFText($img, $font->fontSize, 0, ($circleWidth / 2 - $textCenterX + 1), $marginSize, $color, $fontPath, $fontText, $font->isBold);
    }


    private static function drawTTFText(
        \GdImage $img,
        float    $size,
        float    $angle,
        int      $x,
        int      $y,
        int      $color,
        string   $fontFile,
        string   $text,
        bool     $isBold
    ): void
    {
        imagettftext($img, $size, $angle, $x, $y, $color, $fontFile, $text);
        if ($isBold) {
            imagettftext($img, $size, $angle, $x + 1, $y, $color, $fontFile, $text);
        }
    }

    private static function drawCircle(\GdImage $img, int $color, SealCircle $circle, int $centerX, int $centerY): void
    {
        $lineSize = $circle->lineSize ?? 3;
        imagesetthickness($img, $lineSize);
        imagearc($img, $centerX, $centerY, $circle->width, $circle->height, 0, 360, $color);
    }

    private static function storeBytes(string $data, string $fullPath): string
    {
        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            if (!mkdir($dir, 0777, true)) {
                throw new \RuntimeException("Failed to create directory: {$dir}");
            }
        }
        if (file_put_contents($fullPath, $data) === false) {
            throw new \RuntimeException("Failed to write file: {$fullPath}");
        }
        return $fullPath;
    }

    /**
     * 生成印章图片的二进制数据
     *
     * @param \GdImage $image GD图像对象
     * @return string 二进制数据（PNG格式）
     */
    public static function buildBytes(\GdImage $image): string
    {
        ob_start();
        imagepng($image);
        $data = ob_get_clean();
        if ($data === false) {
            throw new \RuntimeException('Failed to encode image to PNG');
        }
        return $data;
    }

    public static function createColor(\GdImage $image, $color = 0xFF0000): int
    {
        $r = ($color >> 16) & 0xFF;
        $g = ($color >> 8) & 0xFF;
        $b = $color & 0xFF;

        if(!$color = imagecolorallocate($image, $r, $g, $b)){
            throw new \RuntimeException('Failed to allocate color');
        }
        return $color;
    }


    private static function createCanvas(int $size = 200)
    {
        //1.画布
        $img = imagecreatetruecolor($size, $size);
        if ($img === false) {
            throw new \RuntimeException('Failed to create image');
        }

        //2.抗锯齿与透明度设置
        imagealphablending($img, false);
        imagesavealpha($img, true);

        //2.1 填充透明背景
        $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
        imagefill($img, 0, 0, $transparent);

        //2.2 开启混合模式进行绘制
        imagealphablending($img, true);

        //2.3 设置线条抗锯齿（GD原生支持）
        imageantialias($img, true);

        return $img;
    }
}
