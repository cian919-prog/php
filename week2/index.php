<?php
class Student{

    public int $studentNummer;
    public string $name;
    public string $cohort;
    public DateTime $dateOfBirth;
    public int $length;

    public function getAge() : int{
        $newDateTime = new DateTime();

        $diffrence = $newDateTime->diff($this->dateOfBirth);
        $currentYear = $diffrence -> y;
        return $currentYear;

    }

 
};
$yannick = new Student();
$yannick->name = "ragbaar";
$yannick->studentNummer = 123456;   
$yannick->dateOfBirth = new DateTime("1967-11-11");
echo $yannick->getAge();

?>
