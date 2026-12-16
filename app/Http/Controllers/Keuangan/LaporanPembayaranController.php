<?php

namespace App\Http\Controllers\Keuangan;

use App\Exports\Keuangan\LaporanPembayaranExport;
use App\Http\Controllers\Controller;
use App\Models\Sekolah;
use App\Services\Keuangan\LaporanPembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class LaporanPembayaranController extends Controller
{
    public function unduh(Request $request, LaporanPembayaran $laporan): Response
    {
        $data = $request->validate([
            'format' => ['required', Rule::in(['csv', 'xlsx', 'pdf'])],
            'tahun_ajaran_id' => ['nullable', 'integer'],
            'jenis' => ['nullable', 'integer'],
            'rombel_id' => ['nullable', 'integer'],
            'status' => ['nullable', Rule::in(array_keys(LaporanPembayaran::STATUS))],
        ]);

        $hasil = $laporan->susun($data);
        $kode = str_replace('/', '-', $hasil['tahunAjaran']?->kode ?? 'semua');
        $nama = "laporan-pembayaran-{$kode}";

        if ($data['format'] === 'pdf') {
            $namaSekolah = Sekolah::query()->value('nama') ?: "MI Assa'idiyyah";

            return Pdf::loadView('keuangan.laporan-pembayaran-pdf', [
                'namaSekolah' => $namaSekolah,
                'tahunAjaran' => $hasil['tahunAjaran'],
                'baris' => $hasil['baris'],
                'statusFilter' => $data['status'] ?? '',
                'dicetakPada' => now('Asia/Jakarta'),
            ])->setPaper('a4', 'landscape')->stream("{$nama}.pdf");
        }

        // Jenis berkas (CSV atau XLSX) ditentukan dari ekstensi nama file.
        return Excel::download(new LaporanPembayaranExport($hasil['baris']), "{$nama}.{$data['format']}");
    }
}
