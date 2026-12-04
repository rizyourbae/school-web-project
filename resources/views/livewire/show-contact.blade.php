<main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/education/lapangan.webp);">
        <div class="container position-relative">
            <h1>Kontak Madrasah</h1>
            <p>Hubungi Kami Untuk Informasi Lebih Lanjut.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a wire:navigate href="{{ route('home') }}">Beranda</a></li>
                    <li class="current">Kontak</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Page Title -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <!-- Contact Info Boxes -->
            <div class="row gy-4 mb-5">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-info-box">
                        <div class="icon-box">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Alamat Madrasah</h4>
                            <p>{{ $contact?->alamat ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-info-box">
                        <div class="icon-box">
                            <i class="bi bi-whatsapp"></i>
                        </div>
                        <div class="info-content">
                            <h4>WhatsApp</h4>
                            <p>{{ $contact?->no_hp ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="contact-info-box">
                        <div class="icon-box">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div class="info-content">
                            <h4>Jam Operasional</h4>
                            <p>{{ $contact?->ket_1 ?? '-' }}</p>
                            <p>{{ $contact?->ket_2 ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Google Maps (Full Width) -->
        <div class="map-section" data-aos="fade-up" data-aos-delay="200">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6721253457154!2d117.1499372!3d-0.4904883!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df67f136f3bbe65%3A0x52ab3b6585ecdc7d!2sMadrasah%20Aliyah%20Negeri%202%20Samarinda!5e0!3m2!1sid!2sid!4v1751500993872!5m2!1sid!2sid"
                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <!-- Contact Form Section (Overlapping) -->
        <div class="container form-container-overlap">
            <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
                <div class="col-lg-10">
                    <div class="contact-form-wrapper">
                        <h2 class="text-center mb-4">WhatsApp Kami</h2>

                        <!-- Ubah action menjadi "#" dan gunakan onsubmit -->
                        <form onsubmit="sendMessage(); return false;" class="php-email-form">
                            <div class="row g-3">

                                <!-- Nama -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="input-with-icon">
                                            <i class="bi bi-person"></i>
                                            <input type="text" class="form-control" name="name" id="name"
                                                placeholder="Nama" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="input-with-icon">
                                            <i class="bi bi-envelope"></i>
                                            <input type="email" class="form-control" name="email" id="email"
                                                placeholder="email" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subject -->
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="input-with-icon">
                                            <i class="bi bi-text-left"></i>
                                            <input type="text" class="form-control" name="subject" id="subject"
                                                placeholder="Subjek Pesan" required>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pesan -->
                                <div class="col-12">
                                    <div class="form-group">
                                        <div class="input-with-icon">
                                            <i class="bi bi-chat-dots message-icon"></i>
                                            <textarea class="form-control" name="message" id="message" placeholder="Isi Pesan..." style="height: 180px"
                                                required></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tombol -->
                                <div class="col-12 text-center">
                                    <button type="submit" class="btn btn-primary btn-submit">Kirim Pesan</button>
                                </div>
                            </div>
                        </form>

                        <!-- SCRIPT Kirim ke WhatsApp -->
                        <script>
                            function sendMessage() {
                                const name = document.getElementById("name").value;
                                const email = document.getElementById("email").value;
                                const subject = document.getElementById("subject").value;
                                const message = document.getElementById("message").value;

                                const url = "https://api.whatsapp.com/send?phone=628115817272&text=" +
                                    "Halo%20MAN%202%20Samarinda.%0A" +
                                    "Saya%3A%20*" + encodeURIComponent(name) + "*%0A" +
                                    "Email%3A%20*" + encodeURIComponent(email) + "*%0A" +
                                    "Subjek%3A%20*" + encodeURIComponent(subject) + "*%0A%0A" +
                                    "*" + encodeURIComponent(message) + "*";

                                window.open(url, "_blank");
                            }
                        </script>

                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /Contact Section -->

</main>