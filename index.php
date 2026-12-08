<?php

declare(strict_types=1);

// Import classes using namespaces
use App\Models\Student;
use App\Models\Product;
use App\Models\Invoice;
use App\Services\StudentService;
use App\Services\Validator;
use App\Support\Validator as SupportValidator;
use App\Support\Money;

// Third-party Composer library
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

// ONE REQUIRE STATEMENT FOR ALL PROJECT CLASSES
require __DIR__ . '/vendor/autoload.php';

// The original Week 13 project used 1 manual require
// statement for its class file. It has now been replaced
// by the single Composer autoload require above.

// MONOLOG LOGGER
$logger = new Logger('week15');
$logger->pushHandler(
    new StreamHandler(__DIR__ . '/app.log', Logger::INFO)
);

echo "===== WEEK 15: PHP NAMESPACES =====<br><br>";

// STUDENT FACTORY METHODS
echo "===== STUDENT FACTORY METHODS =====<br>";

$student1 = Student::fromArray([
    'name' => 'Joy Ann',
    'year' => 2
]);

$student2 = Student::freshman('Joy Ann');

echo $student1->describe() . "<br>";
echo "Created At: " . $student1->getCreatedAt() . "<br>";

echo $student2->describe() . "<br>";


// STUDENT SERVICE
echo "<br>===== STUDENT VALIDATION =====<br>";

$studentService = new StudentService();

$student3 = $studentService->createStudent(
    'Allison',
    2
);

if ($student3 !== null) {
    echo $student3->describe() . "<br>";
} else {
    echo "Invalid student information.<br>";
}


// TWO VALIDATOR CLASSES WITH THE SAME NAME
echo "<br>===== NAME COLLISION AND ALIAS =====<br>";

$studentValidator = new Validator();
$emailValidator = new SupportValidator();

echo "Name Validation: ";

echo $studentValidator->validateName('Joy Ann')
    ? "Valid<br>"
    : "Invalid<br>";

echo "Email Validation: ";

echo $emailValidator->checkEmail('joyann@gmail.com')
    . "<br>";


// STATIC METHODS
echo "<br>===== STATIC UTILITY METHODS =====<br>";

echo Money::format(1500) . "<br>";

echo "Discounted Price: "
    . Money::format(
        Money::calculateDiscount(2000, 10)
    ) . "<br>";

echo "Email Check: ";

echo Money::validateEmail('student@gmail.com')
    ? "Valid Email<br>"
    : "Invalid Email<br>";


// INVOICE
echo "<br>===== INVOICE =====<br>";

$invoice = new Invoice(3500);

echo "Invoice Total: "
    . $invoice->receipt() . "<br>";


// PRODUCT
echo "<br>===== PRODUCT =====<br>";

$product = new Product('Laptop', 25000);

echo $product->discountedPrice(10) . "<br>";


// DATETIME
echo "<br>===== DATE AND TIME =====<br>";

$date = new \DateTime();

echo $date->format('F d, Y h:i A') . "<br>";


// THIRD-PARTY LIBRARY: MONOLOG
echo "<br>===== COMPOSER PACKAGE =====<br>";

$logger->info('Week 15 namespace activity executed.');

echo "Monolog successfully recorded the activity.<br>";

echo "<br>===== END OF PROGRAM =====<br>";

?>
