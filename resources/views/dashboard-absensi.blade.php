<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Absensi Siswa</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'main-bg': '#447D94', 
                        'card-light': '#D3E4EB', 
                        'card-mid': '#BBD7E4', 
                        'dark-text': '#002E3A',
                        'dark-button': '#00344D', 
                        'filter-btn': '#002E3A', 
                        'izin-card': '#2F6174', 
                        'sakit-card': '#468289', 
                        'action-danger': '#D9534F', 
                        'notif-success': '#002E3A',
                        'notif-error': '#D9534F',
                    }
                }
            }
        }
    </script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>
<body>

    <div class="p-6 md:p-10 min-h-screen" style="background-color: #447D94;"> 
        
        <div class="flex justify-end mb-6">
            <a href="{{ route('scan') }}" class="bg-card-light text-dark-text px-6 py-3 rounded-xl font-bold text-lg shadow-lg hover:bg-[#c7e0ec] transition duration-200">
                Scan QR
            </a>
        </div>

        {{-- SUCCESS NOTIFICATION --}}
        @if(session('success'))
            <div class="bg-notif-success text-white p-4 rounded-xl mb-4 shadow-lg">
                {{ session('success') }}
            </div>
        @endif
        {{-- ERROR NOTIFICATION --}}
        @if(session('error'))
            <div class="bg-notif-error text-white p-4 rounded-xl mb-4 shadow-lg">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-card-light p-6 rounded-3xl shadow-xl mb-8 text-dark-text flex items-start space-x-6">

            <div class="flex flex-col items-center">
                
                {{-- FORM BARU UNTUK UPLOAD FOTO PROFIL --}}
                <form id="profile-upload-form" action="{{ route('update.profile.picture') }}" method="POST" enctype="multipart/form-data" style="display: none;">
                    @csrf
                    {{-- Hidden field untuk mengirim nama siswa --}}
                    <input type="hidden" name="nama_siswa" value="{{ $siswa->nama }}"> 
                    
                    {{-- Input file yang akan dipicu oleh tombol --}}
                    <input type="file" id="profile-picture-upload" name="profile_picture" accept="image/*" class="hidden" onchange="submitProfileForm()">
                </form>

                <div class="w-24 h-24 bg-card-mid rounded-full shrink-0 border-4 border-main-bg overflow-hidden flex items-center justify-center">
                    @php
                        // Memastikan properti foto_profil diambil dari object $siswa
                        $fotoProfil = $siswa->foto_profil ?? null;
                    @endphp

                    @if($fotoProfil)
                        {{-- KUNCI JAWABAN: Pastikan Anda sudah menjalankan 'php artisan storage:link' --}}
                        <img id="profile-img-preview" src="{{ asset('storage/' . $fotoProfil) }}" class="w-full h-full object-cover">
                    @else
                        <img id="profile-img-preview" src="#" class="w-full h-full object-cover hidden">
                        <svg id="profile-svg-placeholder" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-16 h-16 text-dark-button opacity-20">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    @endif
                </div>


                <div class="mt-2 flex space-x-2 bg-card-mid p-1 rounded-full shadow-md">
                    <button onclick="document.getElementById('profile-picture-upload').click()" 
                            title="Ganti Foto Profil"
                            type="button" 
                            class="p-1.5 rounded-full bg-dark-button text-white hover:bg-filter-btn transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" 
                            d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 18.07a4.5 4.5 0 01-1.897 1.13L6 20.25l1.096-4.437a4.5 4.5 0 011.13-1.897l8.283-8.283z" />
                        </svg>
                    </button>
                </div>
            </div>

            <div class="text-lg font-semibold space-y-1 text-left">
                <p>Nama: <span class="font-normal">{{ $siswa->nama }}</span></p>
                <p>Kelas: <span class="font-normal">{{ $siswa->kelas }}</span></p>
                <p>Jurusan: <span class="font-normal">{{ $siswa->jurusan }}</span></p>
                <p>NISN: <span class="font-normal">{{ $siswa->nisn }}</span></p>
            </div>
        </div>

        <form method="GET" action="{{ route('dashboard.absensi') }}">
            <div class="flex justify-between items-center mb-8">
                <div class="flex items-center space-x-4">
                    {{-- Input Tanggal --}}
                    <input type="date" name="tanggal" 
                            value="{{ request('tanggal') }}" 
                            class="w-full p-3 rounded-xl bg-white text-gray-700 shadow-md">
                    
                    {{-- Tombol Filter --}}
                    <button type="submit" class="bg-filter-btn text-white px-6 py-3 rounded-xl font-bold shadow-md hover:opacity-90 transition">
                        Filter
                    </button>

                    {{-- Tombol Reset Filter --}}
                    @if(request()->has('tanggal'))
                        <a href="{{ route('dashboard.absensi') }}" class="text-dark-text p-3 rounded-xl bg-card-mid shadow-md hover:bg-[#a9c9d8] transition" title="Reset Filter">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="grid grid-cols-4 gap-4 mb-8 text-white font-bold text-center">
            <div class="bg-dark-button p-4 rounded-xl shadow-md">Hadir : {{ $statistik->hadir }}</div>
            <div class="bg-izin-card p-4 rounded-xl shadow-md">Izin : {{ $statistik->izin }}</div>
            <div class="bg-sakit-card p-4 rounded-xl shadow-md">Sakit : {{ $statistik->sakit }}</div>
            <div class="bg-card-mid text-dark-text p-4 rounded-xl shadow-md">Alpa : {{ $statistik->alpha }}</div>
        </div>

        <div class="bg-white p-6 rounded-3xl shadow-xl mb-8">
            {{-- Tampilkan tanggal filter jika ada --}}
            @if(request('tanggal'))
                <p class="text-dark-text font-bold mb-4">Menampilkan absensi pada tanggal: 
                    <span class="text-main-bg">{{ \Carbon\Carbon::parse(request('tanggal'))->format('d M Y') }}</span>
                </p>
            @endif

            <table class="w-full text-left">
                <thead class="text-dark-text bg-card-mid text-sm uppercase">
                    <tr>
                        <th class="py-3 px-4">ID</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dataAbsen as $absen)
                        @php
                            $color = match($absen->status) {
                                'Hadir' => 'bg-green-100 text-green-800',
                                'Izin' => 'bg-yellow-100 text-yellow-800',
                                'Sakit' => 'bg-red-100 text-red-800',
                                'Alpha' => 'bg-gray-100 text-gray-800',
                                default => 'bg-gray-100 text-gray-800',
                            };
                        @endphp

                        <tr class="border-b border-card-light">
                            <td class="py-3 px-4">{{ $absen->id }}</td>
                            <td class="py-3 px-4">{{ \Carbon\Carbon::parse($absen->tanggal)->format('d M Y') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-3 py-1 rounded-full text-sm font-medium {{ $color }}">
                                {{ $absen->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-gray-500 py-3">
                                @if(request('tanggal'))
                                    Tidak ada data absensi pada tanggal ini.
                                @else
                                    Belum ada data absensi.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="bg-card-light p-6 rounded-3xl shadow-xl">
            <h2 class="text-2xl font-bold text-dark-text mb-4">Statistik Kehadiran Bulanan</h2>

            <div class="flex flex-col md:flex-row items-center justify-around">
                <div class="w-full md:w-1/2 h-56 bg-white rounded-xl p-4 shadow-inner flex items-center justify-center mb-4 md:mb-0">
                    <canvas id="absensiChart"></canvas>
                </div>

                <div class="w-full md:w-1/3 space-y-3">
                    <div class="font-bold text-xl">Total Hadir: <span class="float-right">{{ $statistik->hadir }} Hari</span></div>
                    <div class="font-bold text-xl">Total Izin: <span class="float-right">{{ $statistik->izin }} Hari</span></div>
                    <div class="font-bold text-xl">Total Sakit: <span class="float-right">{{ $statistik->sakit }} Hari</span></div>
                    <div class="font-bold text-xl">Total Alpha: <span class="float-right">{{ $statistik->alpha }} Hari</span></div>

                    <div class="pt-4 mt-4 border-t">
                        <div class="text-dark-text font-extrabold text-2xl">
                            Total Absensi: 
                            <span class="float-right">
                                {{ $statistik->hadir + $statistik->izin + $statistik->sakit + $statistik->alpha }} Hari
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // CHART
        const ctx = document.getElementById('absensiChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Hadir', 'Izin', 'Sakit', 'Alpha'],
                datasets: [{
                    data: [
                        {{ $statistik->hadir }},
                        {{ $statistik->izin }},
                        {{ $statistik->sakit }},
                        {{ $statistik->alpha }}
                    ],
                    backgroundColor: ['#00344D','#2F6174','#468289','#BBD7E4'],
                    borderWidth: 1
                }]
            },
            options: { 
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });

        // FUNGSI UNTUK MENGIRIM FORM PROFILE SECARA OTOMATIS
        function submitProfileForm() {
            const fileInput = document.getElementById('profile-picture-upload');
            const file = fileInput.files[0];
            const preview = document.getElementById('profile-img-preview');
            const placeholderSvg = document.getElementById('profile-svg-placeholder');

            if (file) {
                // Tampilkan preview sebelum submit (opsional)
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (placeholderSvg) placeholderSvg.classList.add('hidden');
                }
                reader.readAsDataURL(file);

                // Langsung submit form
                document.getElementById('profile-upload-form').submit();
            }
        }
    </script>

</body>
</html>