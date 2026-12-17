<?php

declare(strict_types=1);

/**
 * Name: YOUR_FULL_NAME
 * Student ID: 22457571
 * Question: 4 - Abstraction (Report Exporters)
 */

interface Exportable
{
    /** @param array<int, array<string, mixed>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {
    }

    /** @param array<int, string> $columns */
    abstract protected function formatHeader(array $columns): string;

    /** @param array<string, mixed> $row */
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Total records: {$count} - " . $this->stamp($this->date);
    }

    /** @param array<int, array<string, mixed>> $rows */
    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . "\n" . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            static fn(string $col): string => self::escapeCsv((string) $col),
            $columns
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static fn(mixed $val): string => self::escapeCsv((string) $val),
            $row
        ));
    }

    private static function escapeCsv(string $value): string
    {
        if (strpbrk($value, ",\"\n\r") !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }

        return $value;
    }
}

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}\n\n";
        if ($columns === []) {
            return $heading . '_No data available._';
        }

        $headerRow = '/ ' . implode(' / ', array_map('strval', $columns)) . ' /';
        $separator = '/ ' . implode(' / ', array_fill(0, count($columns), '---')) . ' /';

        return $heading . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(static fn(mixed $val): string => (string) $val, $row);
        return '/ ' . implode(' / ', $cells) . ' /';
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . '*';
    }
}

/** @param array<int, array<string, mixed>> $rows */
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir) && !mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
        throw new RuntimeException("Failed to create output directory: {$outputDir}");
    }

    $extension = ltrim($e->getFileExtension(), '.');
    $filePath = $outputDir . '/' . $basename . '.' . $extension;
    $content = $e->export($rows);

    if (file_put_contents($filePath, $content . PHP_EOL) === false) {
        throw new RuntimeException("Failed to write report to: {$filePath}");
    }

    return 'output/' . $basename . '.' . $extension;
}

// --- Testing ---
$scores = [
    ['Student' => 'Ama Mensah', 'Score' => 88],
    ['Student' => 'Kwame Boateng', 'Score' => 74],
    ['Student' => 'Esi Nyarko', 'Score' => 91],
    ['Student' => 'Kofi Asante', 'Score' => 65],
];

$csvExporter = new CsvExporter('DCIT 201 Lab 1 Scores', '2026-12-17');
$mdExporter = new MarkdownExporter('DCIT 201 Lab 1 Scores', '2026-12-17');

echo "=== CSV EXPORT ===\n";
echo $csvExporter->export($scores) . "\n\n";

echo "=== MARKDOWN EXPORT ===\n";
echo $mdExporter->export($scores) . "\n\n";

$csvPath = saveReport($csvExporter, $scores, 'lab1-scores');
$mdPath = saveReport($mdExporter, $scores, 'lab1-scores');

echo "Saved CSV to: {$csvPath}\n";
echo "Saved MD to: {$mdPath}\n\n";

// Attempt to instantiate abstract class ReportExporter
try {
    // @phpstan-ignore-next-line
    new ReportExporter('Test', '2026-12-17');
} catch (Throwable $e) {
    echo "Abstract class instantiation caught: {$e->getMessage()}\n";
}