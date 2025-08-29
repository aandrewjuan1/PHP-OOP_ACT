<?php

declare(strict_types=1);

class Course
{
    public const PRICE_PHP = 1450.0;
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return self::PRICE_PHP;
    }
}

class Student
{
    private string $fullName;
    /** @var array<string,Course> */
    private array $courses = [];

    public function __construct(string $fullName)
    {
        $this->fullName = $fullName;
    }

    public function getName(): string
    {
        return $this->fullName;
    }

    public function addCourse(Course $course): void
    {
        $this->courses[$course->getName()] = $course;
    }

    public function removeCourse(string $courseName): bool
    {
        if (isset($this->courses[$courseName])) {
            unset($this->courses[$courseName]);
            return true;
        }
        return false;
    }

    /** @return Course[] */
    public function getCourses(): array
    {
        return array_values($this->courses);
    }

    public function getTotalEnrollmentFee(): float
    {
        $total = 0.0;
        foreach ($this->courses as $course) {
            $total += $course->getPrice();
        }
        return $total;
    }
}

// Runnable demo
if (basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $student = new Student('Juan Dela Cruz');
    $student->addCourse(new Course('Math 101'));
    $student->addCourse(new Course('English 101'));
    $student->addCourse(new Course('Science 101'));

    // Drop a course to demonstrate deletion
    $student->removeCourse('English 101');

    echo "Student: {$student->getName()}\n";
    echo "Enrolled courses:\n";
    foreach ($student->getCourses() as $c) {
        echo " - {$c->getName()} (".number_format($c->getPrice(), 2)." PHP)\n";
    }
    echo "Total enrollment fee: ".number_format($student->getTotalEnrollmentFee(), 2)." PHP\n";
}
