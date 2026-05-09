<?php
/**
 * Created by PhpStorm
 * User: JianJia.Zhou
 * DateTime: 2026-05-08 17:33
 *
 * @description
 */
declare(strict_types=1);

namespace Xiansin\SealUtil;
class ArcText
{

    /**
     * 构造函数
     *
     * @param float $xc         圆心X坐标
     * @param float $yc         圆心Y坐标
     * @param float $radius     半径
     * @param float $startAngle 起始角度（度数）
     * @param float $endAngle   结束角度（度数）
     */
    public function __construct(
        private readonly float $xc,
        private readonly float $yc,
        private readonly float $radius,
        private float          $startAngle = 0,
        private float          $endAngle = 360,
        public ?SealFont       $font = null
    )
    {
        $this->startAngle = deg2rad($startAngle);
        $this->endAngle = deg2rad($endAngle);
    }

    /**
     * 方法1：按角度均匀分布文字
     *
     * @return array 每个文字的位置和角度信息
     */
    public function distributeByAngle(): array
    {
        $texts = mb_str_split($this->font->fontText);
        $count = count($texts);
        if ($count == 0) return [];

        $result = [];
        $angleStep = $count > 1 ? ($this->endAngle - $this->startAngle) / ($count - 1) : 0;
        $fontFile = $this->font->getFontPath();
        $fontSize = $this->font->fontSize;

        for ($i = 0; $i < $count; $i++) {
            $angle = $this->startAngle + $i * $angleStep;
            $theta = round(rad2deg($angle), 2);

            // 文字沿圆弧切线方向旋转，并保持正向可读
            $rotation = $this->computeReadableTangentAngle($angle);

            // 按旋转角计算字形外接框
            $result = $this->getCharArr($fontSize, $rotation, $fontFile, $texts[$i], $angle, $theta, $result);
        }

        return $result;
    }

    /**
     * 方法1-内圈：按角度均匀分布文字（文字方向反向）
     *
     * @return array 每个文字的位置和角度信息
     */
    public function distributeInnerByAngle(): array
    {
        $texts = mb_str_split($this->font->fontText);
        $texts = array_reverse($texts);
        $count = count($texts);
        if ($count == 0) return [];

        $result = [];
        $angleStep = $count > 1 ? ($this->endAngle - $this->startAngle) / ($count - 1) : 0;
        $fontFile = $this->font->getFontPath();
        $fontSize = $this->font->fontSize;
        $prevRotation = null;
        for ($i = 0; $i < $count; $i++) {
            $angle = $this->startAngle + $i * $angleStep;
            $theta = round(rad2deg($angle), 2);

            // 内圈文字使用反向切线角，并做连续角展开避免 -180/180 跳变
            $rotation = $this->computeReadableTangentAngle($angle) + 180;
            if ($prevRotation !== null) {
                while (($rotation - $prevRotation) > 180) {
                    $rotation -= 360;
                }
                while (($rotation - $prevRotation) < -180) {
                    $rotation += 360;
                }
            }
            $prevRotation = $rotation;

            // 按旋转角计算字形外接框
            $result = $this->getCharArr($fontSize, $rotation, $fontFile, $texts[$i], $angle, $theta, $result);
        }

        return $result;
    }

    /**
     * 按椭圆参数角均匀分布文字
     * @param float $a 椭圆半长轴
     * @param float $b 椭圆半短轴
     * @param bool $reverse 是否反向文字（内圈常用）
     * @return array 每个文字的位置和角度信息
     */
    public function distributeByEllipseAngle($a, $b, $reverse = false): array
    {
        $texts = mb_str_split($this->font->fontText);
        $count = count($texts);
        if ($count === 0) return [];

        $result = [];
        $angleStep = $count > 1 ? ($this->endAngle - $this->startAngle) / ($count - 1) : 0;
        $fontFile = $this->font->getFontPath();
        $fontSize = $this->font->fontSize;

        for ($i = 0; $i < $count; $i++) {
            $t = $this->startAngle + $i * $angleStep; // 椭圆参数角（弧度）

            // 椭圆参数方程
            $centerX = $this->xc + $a * cos($t);
            $centerY = $this->yc + $b * sin($t);

            // 切线向量：dx/dt, dy/dt
            $dx = -$a * sin($t);
            $dy =  $b * cos($t);

            // GD 角度：逆时针为正，屏幕Y向下，所以取负号
            $rotation = -rad2deg(atan2($dy, $dx));
            if ($reverse) {
                $rotation += 180.0;
            }
            $rotation = $this->normalizeDegree($rotation);

            // 用旋转后的外接框反推绘制基线点，让字中心落在(centerX, centerY)
            $bbox = imagettfbbox($fontSize, $rotation, $fontFile, $texts[$i]);
            $xs = [$bbox[0], $bbox[2], $bbox[4], $bbox[6]];
            $ys = [$bbox[1], $bbox[3], $bbox[5], $bbox[7]];
            $minX = min($xs); $maxX = max($xs);
            $minY = min($ys); $maxY = max($ys);
            $bboxCenterX = ($minX + $maxX) / 2.0;
            $bboxCenterY = ($minY + $maxY) / 2.0;

            $drawX = $centerX - $bboxCenterX;
            $drawY = $centerY - $bboxCenterY;

            $result[] = [
                'text' => $texts[$i],
                'x' => round($centerX, 2),
                'y' => round($centerY, 2),
                'drawX' => intval($drawX),
                'drawY' => intval($drawY),
                'angle' => round($rotation, 2),
                'theta' => round(rad2deg($t), 2),
                'width' => round($maxX - $minX, 2),
                'height' => round($maxY - $minY, 2),
            ];
        }

        return $result;
    }

