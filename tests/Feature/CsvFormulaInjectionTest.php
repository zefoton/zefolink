<?php

namespace Tests\Feature;

use App\Services\AnalyticsExportService;
use App\Services\AnalyticsService;
use Tests\TestCase;

class CsvFormulaInjectionTest extends TestCase
{
    protected function service(): AnalyticsExportService
    {
        return new AnalyticsExportService(app(AnalyticsService::class));
    }

    public function test_cells_with_formula_prefix_are_neutralised(): void
    {
        $service = new class(app(AnalyticsService::class)) extends AnalyticsExportService
        {
            public function exposeSanitize(array $row): array
            {
                return $this->sanitizeCell($row);
            }
        };

        $safe = $service->exposeSanitize(['hijau', 'https://example.com', 'Chrome', 42]);

        $this->assertSame(['hijau', 'https://example.com', 'Chrome', 42], $safe);

        $dangerous = $service->exposeSanitize(['=2+2', '+cmd', '-1', '@x', "\tstart", 'ok']);

        $this->assertSame(["'=2+2", "'+cmd", "'-1", "'@x", "'\tstart", 'ok'], $dangerous);
    }

    public function test_csv_export_streams_neutralised_cells(): void
    {
        $service = $this->service();

        $sections = [[
            'name' => 'Tautan',
            'headers' => ['Kolom', 'Nilai'],
            'rows' => [['url', '=HYPERLINK("https://evil.example","klik")']],
        ]];

        $response = $service->csv('audit', $sections);
        $content = $response->getContent();

        $this->assertStringContainsString("'=HYPERLINK", $content);
        $this->assertStringNotContainsString(',=HYPERLINK', $content);
    }
}
