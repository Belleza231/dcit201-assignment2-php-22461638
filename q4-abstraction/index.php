<?php
declare(strict_types=1);

// Name: Gifty Ntow
// Student ID: 22461638
// Question 4: Abstraction

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filename = $basename . '.' . $e->getFileExtension();
    $filepath = $outputFolder . '/' . $filename;

    file_put_contents($filepath, $e->export($rows));

    return $filepath;
}

echo "STUDENT REPORT EXPORT SYSTEM\n";
echo "============================\n\n";

$rows = [
    [
        'Student' => 'Gifty Ntow',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student' => 'Ama Mensah',
        'Course' => 'DCIT 201',
        'Score' => 78
    ],
    [
        'Student' => 'Kofi Asare',
        'Course' => 'DCIT 201',
        'Score' => 92
    ]
];

$csvExporter = new CsvExporter(
    'Student Lab Scores',
    '2026-12-28'
);

$markdownExporter = new MarkdownExporter(
    'Student Lab Scores',
    '2026-12-28'
);

// CSV export
echo "CSV REPORT\n";
echo "----------\n";
echo $csvExporter->export($rows) . PHP_EOL;

// Markdown export
echo "\nMARKDOWN REPORT\n";
echo "---------------\n";
echo $markdownExporter->export($rows) . PHP_EOL;

// Save both reports
echo "\nSAVING REPORTS\n";

$csvFile = saveReport($csvExporter, $rows, 'student_scores');
$markdownFile = saveReport($markdownExporter, $rows, 'student_scores');

echo "CSV saved to: " . $csvFile . PHP_EOL;
echo "Markdown saved to: " . $markdownFile . PHP_EOL;

// Test abstract class
echo "\nABSTRACTION TEST\n";

try {
    $test = new ReportExporter('Test Report', '2026-12-28');
} catch (Throwable $error) {
    echo "Cannot instantiate ReportExporter: ";
    echo $error->getMessage() . PHP_EOL;
}

echo "\nTEST COMPLETED\n";