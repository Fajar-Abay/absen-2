<!DOCTYPE html>
<html lang="en" x-data="qrForm()" x-init="init()">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate QR Code</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>
<body class="bg-[#447D94] text-white font-sans min-h-screen flex flex-col items-center justify-center">

<div class="bg-white text-gray-800 rounded-2xl p-8 w-full max-w-md shadow-2xl">
    <h2 class="text-2xl font-bold text-center mb-6">Generate QR Code</h2>

    <form x-ref="form" @submit.prevent="submitForm">
        <div class="mb-4">
            <label class="block font-semibold mb-2">Pilih User</label>
            <select x-ref="selectUser" class="w-full p-3 rounded-lg border border-gray-300" x-on:change="fillForm">
                <option value="">-- Pilih User --</option>
            </select>
        </div>

        <!-- Hidden input -->
        <input type="hidden" name="absen_code" x-model="form.absen_code">

        <!-- Readonly fields siswa -->
        <template x-if="form.type === 'siswa'">
            <div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Nama Siswa</label>
                    <input type="text"  readonly x-model="form.nama" class="w-full p-3 rounded-lg border border-gray-300 bg-gray-100" readonly>
                </div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">NISN</label>
                    <input type="text" readonly x-model="form.nisn" class="w-full p-3 rounded-lg border border-gray-300 bg-gray-100" readonly>
                </div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Kelas</label>
                    <input type="text"  readonly x-model="form.kelas" class="w-full p-3 rounded-lg border border-gray-300 bg-gray-100" readonly>
                </div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Jurusan</label>
                    <input type="text"  readonly x-model="form.jurusan" class="w-full p-3 rounded-lg border border-gray-300 bg-gray-100" readonly>
                </div>
            </div>
        </template>

        <!-- Readonly fields guru -->
        <template x-if="form.type === 'guru'">
            <div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Nama Guru</label>
                    <input type="text"  readonly x-model="form.nama" class="w-full p-3 rounded-lg border border-gray-300 bg-gray-100" readonly>
                </div>
                <div class="mb-4">
                    <label class="block font-semibold mb-2">NIP</label>
                    <input type="text"  readonly x-model="form.nip" class="w-full p-3 rounded-lg border border-gray-300 bg-gray-100" readonly>
                </div>
            </div>
        </template>

        <button type="submit" class="w-full bg-[#447D94] hover:bg-[#366475] text-white font-bold py-3 rounded-lg transition">
            Generate QR
        </button>
    </form>

    <div x-show="qrData" class="mt-8 text-center" x-cloak>
        <canvas x-ref="qrCanvas" class="mx-auto mb-4"></canvas>
        <p class="mt-4 text-sm text-gray-500">Teks QR: <code x-text="form.absen_code"></code></p>
        <button @click="downloadQR" class="bg-green-500 hover:bg-green-600 px-4 py-2 rounded text-white mt-2">Download QR</button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/qrcode/build/qrcode.min.js"></script>

<script>
function qrForm() {
    return {
        users: [],
        form: { nama: '', nisn: '', kelas: '', jurusan: '', nip: '', absen_code: '', type: '' },
        qrData: '',
        init() {
            fetch("{{ route('users.json') }}")
                .then(res => res.json())
                .then(data => {
                    this.users = data;
                    let options = data.map(u => {
                        let label = u.type === 'siswa'
                            ? `${u.name} (${u.kelas?.tingkat ?? ''} ${u.kelas?.jurusan?.nama_jurusan ?? ''} ${u.kelas?.sub_kelas ?? ''})`
                            : `${u.name} (Guru)`;
                        return `<option value="${u.absen_code}">${label}</option>`;
                    }).join('');
                    this.$refs.selectUser.innerHTML += options;
                    $(this.$refs.selectUser).select2({ width: '100%' })
                        .on('select2:select', (e) => {
                            this.fillForm(e); // panggil fungsi Alpine manual
                        });

                });
        },
        fillForm(event) {
            let code = event.target.value;
            let user = this.users.find(u => u.absen_code === code);
            if(user) {
                this.form.type = user.type;
                this.form.nama = user.name;
                this.form.nisn = user.nisn ?? '';
                this.form.kelas = user.kelas ? `${user.kelas.tingkat} ${user.kelas.jurusan?.nama_jurusan ?? ''} ${user.kelas.sub_kelas}` : '';
                this.form.jurusan = user.kelas?.jurusan?.nama_jurusan ?? '';
                this.form.nip = user.nip ?? '';
                this.form.absen_code = user.absen_code;

                // Generate QR langsung saat pilih user
                QRCode.toCanvas(this.$refs.qrCanvas, user.absen_code, { width: 200 });
                this.qrData = user.absen_code;
            } else {
                this.form = { nama:'', nisn:'', kelas:'', jurusan:'', nip:'', absen_code:'', type:'' };
                this.qrData = '';
            }
        },
        submitForm() {
            if(!this.form.absen_code) {
                alert("Silakan pilih user terlebih dahulu!");
                return;
            }

                fetch("{{ route('barcode.generate') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ absen_code: this.form.absen_code })
                })
                .then(res => res.json())
                .then(data => {
                    // Generate QR di canvas
                    QRCode.toCanvas(this.$refs.qrCanvas, this.form.absen_code, { width: 200 });
                    this.qrData = this.form.absen_code;
                    console.log("QR berhasil dibuat via AJAX!");
                })
                .catch(err => {
                    console.error("Gagal generate QR:", err);
                    alert("Terjadi kesalahan saat generate QR.");
                });
            },fillForm(event) {
        let code = event.target.value || $(event.target).val(); // ambil value dari select2
        let user = this.users.find(u => u.absen_code === code);
        if(user) {
            this.form.type = user.type;
            this.form.nama = user.name;
            this.form.nisn = user.nisn ?? '';
            this.form.kelas = user.kelas ? `${user.kelas.tingkat} ${user.kelas.jurusan?.nama_jurusan ?? ''} ${user.kelas.sub_kelas}` : '';
            this.form.jurusan = user.kelas?.jurusan?.nama_jurusan ?? '';
            this.form.nip = user.nip ?? '';
            this.form.absen_code = user.absen_code;

            QRCode.toCanvas(this.$refs.qrCanvas, user.absen_code, { width: 200 });
            this.qrData = user.absen_code;
        } else {
            this.form = { nama:'', nisn:'', kelas:'', jurusan:'', nip:'', absen_code:'', type:'' };
            this.qrData = '';
        }
    },
        downloadQR() {
            const canvas = this.$refs.qrCanvas;
            const link = document.createElement('a');
            link.href = canvas.toDataURL("image/png");
            link.download = `${this.form.nama || 'qr-code'}.png`;
            link.click();
        }
    }
}
</script>

</body>
</html>
