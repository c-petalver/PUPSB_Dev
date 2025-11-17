<?php
namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class StatsExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithEvents
{
	protected $statistics;
	protected $headings = [];

	public function __construct(Collection $statistics)
	{
		$this->statistics = $statistics;
	}

	public function collection()
	{
		return $this->statistics;
	}

       public function map($row): array
       {
	       // If the row is a simple array, fix percentage columns and return as indexed array
	       if (is_array($row)) {
		       foreach ($row as $key => $value) {
			       if (stripos($key, 'percentage') !== false && is_numeric($value)) {
				       $row[$key] = $value / 100;
			       }
		       }
		       return array_values($row);
	       }
	       // If the row is an object (Eloquent), map as before
	       $enrollmentPercent = isset($row->enrollment_percentage) && is_numeric($row->enrollment_percentage)
		       ? (float) $row->enrollment_percentage / 100
		       : 0.0;
	       return [
		       optional($row->program)->program_type ?? 'N/A',
		       optional($row->campus)->campus_name ?? 'N/A',
		       optional($row->schoolYear)->school_year ?? 'N/A',
		       $row->enrollment_count ?? 0,
		       $enrollmentPercent,
		       $row->graduate_count ?? 0,
		       isset($row->graduate_percentage) ? ($row->graduate_percentage / 100) : 0,
		       $row->male_count ?? 0,
		       isset($row->male_percentage) ? ($row->male_percentage / 100) : 0,
		       $row->female_count ?? 0,
		       isset($row->female_percentage) ? ($row->female_percentage / 100) : 0,
	       ];
       }

	public function setHeadings(array $headings)
	{
		$this->headings = $headings;
		return $this;
	}

	public function headings(): array
	{
		return $this->headings;
	}

	public function styles(Worksheet $sheet)
	{
		return [
			1 => [
				'font' => [
					'bold' => true,
					'color' => ['rgb' => 'FFFFFF'],
				],
				'fill' => [
					'fillType' => Fill::FILL_SOLID,
					'startColor' => ['rgb' => '800000'],
				],
				'alignment' => [
					'horizontal' => Alignment::HORIZONTAL_CENTER,
					'vertical' => Alignment::VERTICAL_CENTER,
				],
			],
		];
	}

	public function columnWidths(): array
	{
		// Leave empty for auto-size in AfterSheet
		return [];
	}

	public function registerEvents(): array
	{
		return [
			AfterSheet::class => function(AfterSheet $event) {
				$worksheet = $event->sheet->getDelegate();
				$highestRow = $worksheet->getHighestRow();
				$highestColumn = $worksheet->getHighestColumn();

				// Auto-size columns dynamically
				foreach (range('A', $highestColumn) as $col) {
					$worksheet->getColumnDimension($col)->setAutoSize(true);
				}

				// Apply borders to all cells with data
				$worksheet->getStyle("A1:{$highestColumn}{$highestRow}")->applyFromArray([
					'borders' => [
						'allBorders' => [
							'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
							'color' => ['rgb' => '000000'],
						],
					],
				]);

				// Apply percentage number format to data rows (row 2 down) in column C
				if ($highestRow >= 2) {
					$worksheet->getStyle("C2:C{$highestRow}")
						->getNumberFormat()
						->setFormatCode('0.00%');
				}

				// Set right alignment for the entire column C (header and data)
				$worksheet->getStyle("C:C")
					->getAlignment()
					->setHorizontal(Alignment::HORIZONTAL_RIGHT)
					->setVertical(Alignment::VERTICAL_CENTER);
			},
		];
	}
}


