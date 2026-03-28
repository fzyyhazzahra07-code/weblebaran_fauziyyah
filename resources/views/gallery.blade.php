<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gallery Lebaran - Fauziyyah Azzahra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            /* Gradasi Hijau khas Beranda kamu */
            background: linear-gradient(135deg, #12a47b 0%, #a2d14b 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            padding: 60px 0;
        }

        .gallery-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 40px;
            padding: 50px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: #12a47b;
            font-weight: 700;
            font-size: 2.5rem;
        }

        /* --- STYLING AUTO-FIT GALLERY --- */
        .photo-frame {
            background: #ffffff;
            border-radius: 20px;
            height: 350px;
            /* Tinggi kotak yang konsisten */
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1px solid #eee;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            padding: 10px;
            /* Memberi jarak agar foto tidak menempel ke pinggir bingkai */
        }

        .photo-frame:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .photo-frame img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            /* AUTO-FIT: Foto utuh, tidak terpotong bibir lagi */
            border-radius: 12px;
        }

        /* Tombol Kembali Estetik */
        .btn-back {
            background: #12a47b;
            color: white;
            padding: 14px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 25px rgba(18, 164, 123, 0.3);
            border: none;
            margin-top: 40px;
        }

        .btn-back:hover {
            background: #0d8a67;
            color: white;
            transform: translateX(-5px);
        }

        .btn-back i {
            margin-right: 12px;
        }

        @media (max-width: 768px) {
            .gallery-card {
                padding: 30px 20px;
                margin: 0 15px;
            }

            .photo-frame {
                height: 280px;
            }
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="gallery-card text-center">

            <div class="mb-5">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-3">Arsip Visual 2026</span>
                <h2>📸 Gallery Lebaran</h2>
                <p class="text-muted">Kumpulan momen indah yang terjaga utuh.</p>
                <hr class="w-25 mx-auto" style="border-top: 3px solid #12a47b; opacity: 0.2;">
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4">
                    <div class="photo-frame shadow-sm">
                        <img src="{{ asset('image/foto1.jpeg') }}" alt="Momen 1">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="photo-frame shadow-sm">
                        <img src="{{ asset('image/foto2.jpeg') }}" alt="Momen 2">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="photo-frame shadow-sm">
                        <img src="{{ asset('image/foto3.jpeg') }}" alt="Momen 3">
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="/" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>