<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        .header { text-align: center; border-bottom: 2px solid #334155; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header p { margin: 3px 0; }
        .meta { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px; vertical-align: top; }
        th { background: #e2e8f0; }
        h2 { font-size: 14px; margin: 16px 0 8px; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $setting->nama_instansi }}</h1>
        <p>{{ $setting->alamat ?: '-' }}</p>
    </div>

    <div class="meta">
        <strong>Nomor Surat:</strong> {{ $nomorSurat }}<br>
        <strong>Kode Instansi:</strong> {{ $kodeInstansi }}<br>
        <strong>Kode Tiket:</strong> {{ $tiket }}<br>
        <strong>Periode:</strong> {{ $periodeLabel }}<br>
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }}<br>
        <strong>Nama Pembuat Laporan:</strong> {{ $penginput->name }} ({{ ucfirst($penginput->role) }})
    </div>

    <h2>Rincian Data Obat</h2>
    <table>
        <thead><tr><th>Kode</th><th>Nama Obat</th><th>Kategori</th><th>Satuan</th><th>Stok</th><th>Minimum</th><th>Kedaluwarsa</th></tr></thead>
        <tbody>
            @foreach($obats as $obat)
            <tr>
                <td>{{ $obat->kode_obat }}</td><td>{{ $obat->nama_obat }}</td><td>{{ $obat->kategori ?: '-' }}</td><td>{{ $obat->satuan }}</td><td>{{ $obat->stok }}</td><td>{{ $obat->stok_minimum }}</td><td>{{ $obat->tanggal_kedaluwarsa?->format('d/m/Y') ?: '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Rincian Mutasi Stok</h2>
    <table>
        <thead><tr><th>Tanggal</th><th>Obat</th><th>Tipe</th><th class="text-right">Jumlah</th><th>Nama Penginput / Role</th><th>Keterangan</th></tr></thead>
        <tbody>
            @forelse($movements as $movement)
            <tr><td>{{ $movement->created_at->format('d/m/Y H:i') }}</td><td>{{ $movement->obat?->nama_obat ?: '-' }}</td><td>{{ ucfirst($movement->tipe) }}</td><td class="text-right">{{ $movement->jumlah }}</td><td>{{ $movement->user?->name ?: '-' }}{{ $movement->user ? ' (' . ucfirst($movement->user->role) . ')' : '' }}</td><td>{{ $movement->keterangan ?: '-' }}</td></tr>
            @empty
            <tr><td colspan="6" style="text-align:center">Tidak ada mutasi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($estimasiPilihan === 'kebutuhan_restok')
    <h2>Estimasi Kebutuhan Restok</h2>
    <table><thead><tr><th>Nama Obat</th><th class="text-right">Unit Perlu Direstok</th></tr></thead><tbody>@foreach($estimasi as $item)<tr><td>{{ $item['nama_obat'] }}</td><td class="text-right">{{ $item['nilai'] }}</td></tr>@endforeach</tbody></table>
    @elseif($estimasiPilihan === 'perputaran_stok')
    <h2>Estimasi Perputaran Stok</h2>
    <table><thead><tr><th>Nama Obat</th><th class="text-right">Masuk</th><th class="text-right">Keluar</th><th class="text-right">Total Unit</th></tr></thead><tbody>@foreach($estimasi as $item)<tr><td>{{ $item['nama_obat'] }}</td><td class="text-right">{{ $item['masuk'] }}</td><td class="text-right">{{ $item['keluar'] }}</td><td class="text-right">{{ $item['total'] }}</td></tr>@endforeach</tbody></table>
    @endif
</body>
</html>