    public function distributeByInnerEllipseAngle($a, $b, $reverse = false): array
    {
        $texts = mb_str_split($this->font->fontText);
        $texts = array_reverse($texts);
        $count = count($texts);
        if ($count === 0) return [];

        $result = [];
        $angleStep = $count > 1 ? ($this->endAngle - $this->startAngle) / ($count - 1) : 0;
        $fontFile = $this->font->getFontPath();
        $fontSize = $this->font->fontSize;

        for ($i = 0; $i < $count; $i++) {
            $t = $this->startAngle + $i * $angleStep; // 椭圆参数角（弧度）

            // 椭圆参数方程
            $centerX = $this->xc + $a * cos($t);
            $centerY = $this->yc + $b * sin($t);

            // 切线向量：dx/dt, dy/dt
            $dx = -$a * sin($t);
            $dy =  $b * cos($t);

            // GD 角度：逆时针为正，屏幕Y向下，所以取负号
            $rotation = -rad2deg(atan2($dy, $dx));
            if ($reverse) {
                $rotation += 180.0;
            }
            $rotation = $this->normalizeDegree($rotation)+180;

            // 用旋转后的外接框反推绘制基线点，让字中心落在(centerX, centerY)
            $bbox = imagettfbbox($fontSize, $rotation, $fontFile, $texts[$i]);
            $xs = [$bbox[0], $bbox[2], $bbox[4], $bbox[6]];
            $ys = [$bbox[1], $bbox[3], $bbox[5], $bbox[7]];
            $minX = min($xs); $maxX = max($xs);
            $minY = min($ys); $maxY = max($ys);
            $bboxCenterX = ($minX + $maxX) / 2.0;
            $bboxCenterY = ($minY + $maxY) / 2.0;

            $drawX = $centerX - $bboxCenterX;
            $drawY = $centerY - $bboxCenterY;

            $result[] = [
                'text' => $texts[$i],
                'x' => round($centerX, 2),
                'y' => round($centerY, 2),
                'drawX' => intval($drawX),
                'drawY' => intval($drawY),
                'angle' => round($rotation, 2),
                'theta' => round(rad2deg($t), 2),
                'width' => round($maxX - $minX, 2),
                'height' => round($maxY - $minY, 2),
            ];
        }

        return $result;
    }


    /**
     * 计算沿圆弧切线且保持正向可读的文字旋转角
     *
     * @param float $angleRad 当前点对应的圆心角（弧度）
     * @return float GD可用的旋转角（度）
     */
    private function computeReadableTangentAngle(float $angleRad): float
    {
        // 屏幕坐标下切线角（弧度），再转换为GD角度方向
        $rotation = -rad2deg($angleRad + M_PI_2);

        // 归一化到 [-180, 180)
        return $this->normalizeDegree($rotation);
    }

    /**
     * 将角度归一化到 [-180, 180)
     *
     * @param float $degree 角度
     * @return float 归一化后的角度
     */
    private function normalizeDegree(float $degree): float
    {
        while ($degree >= 180) {
            $degree -= 360;
        }
        while ($degree < -180) {
            $degree += 360;
        }

        return $degree;
    }

    /**
     * @create       JianJia.Zhou<z656123456@gmail.com>
     * @param int         $fontSize
     * @param float       $rotation
     * @param string|null $fontFile
     * @param string      $char
     * @param float|int   $angle
     * @param float       $theta
     * @param array       $result
     * @return array
     */
    public function getCharArr(int $fontSize, float $rotation, ?string $fontFile, string $char, float|int $angle, float $theta, array $result): array
    {
        $bbox = imagettfbbox($fontSize, $rotation, $fontFile, $char);
        $xs = [$bbox[0], $bbox[2], $bbox[4], $bbox[6]];
        $ys = [$bbox[1], $bbox[3], $bbox[5], $bbox[7]];
        $minX = min($xs);
        $maxX = max($xs);
        $minY = min($ys);
        $maxY = max($ys);
        $bboxCenterX = ($minX + $maxX) / 2;
        $bboxCenterY = ($minY + $maxY) / 2;

        // 计算字形相对中心在径向外法线上的最大投影，用于“内切圆弧”
        $normalX = cos($angle);
        $normalY = sin($angle);
        $outerExtent = max(
            ($bbox[0] - $bboxCenterX) * $normalX + ($bbox[1] - $bboxCenterY) * $normalY,
            ($bbox[2] - $bboxCenterX) * $normalX + ($bbox[3] - $bboxCenterY) * $normalY,
            ($bbox[4] - $bboxCenterX) * $normalX + ($bbox[5] - $bboxCenterY) * $normalY,
            ($bbox[6] - $bboxCenterX) * $normalX + ($bbox[7] - $bboxCenterY) * $normalY
        );

        // 将文字中心沿半径向圆心偏移，使文字最外侧刚好与圆弧内切
        $centerRadius = $this->radius - $outerExtent;
        $centerX = $this->xc + $centerRadius * $normalX;
        $centerY = $this->yc + $centerRadius * $normalY;

        // imagettftext 的 x/y 是文字基线起点，反推绘制坐标
        $drawX = $centerX - $bboxCenterX;
        $drawY = $centerY - $bboxCenterY;

        $result[] = [
            'text'         => $char,
            'x'            => round($centerX, 2),
            'y'            => round($centerY, 2),
            'drawX'        => round($drawX, 2),
            'drawY'        => round($drawY, 2),
            'angle'        => round($rotation, 2),
            'theta'        => $theta,
            'centerRadius' => round($centerRadius, 2),
            'width'        => round($maxX - $minX, 2),
            'height'       => round($maxY - $minY, 2)
        ];
        return $result;
    }

}
