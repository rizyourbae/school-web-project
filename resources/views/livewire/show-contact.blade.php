<main class="main">
    <x-page-header
        title="Kontak Madrasah"
        subtitle="Hubungi kami untuk informasi akademik, layanan PPDB, dan keperluan administrasi madrasah."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kontak'],
        ]" />

    @php
    $rawPhone = preg_replace('/\D+/', '', $contact?->no_hp ?? '628115817272');
    if (str_starts_with($rawPhone, '0')) {
    $rawPhone = '62' . substr($rawPhone, 1);
    }
    $waPhone = $rawPhone ?: '628115817272';
    $mapsLink = 'https://maps.google.com/?q=' . urlencode('Madrasah Aliyah Negeri 2 Samarinda');
    @endphp

    <!-- Contact Section -->
    <section id="contact" class="contact section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <!-- Contact Info Boxes -->
            <div class="row gy-4 mb-5">
                <div class="col-lg-4">
                    <div class="contact-info-box">
                        <div class="icon-box">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Alamat Madrasah</h4>
                            <p>{{ $contact?->alamat ?? 'Jl. Harmonika No. 98, Samarinda' }}</p>
                            <a href="{{ $mapsLink }}" target="_blank" rel="noopener noreferrer" class="contact-quick-link">
                                Buka di Google Maps <i class="bi bi-box-arrow-up-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="contact-info-box">
                        <div class="icon-box">
                            <i class="bi bi-whatsapp"></i>
                        </div>
                        <div class="info-content">
                            <h4>WhatsApp Resmi</h4>
                            <p>{{ $contact?->no_hp ?? '+62 811 5817 272' }}</p>
                            <a href="https://api.whatsapp.com/send?phone={{ urlencode($waPhone) }}" target="_blank" rel="noopener noreferrer" class="contact-quick-link">
                                Chat Langsung <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="contact-info-box">
                        <div class="icon-box">
                            <i class="bi bi-headset"></i>
                        </div>
                        <div class="info-content">
                            <h4>Jam Operasional</h4>
                            <p>{{ $contact?->ket_1 ?? 'Senin - Jumat: 07.00 - 16.00 WITA' }}</p>
                            @if ($contact?->ket_2)
                            <p>{{ $contact->ket_2 }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Google Maps (Full Width) -->
        <div class="map-section">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.6721253457154!2d117.1499372!3d-0.4904883!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2df67f136f3bbe65%3A0x52ab3b6585ecdc7d!2sMadrasah%20Aliyah%20Negeri%202%20Samarinda!5e0!3m2!1sid!2sid!4v1751500993872!5m2!1sid!2sid"
                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade" title="Lokasi MAN 2 Samarinda"></iframe>
        </div>

        <!-- Contact Form Section (Overlapping) -->
        <div class="container form-container-overlap">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="contact-form-wrapper">
                        <div class="text-center mb-4">
                            <h2 class="mb-3">Kirim Pesan via WhatsApp</h2>
                            <p class="text-muted mb-0">Isi formulir singkat di bawah untuk terhubung langsung dengan admin layanan MAN 2 Samarinda.</p>
                        </div>

                        <form onsubmit="return window.sendMessage(this);" data-wa-phone="{{ $waPhone }}">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="name" class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                                        <div class="input-with-icon">
                                            <i class="bi bi-person"></i>
                                            <input type="text" class="form-control" name="name" id="name"
                                                placeholder="Masukkan nama Anda" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="email" class="form-label small fw-semibold text-muted">Email</label>
                                        <div class="input-with-icon">
                                            <i class="bi bi-envelope"></i>
                                            <input type="email" class="form-control" name="email" id="email"
                                                placeholder="nama@email.com" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label for="subject" class="form-label small fw-semibold text-muted">Subjek Pesan</label>
                                        <div class="input-with-icon">
                                            <i class="bi bi-text-left"></i>
                                            <input type="text" class="form-control" name="subject" id="subject"
                                                placeholder="Contoh: Informasi PPDB / Legalisir" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group mb-0">
                                        <label for="message" class="form-label small fw-semibold text-muted">Isi Pesan</label>
                                        <div class="input-with-icon">
                                            <i class="bi bi-chat-dots message-icon"></i>
                                            <textarea class="form-control" name="message" id="message"
                                                placeholder="Tuliskan pertanyaan atau pesan Anda di sini..." rows="5" required></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 d-none wa-feedback">
                                    <div class="alert alert-success rounded-3 py-2 px-3 mb-0 small">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Membuka WhatsApp di tab baru. Jika belum terbuka otomatis, pastikan pop-up tidak diblokir.
                                    </div>
                                </div>

                                <div class="col-12 text-center pt-2">
                                    <button type="submit" class="btn btn-primary btn-submit rounded-pill px-5">
                                        <i class="bi bi-whatsapp me-2"></i> Kirim Pesan via WhatsApp
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Contact Section -->
</main>