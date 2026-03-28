<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lebaran Journal - Fauziyyah Azzahra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-green: #00b09b;
            --secondary-green: #96c93d;
            --glass: rgba(255, 255, 255, 0.15);
        }

        body {
            background: linear-gradient(135deg, var(--primary-green), var(--secondary-green));
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .hero {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            background: radial-gradient(circle at center, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            position: relative;
        }

        .moon-icon {
            font-size: 4rem;
            color: #ffeb3b;
            filter: drop-shadow(0 0 20px rgba(255, 235, 59, 0.5));
            margin-bottom: 20px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            letter-spacing: -1px;
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Tombol Putih (Gallery & Journal) */
        .btn-main {
            background: white;
            color: #12a47b;
            padding: 15px 35px;
            border-radius: 50px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-main:hover {
            transform: scale(1.05) translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
            background: #f8f9fa;
            color: #12a47b;
        }

        /* Tombol Glass (Vlog & About) */
        .btn-outline-glass {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
        }

        .btn-outline-glass:hover {
            background: white;
            color: var(--primary-green);
        }

        .countdown-box {
            background: var(--glass);
            backdrop-filter: blur(15px);
            padding: 15px 40px;
            border-radius: 100px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-weight: 600;
            display: inline-block;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .message-card {
            background: white;
            border-radius: 30px;
            padding: 30px;
            color: #333;
            border: none;
            transition: 0.4s;
            height: 100%;
        }

        .message-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        .quote-icon {
            color: var(--primary-green);
            opacity: 0.2;
            font-size: 2rem;
            margin-bottom: 10px;
        }

        footer {
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>

<body>

    <div class="hero">
        <div class="container" data-aos="fade-up" data-aos-duration="1500">
            <div class="floating">
                <i class="fas fa-moon moon-icon"></i>
            </div>

            <h1 class="display-2 fw-bold mb-0">Selamat Hari Raya</h1>
            <h2 class="display-5 fw-light mb-4" style="font-family: 'Playfair Display', serif; font-style: italic;">Idul Fitri 1447 H</h2>

            <div class="countdown-box mb-5">
                <span id="countdown"><i class="fas fa-hourglass-half me-2"></i> Menghitung Hari...</span>
            </div>

            <p class="lead mb-5 mx-auto" style="max-width: 600px; opacity: 0.9;">
                Taqabbalallahu minna wa minkum. <br>
                Semoga keberkahan dan kebahagiaan menyertai setiap langkah kita. <br>
                Salam hangat dari <strong>Fauziyyah Azzahra</strong> 🙏
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="/gallery" class="btn-outline-glass">
                    <i class="fas fa-camera-retro me-2"></i> Gallery Momen
                </a>
                <a href="/journal" class="btn-outline-glass">
                    <i class="fas fa-book-open me-2"></i> Journal Harian
                </a>
                <a href="/vlog" class="btn-outline-glass">
                    <i class="fas fa-play-circle me-2"></i> Sinema Vlog
                </a>
                <a href="/about" class="btn-outline-glass">
                    <i class="fas fa-user-circle me-2"></i> Tentang Saya
                </a>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h3 class="fw-bold">Pesan Cinta Keluarga</h3>
            <hr class="w-25 mx-auto" style="height: 3px; background: white; border:none; opacity: 0.5;">
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="message-card text-center shadow">
                    <i class="fas fa-quote-left quote-icon"></i>
                    <p class="fs-5 italic">"Semoga hati kita kembali suci dan penuh maaf di hari yang fitri ini."</p>
                    <h6 class="fw-bold mt-3 text-success">— Mama</h6>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="message-card text-center shadow">
                    <i class="fas fa-quote-left quote-icon"></i>
                    <p class="fs-5">"Kemenangan sejati adalah saat kita mampu memaafkan diri sendiri dan sesama."</p>
                    <h6 class="fw-bold mt-3 text-success">— Ayah</h6>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="message-card text-center shadow">
                    <i class="fas fa-quote-left quote-icon"></i>
                    <p class="fs-5">"Selamat Lebaran!"</p>
                    <h6 class="fw-bold mt-3 text-success">— Ilham dan Nindi</h6>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 mt-5 text-center">
        <div class="container">
            <p class="mb-0 opacity-75">© 2026 Crafted with ❤️ by Fauziyyah Azzahra</p>
            <div class="mt-2">
                <small>PTIK 6E | Bukittinggi</small>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();

        // Countdown Logic 2026
        var countDate = new Date("Mar 20, 2026 00:00:00").getTime();

        function updateCountdown() {
            var now = new Date().getTime();
            var distance = countDate - now;

            var days = Math.floor(distance / (1000 * 60 * 60 * 24));
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));

            if (distance < 0) {
                document.getElementById("countdown").innerHTML = "🎉 Selamat Hari Raya Idul Fitri!";
            } else {
                document.getElementById("countdown").innerHTML =
                    `<i class="fas fa-moon me-2"></i> Lebaran: ${days} Hari ${hours} Jam Lagi`;
            }
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();
    </script>
</body>

</html>