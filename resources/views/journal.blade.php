<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Journal Lebaran - Fauziyyah Azzahra</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            /* Gradasi Hijau sesuai gambar referensi */
            background: linear-gradient(135deg, #12a47b 0%, #a2d14b 100%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            color: white;
        }

        .journal-container {
            width: 100%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.1);
            /* Efek Glass */
            backdrop-filter: blur(15px);
            border-radius: 30px;
            padding: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Styling Timeline */
        .timeline {
            position: relative;
            padding-left: 20px;
        }

        .timeline-item {
            display: flex;
            position: relative;
            padding-bottom: 40px;
        }

        /* Garis vertikal */
        .timeline-item:not(:last-child)::after {
            content: "";
            position: absolute;
            left: 116px;
            /* Posisi pas di tengah dot */
            top: 30px;
            bottom: 0;
            width: 2px;
            background: rgba(255, 255, 255, 0.3);
        }

        .time {
            min-width: 100px;
            font-weight: 700;
            font-size: 1.1rem;
            color: #ffffff;
            padding-top: 5px;
        }

        .dot-container {
            margin: 0 25px;
            padding-top: 10px;
        }

        .dot {
            width: 16px;
            height: 16px;
            background: #fdf51c;
            /* Kuning terang sesuai gambar */
            border-radius: 50%;
            box-shadow: 0 0 15px rgba(253, 245, 28, 0.6);
            z-index: 2;
            position: relative;
        }

        .content h4 {
            font-weight: 700;
            font-size: 1.3rem;
            margin-bottom: 5px;
            color: #ffffff;
        }

        .content p {
            font-size: 1.05rem;
            line-height: 1.6;
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
        }

        /* Tombol Kembali */
        .btn-back {
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: white;
            padding: 10px 25px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-back:hover {
            background: white;
            color: #12a47b;
        }

        @media (max-width: 600px) {
            .journal-container {
                padding: 30px 20px;
            }

            .time {
                min-width: 70px;
                font-size: 0.9rem;
            }

            .dot-container {
                margin: 0 15px;
            }

            .content h4 {
                font-size: 1.1rem;
            }

            .content p {
                font-size: 0.9rem;
            }

            .timeline-item:not(:last-child)::after {
                left: 86px;
            }
        }
    </style>
</head>

<body>

    <div class="journal-container shadow">
        <div class="timeline">

            <div class="timeline-item">
                <div class="time">07:00 WIB</div>
                <div class="dot-container">
                    <div class="dot"></div>
                </div>
                <div class="content">
                    <h4>Salat Idul Fitri</h4>
                    <p>Momen penuh syukur melaksanakan Salat Id berjamaah. Suasana pagi Bukittinggi yang sejuk menambah kekhidmatan.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="time">09:00 WIB</div>
                <div class="dot-container">
                    <div class="dot"></div>
                </div>
                <div class="content">
                    <h4>Sungkeman & Maaf-maafan</h4>
                    <p>Berkumpul bersama keluarga besar. Momen haru saat bersimpuh memohon maaf kepada orang tua tercinta.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="time">10:30 WIB</div>
                <div class="dot-container">
                    <div class="dot"></div>
                </div>
                <div class="content">
                    <h4>Sarapan Soto & Rendang</h4>
                    <p>Tradisi makan bersama dengan menu andalan Rendang Padang dan Soto masakan Mama yang tiada tandingannya.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="time">13:00 WIB</div>
                <div class="dot-container">
                    <div class="dot"></div>
                </div>
                <div class="content">
                    <h4>Ziarah ke Makam</h4>
                    <p>Mengunjungi makam keluarga untuk mendoakan sanak saudara yang telah mendahului kita.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="time">16:00 WIB</div>
                <div class="dot-container">
                    <div class="dot"></div>
                </div>
                <div class="content">
                    <h4>Silaturahmi ke Tetangga</h4>
                    <p>Berkunjung ke rumah tetangga sekitar untuk mempererat tali silaturahmi sambil menikmati camilan khas Lebaran.</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="time">20:00 WIB</div>
                <div class="dot-container">
                    <div class="dot"></div>
                </div>
                <div class="content">
                    <h4>Family Time</h4>
                    <p>Menghabiskan waktu malam dengan bercengkrama, sambil jalan jalan diluar.</p>
                </div>
            </div>

        </div>

        <div class="text-center">
            <a href="/" class="btn-back">
                <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

</body>

</html>