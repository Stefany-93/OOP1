<?php

class Company {
    public $name;
    public $location;
    public $tot_employees;
    public static $monthly_budget = 10000;
    public static $tot = 0;

    public function __construct($name, $location, $tot_employees){
        $this->name = $name;
        $this->location = $location;
        $this->tot_employees = $tot_employees;
    }

    public function checkEmployees($x, $y){
        if($x > $y){
            return true;
        }
        return false;
    }

    public function howManyEmployees($number = 0){
        if($this->checkEmployees($this->tot_employees, $number)){
            echo "L’azienda $this->name con sede a $this->location ha ben $this->tot_employees dipendenti. \n";
        }else{
            echo "L’azienda $this->name con sede a $this->location non ha dipendenti. \n";
        }
    }

    public function totAnnualBudget($z){
        return $this->tot_employees * (self::$monthly_budget * $z);
    }

    public function sayBudget($mesi = 12){
        echo "L’azienda $this->name ha una spesa annuale di " .$this->totAnnualBudget($mesi) . " euro.\n";
    }

    public function totBudget($mesi = 12){
        return self::$tot += $this->totAnnualBudget($mesi);
    }

    public static function sayTotBudget(){
        echo "Le aziende menzionate hanno in tutto una spesa annuale di " . self::$tot . "euro. \n";
    }
}

$company1 = new Company("Ferrero", "Alba", 47517);
$company2 = new Company("Fabbri", "Bologna", 167);
$company3 = new Company("Ferrari", "Maranello", 5435);
$company4 = new Company("Aulab", "Bari", 50);
$company5 = new Company("Gigino lo zozzone", "Montagnola", 0);

$company1->howManyEmployees();
$company2->howManyEmployees();
$company3->howManyEmployees();
$company4->howManyEmployees();
$company5->howManyEmployees();

$company1->sayBudget();
$company2->sayBudget();
$company3->sayBudget();
$company4->sayBudget();
$company5->sayBudget();

$company1->totBudget();
$company2->totBudget();
$company3->totBudget();
$company4->totBudget();
$company5->totBudget();
Company::sayTotBudget();

