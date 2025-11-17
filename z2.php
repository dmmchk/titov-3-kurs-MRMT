<?php
class Student {
    public $name;
    public $grades;

    public function __construct($name) {
        $this->name = $name;
        $this->grades = []; // Инициализация массива оценок
    }


    public function addGrade($grade) {
        $this->grades[] = $grade;
    }


    public function getAverage() {
        if (count($this->grades) === 0) {
            return 0; // Если оценок нет, возвращаем 0
        }
        $sum = array_sum($this->grades);
        return $sum / count($this->grades);
    }


    public function getInfo() {
        return "Студент: {$this->name}, оценки: " . implode(', ', $this->grades) . 
               ", средний балл: " . $this->getAverage();
    }
}

$student = new Student("Мария");
$student->addGrade(5);
$student->addGrade(4);
$student->addGrade(5);

echo $student->getAverage(); // Выводит средний балл
?>