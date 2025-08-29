<?php
declare(strict_types=1);

class QuadraticEquation
{
    private float $a;
    private float $b;
    private float $c;

    public function __construct(float $a, float $b, float $c)
    {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getDiscriminant(): float
    {
        return ($this->b ** 2) - (4.0 * $this->a * $this->c);
    }

    public function getRoot1(): ?float
    {
        $disc = $this->getDiscriminant();
        if ($disc < 0.0 || $this->a == 0.0) {
            return null;
        }
        return (-$this->b + sqrt($disc)) / (2.0 * $this->a);
    }

    public function getRoot2(): ?float
    {
        $disc = $this->getDiscriminant();
        if ($disc < 0.0 || $this->a == 0.0) {
            return null;
        }
        return (-$this->b - sqrt($disc)) / (2.0 * $this->a);
    }
}

// Runnable demo
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    // Example 1: Two real roots
    $q1 = new QuadraticEquation(1.0, -3.0, 2.0);
    echo "Equation: x^2 - 3x + 2 = 0\n";
    echo "Discriminant: " . $q1->getDiscriminant() . "\n";
    echo "Root1: " . var_export($q1->getRoot1(), true) . "\n";
    echo "Root2: " . var_export($q1->getRoot2(), true) . "\n\n";

    // Example 2: No real roots
    $q2 = new QuadraticEquation(1.0, 0.0, 1.0);
    echo "Equation: x^2 + 1 = 0\n";
    echo "Discriminant: " . $q2->getDiscriminant() . "\n";
    echo "Root1: " . var_export($q2->getRoot1(), true) . "\n";
    echo "Root2: " . var_export($q2->getRoot2(), true) . "\n";
}
