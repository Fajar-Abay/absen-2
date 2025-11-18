<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Tampilkan Dashboard Absensi dan Filter.
     */
    public function index(Request $request)
    {
        // 1. Tentukan Siswa Yang Dilihat
        // Ambil SEMUA data absensi yang ada, diurutkan dari yang terbaru
        $allDataAbsen = \App\Models\Absensi::all()->sortByDesc('id'); 
        $firstAbsen = $allDataAbsen->first(); 
        
        $namaSiswaYangDilihat = null;
        $siswa = null; 

        if ($firstAbsen) {
            $namaSiswaYangDilihat = $firstAbsen->nama; 
            
            // Cari data siswa yang LENGKAP (termasuk foto profil) berdasarkan NAMA.
            // Kita prioritaskan record yang memiliki foto profil.
            $profilRecord = \App\Models\Absensi::where('nama', $namaSiswaYangDilihat) 
                                               ->whereNotNull('foto_profil')
                                               ->orderByDesc('id')
                                               ->first();
            
            // Jika tidak ditemukan record dengan foto profil, gunakan record absensi terakhir saja.
            if (!$profilRecord) {
                $profilRecord = $firstAbsen;
            }

            // Object Siswa untuk ditampilkan di profil
            $siswa = (object)[
                'nama' => $profilRecord->nama,
                'kelas' => $profilRecord->kelas,
                'jurusan' => $profilRecord->jurusan,
                'nisn' => $profilRecord->nisn, // MENGGUNAKAN 'nisn' (property) DARI KOLOM 'nis' (database)
                // Mengambil foto profil dari record yang sudah dipilih di atas
                'foto_profil' => $profilRecord->foto_profil, 
            ];
            
        } else {
            // Data default jika belum ada absensi sama sekali
            $siswa = (object)[
                'nama' => 'Belum Ada Data Siswa',
                'kelas' => '-',
                'jurusan' => '-',
                'nisn' => '0000000000',
                'foto_profil' => null, 
            ];
        }

        // 2. Ambil Data Absensi Siswa untuk Statistik dan Tabel
        if ($namaSiswaYangDilihat) {
            // Data untuk Statistik (Dihitung dari SEMUA riwayat siswa)
            $allDataAbsenSpesifik = \App\Models\Absensi::where('nama', $namaSiswaYangDilihat)->get();
            
            // Query untuk Data yang ditampilkan di Tabel
            $queryAbsensiTabel = \App\Models\Absensi::where('nama', $namaSiswaYangDilihat);

            // LOGIKA FILTER TANGGAL
            $tanggalFilter = $request->input('tanggal'); 

            if ($tanggalFilter) {
                $queryAbsensiTabel->whereDate('tanggal', $tanggalFilter);
            }
            // END LOGIKA FILTER TANGGAL

            // Eksekusi query tabel dan urutkan
            $dataAbsenTampil = $queryAbsensiTabel->get()->sortByDesc('tanggal');
            
        } else {
            $dataAbsenTampil = collect([]);
            $allDataAbsenSpesifik = collect([]);
        }
        
        // 3. Hitung Statistik
        $statistik = (object)[
            'hadir' => $allDataAbsenSpesifik->where('status', 'Hadir')->count(),
            'izin' => $allDataAbsenSpesifik->where('status', 'Izin')->count(),
            'sakit' => $allDataAbsenSpesifik->where('status', 'Sakit')->count(),
            // Logika Alpha: Jika status tersimpan 'Alpha', hitung. Tapi di form baru tidak ada opsi Alpha.
            'alpha' => $allDataAbsenSpesifik->where('status', 'Alpha')->count(),
        ];
        
        // 4. Kirim data
        return view('dashboard-absensi', [
            'siswa' => $siswa,
            'statistik' => $statistik,
            'dataAbsen' => $dataAbsenTampil 
        ]);
    }

    /**
     * Menangani proses upload dan update foto profil secara permanen.
     */
    public function updateProfilePicture(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', 
            'nama_siswa' => 'required|string',
        ]);

        $file = $request->file('profile_picture');
        $namaSiswa = $request->nama_siswa;
        
        $fotoProfilLama = null;

        // Cari record terakhir siswa untuk mendapatkan path foto lama
        $lastRecord = \App\Models\Absensi::where('nama', $namaSiswa)->orderByDesc('id')->first();
        if ($lastRecord) {
            $fotoProfilLama = $lastRecord->foto_profil;
        }

        // 2. Simpan foto baru ke storage (misalnya: profile_photos/hash.jpg)
        $pathBaru = $file->store('profile_photos', 'public');

        // 3. Update SEMUA record absensi siswa dengan nama yang sama. (Solusi permanen)
        $updated = \App\Models\Absensi::where('nama', $namaSiswa)->update([
            'foto_profil' => $pathBaru,
        ]);

        // 4. Hapus foto lama (opsional)
        if ($fotoProfilLama && $fotoProfilLama != $pathBaru && Storage::disk('public')->exists($fotoProfilLama)) {
            Storage::disk('public')->delete($fotoProfilLama);
        }
        
        if ($updated > 0) {
            return back()->with('success', 'Foto profil berhasil diperbarui!');
        } else {
            return back()->with('success', 'Foto profil berhasil disimpan!');
        }
    }

    


    // =========================================================================
    // METODE LAIN (CREATE DAN STORE)
    // =========================================================================
    
    public function create(Request $request)
    {
        $namaSiswa = $request->query('nama'); 

        $siswaUntukAbsen = \App\Models\Absensi::where('nama', $namaSiswa) 
                                               ->orderByDesc('id')
                                               ->first();

        if (!$siswaUntukAbsen) {
            $siswa = (object)[
                'nama' => $namaSiswa ?? 'Siswa Baru',
                'kelas' => '',
                'jurusan' => '',
                'nisn' => '', 
            ];
        } else {
            $siswa = (object)[
                'nama' => $siswaUntukAbsen->nama,
                'kelas' => $siswaUntukAbsen->kelas,
                'jurusan' => $siswaUntukAbsen->jurusan,
                'nisn' => $siswaUntukAbsen->nisn, 
            ];
        }

        return view('absen', compact('siswa'));
    }

    /**
     * MENANGANI PROSES PENYIMPANAN DATA ABSENSI
     */
    public function store(Request $request)
    {
        // 1. Ambil Status dari Dropdown
        $statusAbsen = $request->status;
        
        // 2. Tentukan nilai kolom 'keterangan'
        // Jika status Hadir, keterangan dikosongkan (null).
        // Jika status Sakit atau Izin, keterangan diisi dengan nilai status itu sendiri.
        $keteranganUntukDB = ($statusAbsen == 'Sakit' || $statusAbsen == 'Izin') 
                             ? $statusAbsen 
                             : null;

        // 3. Validasi
        $request->validate([
            'nama' => 'required|string',
            'nis' => 'required|string',
            'kelas' => 'required|string',
            'jurusan' => 'required|string',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Sakit,Izin',
            'bukti' => 'nullable|image|max:2048',
        ]);

        // 4. Upload Bukti Foto (jika ada)
        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti_absen', 'public');
        }

        // 5. Simpan ke Database
        \App\Models\Absensi::create([
            'nama' => $request->nama,
            'nisn' => $request->nis,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'tanggal' => $request->tanggal, 
            'status' => $statusAbsen, 
            'keterangan' => $keteranganUntukDB, 
            'bukti_foto' => $buktiPath,
        ]);

        return redirect()->route('dashboard.absensi')->with('success', 'Absensi berhasil disimpan!');
    }

    public function absensi(Request $request)
{
    try {
        // Validasi input
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $qrText = $request->input('qr_code');

        // Parse QR (format: NISN:xxxx|NAMA:yyyy|KELAS:zz|JURUSAN:aa)
        preg_match('/NISN:(.*?)\|NAMA:(.*?)\|KELAS:(.*?)\|JURUSAN:(.*)/', $qrText, $matches);
        $nisn = $matches[1] ?? null;
        $nama = $matches[2] ?? null;
        $kelas = $matches[3] ?? null;
        $jurusan = $matches[4] ?? null;

        if (!$nisn || !$nama) {
            return response()->json([
                'status' => 'error',
                'message' => 'QR Code tidak valid'
            ], 400);
        }

        // Pastikan folder selfies ada

        // Simpan absensi ke database
        $absen = \App\Models\Absensi::create([
            'nisn' => $nisn,
            'nama' => $nama,
            'kelas' => $kelas,
            'jurusan' => $jurusan,
            'tanggal' => now(),
            'status' => 'Hadir',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Absensi berhasil disimpan!',
            'data' => $absen
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Jika validasi gagal
        \Log::error('Validasi Absensi Gagal: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Data tidak valid',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        // Semua error lain dicatat
        \Log::error('Terjadi kesalahan saat absensi: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
        return response()->json([
            'status' => 'error',
            'message' => 'Terjadi kesalahan server',
            'error' => $e->getMessage()
        ], 500);
    }
}


}