<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class ReportSeeder extends Seeder
{
    public function run()
    {
        $units = Unit::pluck('id')->toArray();

        $reports = [
            [
                'report_id' => 'RPT-2024001',
                'title' => 'Q1 2024 Ratings Report',
                'unit_id' => $units[0] ?? null,
                'type' => 'ratings',
                'date_range_start' => '2024-01-01',
                'date_range_end' => '2024-03-31',
                'format' => 'pdf',
                'config' => json_encode(['include_charts' => true, 'include_tables' => true, 'include_summary' => true]),
                'status' => 'generated',
                'file_size' => 2450000,
                'created_by' => 1,
                'created_at' => now()->subDays(5),
            ],
            [
                'report_id' => 'RPT-2024002',
                'title' => 'Student Feedback Analysis',
                'unit_id' => $units[1] ?? null,
                'type' => 'feedback',
                'date_range_start' => '2024-02-01',
                'date_range_end' => '2024-04-15',
                'format' => 'excel',
                'config' => json_encode(['include_charts' => false, 'include_tables' => true, 'include_summary' => true]),
                'status' => 'generated',
                'file_size' => 890000,
                'created_by' => 1,
                'created_at' => now()->subDays(3),
            ],
            [
                'report_id' => 'RPT-2024003',
                'title' => 'Unit Performance Summary',
                'unit_id' => null,
                'type' => 'unit_analysis',
                'date_range_start' => '2024-01-01',
                'date_range_end' => '2024-06-30',
                'format' => 'pdf',
                'config' => json_encode(['include_charts' => true, 'include_tables' => true, 'include_summary' => true]),
                'status' => 'pending',
                'file_size' => null,
                'created_by' => 1,
                'created_at' => now()->subDay(),
            ],
            [
                'report_id' => 'RPT-2024004',
                'title' => 'Monthly Summary March 2024',
                'unit_id' => $units[2] ?? null,
                'type' => 'monthly_summary',
                'date_range_start' => '2024-03-01',
                'date_range_end' => '2024-03-31',
                'format' => 'csv',
                'config' => json_encode(['include_charts' => false, 'include_tables' => true, 'include_summary' => false]),
                'status' => 'generated',
                'file_size' => 120000,
                'created_by' => 1,
                'created_at' => now()->subDays(10),
            ],
            [
                'report_id' => 'RPT-2024005',
                'title' => 'Custom Report - Lab Facilities',
                'unit_id' => $units[0] ?? null,
                'type' => 'custom',
                'date_range_start' => '2024-04-01',
                'date_range_end' => '2024-04-20',
                'format' => 'pdf',
                'config' => json_encode(['include_charts' => true, 'include_tables' => true, 'include_summary' => true]),
                'status' => 'failed',
                'file_size' => null,
                'created_by' => 1,
                'created_at' => now()->subHours(6),
            ],
        ];

        foreach ($reports as $report) {
            Report::create($report);
        }
    }
}
