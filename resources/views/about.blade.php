<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Saya - Fauziyyah Azzahra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600&family=Playfair+Display:ital,wght@0,600;1,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background-color: #a0d8a0;
            /* Warna dasar lembut */
            background: linear-gradient(135deg, #76be76 0%, #e8eee8 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .about-card {
            max-width: 700px;
            background: white;
            padding: 50px 40px;
            border-radius: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(25, 135, 84, 0.1);
        }

        .profile-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border: 5px solid #fff;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            margin-top: -110px;
            /* Membuat foto sedikit keluar ke atas */
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: #198754;
            font-weight: 700;
        }

        .lead {
            color: #198754;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
        }

        .narasi-box p {
            line-height: 1.8;
            color: #555;
            font-size: 1.05rem;
            margin-bottom: 20px;
        }

        /* Tombol Kembali Estetik */
        .btn-aesthetic {
            background: #198754;
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(25, 135, 84, 0.2);
            border: none;
        }

        .btn-aesthetic:hover {
            background: #146c43;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(25, 135, 84, 0.3);
        }

        .btn-aesthetic i {
            margin-right: 10px;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>

    <div class="container d-flex justify-content-center">
        <div class="about-card text-center mt-5">

            <img src="{{ asset('image/foto3.jpeg') }}" class="rounded-circle profile-img mb-4" alt="Fauziyyah Azzahra">

            <div class="content-box">
                <h2 class="mb-2">Halo, Saya Fauziyyah Azzahra</h2>
                <p class="lead mb-4">Mahasiswi Pendidikan Teknik Informatika & Komputer (PTIK) dari Bukittinggi.</p>

                <hr class="w-25 mx-auto mb-4" style="border-top: 2px solid #198754; opacity: 0.2;">

                <div class="narasi-box text-center">
                    <p>
                        Website Lebaran ini saya bangun sebagai bentuk dedikasi untuk menyambung tali silaturahmi di era digital.
                        Melalui platform ini, saya ingin menggabungkan kehangatan tradisi Idul Fitri dengan kemudahan teknologi.
                    </p>
                    <p>
                        Bagi saya, teknologi bukan sekadar tentang angka dan logika, tapi juga tentang bagaimana kita menjaga perasaan dan tradisi tetap hidup di era yang serba cepat ini.
                    </p>
                </div>
            </div>

            <div class="mt-4">
                <a href="/" class="btn-aesthetic">
                    <i class="fas fa-chevron-left"></i> Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

</body>

</html>