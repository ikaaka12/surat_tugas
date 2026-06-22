<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kegiatan - Surat Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Master Kegiatan (Data dari DB)</h5>
                <span class="badge bg-light text-primary">Laravel & MariaDB Ready</span>
            </div>
            <div class="card-body">
                
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-dark">
                        <tr class="text-center">
                            <th width="60">ID</th>
                            <th>Dasar Kegiatan</th>
                            <th width="200">Tanggal Pelaksanaan</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaKegiatan as $kegiatan)
                            <tr>
                                <td class="text-center fw-bold">{{ $kegiatan->id }}</td>
                                <td>{{ $kegiatan->dasar_kegiatan }}</td>
                                <td class="text-center">{{ date('d F Y', strtotime($kegiatan->tanggal_pelaksanaan)) }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalGenerate{{ $kegiatan->id }}">
                                        ⚡ Generate ST
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalGenerate{{ $kegiatan->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title">Form Otomatisasi Surat Tugas (ID: {{ $kegiatan->id }})</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="/generate-pdf" method="POST" target="_blank">
                                            @csrf
                                            <div class="modal-body text-start">
                                                
                                                <h6 class="text-primary fw-bold mb-3">1. Input Manual Data Surat</h6>
                                                <div class="mb-2">
                                                    <label class="form-label font-monospace small mb-1">Nomor Surat</label>
                                                    <input type="text" name="nomor_surat" class="form-control" value="77/BBPSDMP" required>
                                                </div>

                                                <h6 class="text-warning fw-bold mt-4 mb-3">2. Nilai Default Instansi (Bisa Diedit)</h6>
                                                <div class="mb-2">
                                                    <label class="form-label font-monospace small mb-1">Menimbang (Poin 1 & 2)</label>
                                                    <textarea name="menimbang" class="form-control" rows="4">1. Bahwa dalam kelancaran tugas operasional BBLSDM Komdigi Makassar Kementerian Komdigi&#13;&#10;2. Bahwa berdasarkan pertimbangan tersebut, perlu menugaskan nama berikut untuk melaksanakan kegiatan sebagaimana dimaksud.</textarea>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label font-monospace small mb-1">Untuk (Isi Mandat Tugas Poin 1)</label>
                                                    <textarea name="untuk" class="form-control" rows="3" required>Menjadi Pengajar pada Refreshment Materi Skema Pelatihan Assistant Web Developer Calon Peserta Sertifikasi Program Pengembangan Talenta Digital Kota Makassar</textarea>
                                                </div>

                                                <div class="mb-2">
                                                    <label class="form-label font-monospace small mb-1">Kepada</label>
                                                    <input type="text" name="kepada" class="form-control" value="(daftar terlampir)">
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label font-monospace small mb-1">Biaya Dibebankan Pada</label>
                                                    <input type="text" name="biaya" class="form-control" value="BBLSDM Komdigi Makassar Tahun Anggaran 2026">
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-md-6">
                                                        <label class="form-label font-monospace small mb-1">Nama Unit Kerja (Kop Surat)</label>
                                                        <input type="text" name="nama_kantor" class="form-control" value="BALAI BESAR PELATIHAN SUMBER DAYA MANUSIA KOMUNIKASI DAN DIGITAL MAKASSAR">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label font-monospace small mb-1">Nama Kepala Balai (Penandatangan)</label>
                                                        <input type="text" name="nama_kabalai" class="form-control" value="Baso Saleh">
                                                    </div>
                                                </div>

                                                <h6 class="text-danger fw-bold mt-4 mb-3">3. Data Sinkronisasi Database (Readonly)</h6>
                                                <div class="mb-2">
                                                    <label class="form-label font-monospace small mb-1">Dasar Kegiatan</label>
                                                    <div class="input-group">
                                                        <input type="text" id="dasar{{ $kegiatan->id }}" name="dasar" class="form-control bg-light" value="{{ $kegiatan->dasar_kegiatan }}" readonly>
                                                        <button type="button" class="btn btn-outline-secondary" onclick="toggleLock('dasar{{ $kegiatan->id }}', this)">🔒 Lock</button>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label font-monospace small mb-1">Tanggal Pelaksanaan</label>
                                                    <div class="input-group">
                                                        <input type="date" id="tanggal{{ $kegiatan->id }}" name="tanggal" class="form-control bg-light" value="{{ $kegiatan->tanggal_pelaksanaan }}" readonly>
                                                        <button type="button" class="btn btn-outline-secondary" onclick="toggleLock('tanggal{{ $kegiatan->id }}', this)">🔒 Lock</button>
                                                    </div>
                                                </div>

                                                <table class="table table-bordered table-sm align-middle small">
                                                    <thead class="table-secondary text-center">
                                                        <tr>
                                                            <th width="60">Ikut</th> <th>Nama / NIP</th>
                                                            <th>Pangkat / Gol</th>
                                                            <th>Jabatan</th>
                                                            <th width="120">Jumlah JP</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach(json_decode($kegiatan->daftar_pegawai) as $index => $pegawai)
                                                        <tr>
                                                            <td class="text-center">
                                                                <input type="checkbox" name="pegawai[{{$index}}][status]" value="1" class="form-check-input dynamic-check" checked>
                                                            </td>
                                                            <td class="px-2">
                                                                <input type="hidden" name="pegawai[{{$index}}][nama]" value="{{ $pegawai->nama }}">
                                                                <input type="hidden" name="pegawai[{{$index}}][nip]" value="{{ $pegawai->nip }}">
                                                                <input type="hidden" name="pegawai[{{$index}}][pangkat]" value="{{ $pegawai->pangkat }}">
                                                                <input type="hidden" name="pegawai[{{$index}}][golongan]" value="{{ $pegawai->golongan }}">
                                                                <input type="hidden" name="pegawai[{{$index}}][jabatan]" value="{{ $pegawai->jabatan }}">
                                                                
                                                                {{ $pegawai->nama }} <br>
                                                                <span class="text-muted font-monospace small">NIP. {{ $pegawai->nip }}</span>
                                                            </td>
                                                            <td class="text-center">{{ $pegawai->pangkat }} ({{ $pegawai->golongan }})</td>
                                                            <td>{{ $pegawai->jabatan }}</td>
                                                            <td>
                                                                <input type="text" name="pegawai[{{$index}}][jumlah_jp]" class="form-control form-control-sm text-center fw-bold text-jp-field" value="8 JP" required>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success btn-sm fw-bold">Cetak PDF Surat Tugas</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada data di database. Silakan jalankan query INSERT data awal.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleLock(fieldId, button) {
            let field = document.getElementById(fieldId);
            
            if (field.hasAttribute("readonly")) {
                // Membuka kunci input field
                field.removeAttribute("readonly");
                field.classList.remove("bg-light");
                field.classList.add("bg-white");
                
                // Mengubah status ikon gembok tombol menjadi terbuka
                button.innerHTML = "🔓 Unlock";
                button.classList.remove("btn-outline-secondary");
                button.classList.add("btn-outline-warning");
            } else {
                // Mengunci kembali input field
                field.setAttribute("readonly", true);
                field.classList.remove("bg-white");
                field.classList.add("bg-light");
                
                // Mengubah status ikon gembok tombol menjadi tertutup kembali
                button.innerHTML = "🔒 Lock";
                button.classList.remove("btn-outline-warning");
                button.classList.add("btn-outline-secondary");
            }
        }

        // Script untuk menonaktifkan input JP jika pegawai tidak dicentang
        document.querySelectorAll('.dynamic-check').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                let row = this.closest('tr');
                let jpField = row.querySelector('.text-jp-field');
                if(!this.checked) {
                    jpField.setAttribute('disabled', true);
                    row.classList.add('table-light', 'text-muted');
                } else {
                    jpField.removeAttribute('disabled');
                    row.classList.remove('table-light', 'text-muted');
                }
            });
        });
    </script>
</body>
</html>