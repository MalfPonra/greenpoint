<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green-Point | Ubah Sampah Jadi Poin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        body { background-color: #f8f9fa; font-family: 'Arial', sans-serif; overflow-x: hidden; }
        .search-box {
            background-color: #f0f2f5;
            border: 1px solid #ced4da;
            border-radius: 10px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            width: 100%;
            max-width: 400px;
        }
        .search-box input { border: none; background: transparent; width: 100%; outline: none; }
        .headline { color: #5a922a; font-weight: bold; font-size: 3.5rem; line-height: 1.2; }
        .btn-green { background-color: #7ab342; color: white; border: none; padding: 12px 25px; border-radius: 8px; text-decoration: none; display: inline-block; font-weight: bold; }
        .btn-green:hover { background-color: #689a35; color: white; }

        #about-us, #contact-us { scroll-margin-top: 70px; }
        .form-control { border: none; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    </style>
</head>
<body id="home">

    <nav class="navbar navbar-expand-lg navbar-light bg-transparent px-5 py-4">
        <div class="container-fluid d-flex align-items-center">
            <div style="flex: 1;">
                <a class="navbar-brand" href="#home">
                    <img src="assets/img/logo.png" width="120" alt="Logo">
                </a>
            </div>
            <div class="d-flex justify-content-end" style="flex: 1;">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav gap-4 fw-bold">
                        <li class="nav-item"><a class="nav-link text-success" href="#home">Home</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="login.php">Mulai Setor</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="#contact-us">Contact Us</a></li>
                        <li class="nav-item"><a class="nav-link text-dark" href="#about-us">About Us</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row align-items-center">
            <div class="col-md-6">
                <a href="login.php" class="btn btn-green mb-3 shadow-sm">Mulai Setor</a>
                <h1 class="headline">Ubah Sampah,<br>Jadi Poin</h1>
                <p class="text-muted fs-5 mt-3">Setorkan sampahmu, kumpulkan poinnya, dan tukarkan dengan berbagai reward menarik demi bumi yang lebih hijau.</p>
            </div>
            <div class="col-md-6 text-center">
                <img src="assets/img/sampah.png" class="img-fluid" alt="Trash Can" style="max-height: 500px;">
            </div>
        </div>
    </div>

    <div id="about-us" class="container py-5 mt-5">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10">
                <hr class="mb-5">
                <h2 class="fw-bold mb-4" style="color: #5a922a;">Apa itu Green-Point?</h2>
                <p class="lead text-muted mb-5">Green-Point adalah platform inovatif yang dirancang untuk mengelola bank sampah secara digital. Kami percaya bahwa setiap sampah memiliki nilai nyata bagi lingkungan dan masyarakat.</p>
                
                <div class="row text-start mt-5">
                    <div class="col-md-6 mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <h4 class="fw-bold text-success mb-0">Sistem Poin</h4>
                        </div>
                        <p class="text-secondary">Setiap kilogram sampah yang Anda setorkan, baik itu plastik, kertas, maupun logam, akan dihitung secara otomatis oleh admin menjadi poin. Poin ini akan langsung masuk ke akun Anda dan bisa dipantau secara real-time melalui Dashboard Warga.</p>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <h4 class="fw-bold text-success mb-0">Tukar Hadiah</h4>
                        </div>
                        <p class="text-secondary">Kumpulkan poin sebanyak-banyaknya untuk ditukarkan dengan berbagai reward menarik yang tersedia. Mulai dari sembako hingga uang tunai, semua bisa Anda dapatkan hanya dengan menjaga kebersihan lingkungan bersama Green-Point.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="contact-us" class="container py-5 mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <hr class="mb-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold" style="color: #5a922a;">Contact Us</h2>
                    <p class="text-muted">Punya pertanyaan? Kirimkan pesan Anda di bawah ini!</p>
                </div>
                <div class="row g-5">
                    <div class="col-md-5">
                        <div class="mb-4"><h5 class="fw-bold text-success"><i class="fas fa-envelope me-2"></i> Email</h5><p class="text-secondary">info@greenpoint.id</p></div>
                        <div class="mb-4"><h5 class="fw-bold text-success"><i class="fas fa-phone me-2"></i> WhatsApp</h5><p class="text-secondary">+62 812 3456 7890</p></div>
                    </div>
                    <div class="col-md-7">
                        <form action="proses_kontak.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <input type="text" name="nama" class="form-control p-3" placeholder="Nama Anda" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <input type="email" name="email" class="form-control p-3" placeholder="Email Anda" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <textarea name="pesan" class="form-control p-3" rows="4" placeholder="Pesan Anda" required></textarea>
                            </div>
                            <button type="submit" class="btn btn-green w-100 p-3 fw-bold">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <footer class="py-5 mt-5" style="background-color: #7ab342; color: white;">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 text-center text-md-start">
                <img src="assets/img/logo.png" width="120"  alt="Logo Green-Point">
            </div>

            <div class="col-md-4">
                <div class="d-flex mb-3">
                    <i class="fas fa-envelope me-3 mt-1"></i>
                    <span>GreenPoint.team@gmail.com</span>
                </div>
                <div class="d-flex">
                    <i class="fas fa-map-marker-alt me-3 mt-1"></i>
                    <span>Jl Cilangkap Raya No 919 Kec Cipayung, Kota Jakarta Timur, Daerah Khusus IbuKota Jakarta</span>
                </div>
            </div>

            <div class="col-md-2">
                <h5 class="fw-bold mb-3">Situs</h5>
                <ul class="list-unstyled">
                    <li><a href="#home" class="text-white text-decoration-none">Home</a></li>
                    <li><a href="#home" class="text-white text-decoration-none">Mulai Setor</a></li>
                    <li><a href="#about-us" class="text-white text-decoration-none">About Us</a></li>
                    <li><a href="#contact-us" class="text-white text-decoration-none">Contact Us</a></li>
                </ul>
            </div>
        </div>
        </div>
    </div>
</footer>

<style>
    .newsletter-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }
</style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>