<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AnalyticsExportService
{
    public function __construct(protected AnalyticsService $analytics) {}

    /**
     * Build report sections (summary, trend, and per-dimension breakdowns).
     *
     * @param  array<int, string>  $linkIds
     * @return array<int, array{name: string, headers: array<int, string>, rows: array<int, array<int, string|int>>}>
     */
    public function sections(array $linkIds, string $linkType = 'shortlink', int $days = 30): array
    {
        $summary = $this->analytics->summary($linkIds, $linkType);
        $trend = $this->analytics->trend($linkIds, $days, $linkType);

        $sections = [
            [
                'name' => 'Ringkasan',
                'headers' => ['Metrik', 'Nilai'],
                'rows' => [
                    ['Total klik', $summary['total']],
                    ['Hari ini', $summary['today']],
                    ['Minggu ini', $summary['week']],
                    ['Bulan ini', $summary['month']],
                ],
            ],
            [
                'name' => 'Tren Harian',
                'headers' => ['Tanggal', 'Klik'],
                'rows' => array_map(fn ($label, $count) => [$label, $count], $trend['labels'], $trend['data']),
            ],
        ];

        foreach ([
            'Perangkat' => 'device_type',
            'Browser' => 'browser_name',
            'Sistem Operasi' => 'os_name',
            'Negara' => 'country_name',
            'Referrer' => 'referrer_domain',
        ] as $label => $column) {
            $rows = $this->analytics->breakdown($linkIds, $column, $linkType, 50)
                ->map(fn ($row) => [
                    $row->label === 'Unknown' ? 'Direct / Unknown' : $row->label,
                    $row->total,
                ])
                ->all();

            $sections[] = [
                'name' => $label,
                'headers' => [$label, 'Jumlah'],
                'rows' => $rows,
            ];
        }

        return $sections;
    }

    /**
     * Dispatch to CSV or PDF depending on the ?format= query param.
     *
     * @param  array<int, array{name: string, headers: array<int, string>, rows: array<int, array<int, string|int>>}>  $sections
     */
    public function respond(Request $request, string $basename, array $sections, string $title = 'Analytics'): Response
    {
        return $request->string('format')->toString() === 'pdf'
            ? $this->pdf($basename, $sections, $title)
            : $this->csv($basename, $sections);
    }

    /**
     * Stream a multi-section CSV report.
     *
     * @param  array<int, array{name: string, headers: array<int, string>, rows: array<int, array<int, string|int>>}>  $sections
     */
    public function csv(string $basename, array $sections): Response
    {
        $output = fopen('php://temp', 'w');

        // UTF-8 BOM so Excel recognises the encoding.
        fwrite($output, "\xEF\xBB\xBF");

        foreach ($sections as $section) {
            fputcsv($output, [$section['name']]);
            fputcsv($output, $section['headers']);
            foreach ($section['rows'] as $row) {
                fputcsv($output, $this->sanitizeCell($row));
            }
            fputcsv($output, []);
        }

        rewind($output);
        $content = stream_get_contents($output);
        fclose($output);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$basename.'-'.now()->format('Y-m-d').'.csv"',
        ]);
    }

    /**
     * Neutralise spreadsheet formula injection in exported cells. A cell that
     * starts with =, +, -, @, \t or \r is prefixed with a single quote so it is
     * treated as plain text when opened in Excel/Sheets.
     *
     * @param  array<int, string|int>  $row
     * @return array<int, string|int>
     */
    protected function sanitizeCell(array $row): array
    {
        foreach ($row as $key => $value) {
            if (is_string($value) && preg_match('/^[=+\-@\t\r]/', $value)) {
                $row[$key] = "'".$value;
            }
        }

        return $row;
    }

    /**
     * Render a styled PDF report via DomPDF.
     *
     * @param  array<int, array{name: string, headers: array<int, string>, rows: array<int, array<int, string|int>>}>  $sections
     */
    public function pdf(string $basename, array $sections, string $title): Response
    {
        $pdf = Pdf::loadView('exports.analytics', [
            'title' => $title,
            'sections' => $sections,
            'generatedAt' => now()->translatedFormat('d F Y, H:i'),
        ]);

        return $pdf->download($basename.'-'.now()->format('Y-m-d').'.pdf');
    }
}
