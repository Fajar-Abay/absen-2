<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>QR Scanner</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body class="bg-gray-100 flex flex-col items-center justify-center min-h-screen">

    <h1 class="text-2xl font-bold mb-4">Scan Me Code</h1>

    <div x-data="qrScanner()" x-init="init()" class="flex flex-col items-center">
        <div id="reader" style="width:400px;"></div>
    </div>

    <audio id="success-sound" src="https://www.soundjay.com/buttons/sounds/button-3.mp3"></audio>
    <audio id="error-sound" src="https://www.soundjay.com/buttons/sounds/button-10.mp3"></audio>

    <!-- Tombol Menu Absen -->
    <a href="{{ route('absen') }}"
       class="fixed right-4 bottom-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-5 rounded-full shadow-lg">
        Menu Absen
    </a>

    <script>
        function qrScanner() {
            return {
                html5QrCode: null,
                scanned: false, // flag agar hanya scan sekali

                init() {
                    this.html5QrCode = new Html5Qrcode("reader");
                    this.startScanner();
                },

                startScanner() {
                    this.html5QrCode.start(
                        { facingMode: "environment" },
                        { fps: 30, qrbox: 250 },
                        (decodedText, decodedResult) => {
                            if (this.scanned) return; // jika sudah scan sekali, ignore
                            this.scanned = true;

                            this.handleScan(decodedText);
                        },
                        (errorMessage) => {
                            // bisa dikosongkan, tidak perlu menampilkan error setiap frame
                        }
                    ).catch(err => {
                        console.error("Gagal start scanner:", err);
                    });
                },

                async handleScan(decodedText) {
                    try {
                        const response = await fetch('{{ route("scan.validasi") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ qr_code: decodedText })
                        });

                        const data = await response.json();

                        if (data.status === 'success') {
                            document.getElementById('success-sound').play();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            document.getElementById('error-sound').play();
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    } catch (err) {
                        console.error(err);
                        document.getElementById('error-sound').play();
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal dikirim!',
                            text: 'Cek koneksi atau server',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    }

                    // Stop scanner setelah scan pertama
                    this.html5QrCode.stop()
                        .then(() => console.log("Scanner berhenti setelah 1 scan."))
                        .catch(err => console.error("Gagal stop scanner:", err));
                }
            }
        }
    </script>

</body>
</html>
