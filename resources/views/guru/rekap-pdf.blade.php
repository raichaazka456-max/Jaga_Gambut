<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Rekap Nilai Siswa - Jaga Gambut</title>
  <style>
    * { box-sizing: border-box; }
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 10px;
      color: #18352e;
      margin: 18px;
    }
    .header {
      border-bottom: 2px solid #183c32;
      padding-bottom: 10px;
      margin-bottom: 12px;
    }
    .header h1 {
      margin: 0 0 4px;
      font-size: 16px;
      color: #183c32;
    }
    .header p {
      margin: 2px 0;
      color: #55685f;
      font-size: 9px;
    }
    .summary-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 12px;
    }
    .summary-table td {
      border: 1px solid #d5e0d3;
      background: #f5f7f1;
      padding: 6px 8px;
      width: 25%;
    }
    .summary-label {
      display: block;
      font-size: 8px;
      color: #60736a;
      text-transform: uppercase;
    }
    .summary-value {
      font-size: 13px;
      font-weight: bold;
      color: #183c32;
    }
    table.data {
      width: 100%;
      border-collapse: collapse;
    }
    table.data th {
      background: #183c32;
      color: #ffffff;
      text-align: left;
      padding: 6px 5px;
      font-size: 8.5px;
      border: 1px solid #183c32;
    }
    table.data td {
      padding: 5px;
      border: 1px solid #d9e1d6;
      font-size: 9px;
    }
    table.data tr:nth-child(even) td {
      background: #f9faf6;
    }
    .num { text-align: center; }
    .badge {
      display: inline-block;
      padding: 2px 6px;
      border-radius: 3px;
      font-size: 8px;
      font-weight: bold;
    }
    .badge-tuntas { background: #d5e3ae; color: #18352e; }
    .badge-belum { background: #f1d4c9; color: #71392d; }
    .badge-kosong { background: #eef1eb; color: #60736a; }
    .footer {
      margin-top: 14px;
      font-size: 8.5px;
      color: #60736a;
      text-align: right;
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Laporan Rekap Nilai Siswa — Jaga Gambut</h1>
    <p>Dicetak oleh: <strong>{{ $guru->name }}</strong> &bull; Tanggal cetak: {{ $printedAt->format('d M Y H:i') }} &bull; KKM: {{ $kkm }}</p>
    @if(($filters['search'] ?? '') !== '' || ($filters['kelas'] ?? '') !== '' || (($filters['status'] ?? 'all') !== 'all'))
      <p>
        Filter aktif:
        @if(($filters['search'] ?? '') !== '') Pencarian "{{ $filters['search'] }}" @endif
        @if(($filters['kelas'] ?? '') !== '') &bull; Kelas: {{ $filters['kelas'] === '__none__' ? 'Tanpa Kelas' : $filters['kelas'] }} @endif
        @if(($filters['status'] ?? 'all') !== 'all') &bull; Status: {{ $filters['status'] }} @endif
      </p>
    @endif
  </div>

  <table class="summary-table">
    <tr>
      <td><span class="summary-label">Jumlah Siswa</span><span class="summary-value">{{ $studentCount }}</span></td>
      <td><span class="summary-label">Siswa Tuntas (KKM {{ $kkm }})</span><span class="summary-value">{{ $tuntasCount }}</span></td>
      <td><span class="summary-label">Total Skor Tersimpan</span><span class="summary-value">{{ $totalStoredScores }}</span></td>
      <td><span class="summary-label">Rata-Rata Total Terbaik</span><span class="summary-value">{{ $students->avg('total') ? number_format($students->avg('total'), 1) : '0.0' }}</span></td>
    </tr>
  </table>

  <table class="data">
    <thead>
      <tr>
        <th class="num">#</th>
        <th>Nama Siswa</th>
        <th>Email</th>
        <th>Kelas</th>
        <th class="num">Misi</th>
        <th class="num">Sub-Bab</th>
        <th class="num">Evaluasi</th>
        <th class="num">Kuis 3R</th>
        <th class="num">Total</th>
        <th class="num">Rata-Rata</th>
        <th class="num">Coba</th>
        <th>Status KKM</th>
      </tr>
    </thead>
    <tbody>
      @forelse($students as $student)
        <tr>
          <td class="num">{{ $loop->iteration }}</td>
          <td><strong>{{ $student['name'] }}</strong></td>
          <td>{{ $student['email'] }}</td>
          <td>{{ $student['kelas'] ?: '-' }}</td>
          <td class="num">{{ $student['dragdrop'] }}</td>
          <td class="num">{{ $student['subbab'] }} ({{ $student['subbab_done'] }}/{{ $subbabCount }})</td>
          <td class="num">{{ $student['evaluasi'] }}</td>
          <td class="num">{{ $student['quiz'] }}</td>
          <td class="num"><strong>{{ $student['total'] }}</strong></td>
          <td class="num">{{ $student['average_score'] }}</td>
          <td class="num">{{ $student['attempts'] }}</td>
          <td>
            @if($student['kkm_status'] === 'tuntas')
              <span class="badge badge-tuntas">Tuntas</span>
            @elseif($student['kkm_status'] === 'belum_tuntas')
              <span class="badge badge-belum">Belum Tuntas</span>
            @else
              <span class="badge badge-kosong">Belum Mengerjakan</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="12" class="num">Tidak ada data siswa yang sesuai filter.</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="footer">
    Jaga Gambut &bull; Media Edukasi Interaktif Ekosistem Lahan Basah
  </div>
</body>
</html>
