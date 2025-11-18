<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absen</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #447D94;
            font-family: "Poppins", sans-serif;
            text-align: center;
            color: #002E3A;
            margin: 0;
            padding: 0;
        }

        /* ⚠️ Hapus atau nonaktifkan style #scan-btn lama */
        /* #scan-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #DCEAF2;
            padding: 12px 28px;
            border-radius: 20px;
            border: none;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        } */
        
        /* Definisi Class Baru untuk Tombol Navigasi */
        .nav-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #DCEAF2; /* Menggantikan bg-card-light */
            color: #002E3A; /* Menggantikan text-dark-text */
            padding: 12px 28px;
            border-radius: 12px; /* Disesuaikan dengan rounded-xl */
            border: none;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15); /* Disesuaikan dengan shadow-lg */
            transition: background 200ms;
            text-decoration: none; /* Penting untuk tag a */
            display: inline-block;
        }

        .nav-btn:hover {
            background: #c7e0ec; /* Disesuaikan dengan hover:bg-[#c7e0ec] */
        }
        
        .card {
            background: #D3E4EB;
            width: 50%;
            margin: 100px auto 30px;
            padding: 50px;
            border-radius: 50px;
            box-shadow: 0 20px 30px rgba(0,0,0,0.20);
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        /* ... CSS lainnya tetap sama ... */

        form {
            width: 80%;
        }

        input, select {
            height: 55px;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px 20px;
            border-radius: 25px;
            border: none;
            margin: 15px 0;
            outline: none;
            background: #EFF8FB;
            font-size: 17px;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        /* --- Bagian Upload Foto --- */
        .upload-row {
            display: flex;
            align-items: center;
            gap: 20px;
            margin: 15px 0;
            background: #EFF8FB;
            border-radius: 25px;
            padding: 10px 20px;
        }

        .file-input-container {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .file-input-container label {
            text-align: left;
            font-size: 14px;
            color: #56727D;
            margin-bottom: 5px;
            font-weight: 500;
        }

        input[type="file"] {
            padding: 0;
            margin: 0;
            background: transparent;
            font-size: 16px;
        }

        /* Styling untuk Preview Gambar */
        #image-preview {
            width: 80px;
            height: 80px;
            border-radius: 15px;
            background-color: #DCEAF2;
            border: 2px solid #C7D9E0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        #image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none;
        }

        #image-preview span {
            color: #56727D;
            font-size: 12px;
            font-weight: 500;
        }
        /* ------------------------------------------- */

        /* BUTTON */
        .btn-section {
            display: flex;
            justify-content: center;
            gap: 25px;
            margin-top: 10px;
        }

        .btn {
            width: 155px;
            padding: 15px 0;
            font-size: 18px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            background: #2F6174;
            color: white;
            box-shadow: 0 10px 20px rgba(0,0,0,0.25);
        }
    </style>
</head>
<body>

    <a href="{{ route('scan') }}" class="nav-btn">
        Scan QR
    </a>

    <div class="card">
        <h1>Absen</h1>

        <form id="absen" method="POST" action="{{ route('absen.store') }}" enctype="multipart/form-data">
            @csrf 
            <input type="text" name="nama" placeholder="Nama siswa" required>
            <input type="text" name="nis" placeholder="NIS" required>

            <div class="row">
                <select name="kelas" required>
                    <option value="">Kelas</option>
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>

                <select name="jurusan" required>
                    <option value="">Jurusan</option>
                    
                    <option value="AKL 1">AKL 1</option>
                    <option value="AKL 2">AKL 2</option>
                    <option value="AKL 3">AKL 3</option>
                    <option value="AKL 4">AKL 4</option>
                    
                    <option value="MPLB 1">MPLB 1</option>
                    <option value="MPLB 2">MPLB 2</option>
                    <option value="MPLB 3">MPLB 3</option>
                    <option value="MPLB 4">MPLB 4</option>
                    
                    <option value="PPLG 1">PPLG 1</option>
                    <option value="PPLG 2">PPLG 2</option>
                    <option value="PPLG 3">PPLG 3</option>
                    <option value="PPLG 4">PPLG 4</option>
                    
                    <option value="PM 1">PM 1</option>
                    <option value="PM 2">PM 2</option>
                    <option value="PM 3">PM 3</option>
                    <option value="PM 4">PM 4</option>
                    
                </select>
            </div>

            <div class="row">
                <input type="date" name="tanggal" required>
                <select name="status" required>
                    <option value="">Status Kehadiran</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                </select>
            </div>
            
            <div class="upload-row">
                <div class="file-input-container">
                    <label for="bukti-file">Upload Foto / Bukti Absen:</label>
                    <input type="file" id="bukti-file" name="bukti" accept="image/*" onchange="previewImage(event)">
                </div>
                
                <div id="image-preview">
                    <span>Preview</span>
                    <img id="preview-img" src="#" alt="Image Preview">
                </div>
            </div>
        </form>
    </div>

    <div class="btn-section">
        <button class="btn" type="submit" form="absen">Simpan</button>
        <button class="btn" type="reset" form="absen">Reset</button>
    </div>

    <script>
        function previewImage(event) {
            const preview = document.getElementById('preview-img');
            const previewContainer = document.getElementById('image-preview');
            const previewText = previewContainer.querySelector('span');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    if (previewText) {
                        previewText.style.display = 'none';
                    }
                }

                reader.readAsDataURL(file);
            } else {
                // Reset jika tidak ada file yang dipilih
                preview.src = '#';
                preview.style.display = 'none';
                if (previewText) {
                    previewText.style.display = 'block';
                }
            }
        }
    </script>
</body>
</html>