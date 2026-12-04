@props(['shareLinks', 'title', 'subject' => 'konten'])

<div class="d-flex flex-wrap align-items-center gap-2 share-bar">
    <span class="text-muted small fw-medium me-1">Bagikan:</span>
    <a href="{{ $shareLinks['whatsapp'] }}" target="_blank" rel="noopener noreferrer"
        aria-label="Bagikan {{ $subject }} ke WhatsApp"
        class="btn btn-success btn-sm rounded-pill px-3">
        <i class="bi bi-whatsapp me-1"></i> WhatsApp
    </a>
    <a href="{{ $shareLinks['telegram'] }}" target="_blank" rel="noopener noreferrer"
        aria-label="Bagikan {{ $subject }} ke Telegram"
        class="btn btn-outline-primary btn-sm rounded-pill px-3">
        <i class="bi bi-telegram me-1"></i> Telegram
    </a>
    <a href="{{ $shareLinks['facebook'] }}" target="_blank" rel="noopener noreferrer"
        aria-label="Bagikan {{ $subject }} ke Facebook"
        title="Bagikan ke Facebook"
        class="btn btn-outline-primary btn-sm rounded-pill px-2">
        <i class="bi bi-facebook"></i>
    </a>
    <a href="{{ $shareLinks['x'] }}" target="_blank" rel="noopener noreferrer"
        aria-label="Bagikan {{ $subject }} ke X"
        title="Bagikan ke X"
        class="btn btn-outline-dark btn-sm rounded-pill px-2">
        <i class="bi bi-twitter-x"></i>
    </a>
    <button type="button"
        onclick="window.copyShareLink(this, @js($shareLinks['url']))"
        aria-label="Salin tautan {{ $subject }}"
        class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-link-45deg me-1"></i> <span class="copy-label">Salin Link</span>
    </button>
    <button type="button"
        data-native-share
        onclick="window.nativeShare(@js($title), @js($shareLinks['url']))"
        aria-label="Bagikan {{ $subject }} melalui perangkat"
        class="btn btn-outline-success btn-sm rounded-pill px-3 d-none">
        <i class="bi bi-share me-1"></i> Bagikan
    </button>
</div>
