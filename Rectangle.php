<?php
declare(strict_types=1);

class Rectangle
{
    private float $width;
    private float $height;

    public function __construct(float $width = 1.0, float $height = 1.0)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea(): float
    {
        return $this->width * $this->height;
    }

    public function getPerimeter(): float
    {
        return 2.0 * ($this->width + $this->height);
    }
}

// Runnable demo
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $rectDefault = new Rectangle();
    $rectCustom = new Rectangle(3.5, 2.0);

    echo "Default rectangle (1 x 1)\n";
    echo "Area: " . $rectDefault->getArea() . "\n";
    echo "Perimeter: " . $rectDefault->getPerimeter() . "\n\n";

    echo "Custom rectangle (3.5 x 2.0)\n";
    echo "Area: " . $rectCustom->getArea() . "\n";
    echo "Perimeter: " . $rectCustom->getPerimeter() . "\n";
}
