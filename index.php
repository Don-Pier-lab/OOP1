<?php

class Company {
    public $name;
    public $location;
    public $tot_employees;

    private $avg_salary_annual = 30000;
    public static $total_global_expenses = 0;

    public function __construct($name, $location, $tot_employees = 0) {
        $this->name = $name;
        $this->location = $location;
        $this->tot_employees = $tot_employees;
    }

    public function printDetails() {
        if ($this->tot_employees > 0) {
            echo "L’ufficio {$this->name} con sede in {$this->location} ha ben {$this->tot_employees} dipendenti.\n";
        } else {
            echo "L’ufficio {$this->name} con sede in {$this->location} non ha dipendenti.\n";
        }
    }

    public function calculateAndPrintAnnualExpense() {
        $annual_expense = $this->tot_employees * $this->avg_salary_annual;
        echo "L'azienda {$this->name} ha una spesa annuale per i dipendenti di: €" . number_format($annual_expense, 2, ',', '.') . "\n";
        return $annual_expense;
    }

    public function addToGlobalExpenses() {
        $annual_expense = $this->tot_employees * $this->avg_salary_annual;
        self::$total_global_expenses += $annual_expense;
    }

    public static function printGlobalTotal() {
        echo "\n==================================================\n";
        echo "SPESA TOTALE ASSOLUTA DI TUTTE LE AZIENDE: €" . number_format(self::$total_global_expenses, 2, ',', '.') . "\n";
        echo "==================================================\n";
    }
}

$company1 = new Company("Aulab", "Italia", 50);
$company2 = new Company("TechCorp", "Stati Uniti", 120);
$company3 = new Company("EcoSolutions", "Germania", 0);
$company4 = new Company("DesignStudio", "Francia", 15);
$company5 = new Company("StartupX", "Spagna");

$companies = [$company1, $company2, $company3, $company4, $company5];

echo "--- DETTAGLI AZIENDE ---\n";
foreach ($companies as $company) {
    $company->printDetails();
}
echo "\n";

echo "--- SPESE ANNUALI SINGOLE ---\n";
foreach ($companies as $company) {
    $company->calculateAndPrintAnnualExpense();
}

foreach ($companies as $company) {
    $company->addToGlobalExpenses();
}

Company::printGlobalTotal();