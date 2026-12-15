<?php

namespace App\Exports;

use App\Models\Score;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    private int $rowNumber = 0;

    /** @var string[] */
    private array $subbabTypes;

    public function __construct(private readonly array $data)
    {
        $this->subbabTypes = Score::subbabTypes();
    }

    public function collection(): Collection
    {
        return $this->data['students'];
    }

    public function title(): string
    {
        return 'Rekap Nilai Siswa';
    }

    public function headings(): array
    {
        $subbabHeadings = [];
        foreach (config('gambut.materi', []) as $index => $materi) {
            $subbabHeadings[] = 'Bab ' . ($index + 1) . ' (' . $materi['title'] . ')';
        }

        return array_merge(
            ['No', 'Nama Siswa', 'Email', 'Kelas', 'Misi Drag & Drop'],
            $subbabHeadings,
            [
                'Total Sub-Bab',
                'Evaluasi Akhir',
                'Kuis Aksi 3R',
                'Total Skor Terbaik',
                'Rata-Rata Aktivitas',
                'Jumlah Percobaan',
                'Status KKM (' . ($this->data['kkm'] ?? 75) . ')',
            ]
        );
    }

    public function map($student): array
    {
        $this->rowNumber++;

        $subbabCells = [];
        foreach ($this->subbabTypes as $type) {
            $val = $student['subbab_map'][$type] ?? null;
            $subbabCells[] = $val !== null ? $val : 0;
        }

        $statusLabel = match ($student['kkm_status']) {
            'tuntas' => 'Tuntas',
            'belum_tuntas' => 'Belum Tuntas',
            default => 'Belum Mengerjakan',
        };

        return array_merge(
            [
                $this->rowNumber,
                $student['name'],
                $student['email'],
                $student['kelas'] ?: '-',
                $student['dragdrop'],
            ],
            $subbabCells,
            [
                $student['subbab'],
                $student['evaluasi'],
                $student['quiz'],
                $student['total'],
                $student['average_score'],
                $student['attempts'],
                $statusLabel,
            ]
        );
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '183C32'],
                ],
            ],
        ];
    }
}
