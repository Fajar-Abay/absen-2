<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    // Generate QR untuk siswa
    public function index(Request $request)
    {
        $nama = $request->input('nama', 'Siswa Contoh');
        $nisn = $request->input('nisn', '1234567890');
        $kelas = $request->input('kelas', '10A');
        $jurusan = $request->input('jurusan', 'RPL');

        $qrText = "NISN:$nisn|NAMA:$nama|KELAS:$kelas|JURUSAN:$jurusan";

        $filename = time().'.png';
        $path = public_path('qrcode/'.$filename);

        if (!file_exists(public_path('qrcode'))) {
            mkdir(public_path('qrcode'), 0775, true);
        }

        QrCode::format('png')->size(300)->margin(10)->generate($qrText, $path);

        $url = asset('qrcode/'.$filename);
        return view('showqr', compact('url', 'nama', 'nisn', 'kelas', 'jurusan'));
    }

    // Proses scan QR
    public function validasi(Request $request)
    {
        $qrCode = $request->input('qr_code');

        if(!$qrCode){
            return response()->json([
                'status' => 'error',
                'message' => 'QR code tidak dikirim'
            ], 400);
        }

        $user = User::where("absen_code", $qrCode)->first();


        if(!$user){
            return response()->json([
                'status' => 'error',
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        // Simpan absensi
        Absensi::create([
            'nisn' => $user->nisn,
            'nama' => $user->name,
            'kelas' => $user->kelas,
            'jurusan' => $user->jurusan,
            'waktu_absen' => now(),
            'status' => 'Hadir',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Absensi berhasil disimpan',
            'data' => [
                'nisn' => $user->nisn,
                'nama' => $user->nama,
                'kelas' => $user->kelas,
                'jurusan' => $user->jurusan
            ]
        ]);
    }


    public function createQr(){
        return view('generate-barcode');
    }

    public function users(){
        $users = User::all();

        return response()->json($users);
    }

    public function generate(Request $request){
        $request->validate([
            "absen_code" => "required"
        ]);

        $token = $request->absen_code;

        $qrData = "$token";

        return view('generate-barcode', compact('qrData'));
    }
}
