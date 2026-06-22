<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tabel_karyawan;
use Barryvdh\DomPDF\Facade\Pdf; // Mengaktifkan library PDF yang baru kamu instal

class SuratTugasController extends Controller
{
    // 1. Menampilkan halaman utama berisi tabel kegiatan
    public function index()
    {
        $semuaKegiatan = tabel_karyawan::all();
        return view('surat_tugas', compact('semuaKegiatan'));
    }

    // 2. Memproses data dari form dan mengubahnya menjadi PDF (Sudah Mendukung Checklist)
    public function generatePDF(Request $request)
    {
        // Ambil array input data pegawai dari form modal
        $inputPegawai = $request->input('pegawai', []);
        
        $suratData = [
            'nomor_surat'   => $request->nomor_surat,
            'menimbang'     => $request->menimbang,
            'dasar'         => $request->dasar,
            'kepada'        => $request->kepada,
            'untuk'         => $request->untuk,
            'tanggal'       => $request->tanggal,
            'biaya'         => $request->biaya,
            'nama_kantor'   => $request->nama_kantor,
            'nama_kabalai'  => $request->nama_kabalai,
            'daftar_pegawai'=> [] // Tempat menampung pegawai yang DICENTANG SAJA
        ];

        // Looping data input pegawai dari form modal untuk menyaring status checklist
        foreach ($inputPegawai as $pegawai) {
            
            // 🎯 FILTER UTAMA: Hanya proses jika checkbox "Ikut" dicentang (status == 1)
            if (isset($pegawai['status']) && $pegawai['status'] == '1') {
                
                // Ambil nilai JP input manual, jika kosong berikan default '8 JP'
                $jp = isset($pegawai['jumlah_jp']) ? $pegawai['jumlah_jp'] : '8 JP';
                
                // Masukkan data pegawai terpilih ke dalam array untuk dikirim ke template PDF
                $suratData['daftar_pegawai'][] = [
                    'nama'     => $pegawai['nama'] ?? '',
                    'nip'      => $pegawai['nip'] ?? '',
                    'pangkat'  => $pegawai['pangkat'] ?? '',
                    'golongan' => $pegawai['golongan'] ?? '',
                    'jabatan'  => $pegawai['jabatan'] ?? '',
                    'jp'       => $jp
                ];
            }
        }

        // Cek pengaman: Jika user tidak mencentang siapapun, beri peringatan agar tidak error
        if (empty($suratData['daftar_pegawai'])) {
            return back()->with('error', 'Silakan pilih minimal satu pegawai sebelum mencetak PDF!');
        }

        // Cetak menggunakan template HTML khusus PDF
        $pdf = Pdf::loadView('pdf_template', $suratData)->setPaper('a4', 'portrait');
        return $pdf->stream('Surat_Tugas_No_' . str_replace('/', '-', $request->nomor_surat) . '.pdf');
    }
}