<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Absensi;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function scan()
    {
        return view('scan');
    }

    public function processAttendance(Request $request)
    {
        $request->validate([
            'qr_text' => 'required|string',
            'photo_data' => 'required|string',
        ]);

        $qrText = $request->qr_text;
        $photoData = $request->photo_data;

        // Parse QR: NISN|NAMA|KELAS|JURUSAN
        preg_match('/NISN:(.*?)\|NAMA:(.*?)\|KELAS:(.*?)\|JURUSAN:(.*)/', $qrText, $matches);

        $nisn = $matches[1] ?? null;
        $nama = $matches[2] ?? null;
        $kelas = $matches[3] ?? null;
        $jurusan = $matches[4] ?? null;

        if (!$nisn || !$nama || !$kelas || !$jurusan) {
            return response()->json(['message' => 'QR tidak valid'], 400);
        }

        // Pastikan folder selfies ada
        if (!Storage::disk('public')->exists('selfies')) {
            Storage::disk('public')->makeDirectory('selfies');
        }

        // Simpan foto selfie
        $image = str_replace('data:image/jpeg;base64,', '', $photoData);
        $image = str_replace(' ', '+', $image);
        $imageName = 'selfie_' . $nisn . '_' . time() . '.jpg';
        Storage::disk('public')->put('selfies/' . $imageName, base64_decode($image));

        // Simpan absensi
        Absensi::create([
            'nisn' => $nisn,
            'nama' => $nama,
            'kelas' => $kelas,
            'jurusan' => $jurusan,
            'foto_selfie' => 'selfies/' . $imageName,
            'waktu_absen' => now(),
            'status' => 'Hadir',
        ]);

        return response()->json(['message' => 'Absensi berhasil disimpan!'], 200);
    }
}
