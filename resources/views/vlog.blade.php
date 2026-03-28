<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vlog Lebaran - Fauziyyah Azzahra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #12a47b 0%, #a2d14b 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: white;
        }

        .main-container {
            max-width: 700px;
            width: 100%;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            padding: 45px;
            border-radius: 40px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .video-wrapper {
            max-width: 550px;
            margin: 0 auto 35px auto;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            background: #000;
            border: 4px solid rgba(255, 255, 255, 0.2);
        }

        video {
            width: 100%;
            display: block;
        }

        h3 {
            font-family: 'Playfair Display', serif;
            font-size: 2.6rem;
            margin-bottom: 8px;
        }

        .btn-back {
            background: white;
            color: #12a47b;
            padding: 12px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
        }

        .btn-back:hover {
            transform: translateY(-5px);
            background: #f8f9fa;
            color: #12a47b;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="main-container">
        <h3 class="fw-bold">Sinema Vlog</h3>
        <p class="mb-5 opacity-75">Dokumentasi visual momen hangat Idul Fitri</p>

        <div class="video-wrapper">
            <video controls poster="{{ asset('image/foto2.jpeg') }}">
                <source src="{{ asset('videos/vidio lebaran.mp4') }}" type="video/mp4">
                Browser tidak mendukung video.
            </video>
        </div>

        <div class="mt-4">
            <a href="/" class="btn-back">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

</body>

</html>