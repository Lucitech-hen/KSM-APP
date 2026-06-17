<div class="payment-card" style="--card-accent: {{ $card->accent_color }};">
    <div class="payment-card-pattern">
        @for ($line = 0; $line < 6; $line++)
            <span style="--line-offset: {{ $line * 11 }}px"></span>
        @endfor
    </div>
    <div class="d-flex justify-content-between align-items-start position-relative">
        <i class="bi bi-wallet2 fs-4"></i>
        <span class="badge rounded-pill text-bg-dark">{{ ucfirst($card->status) }}</span>
    </div>
    <div class="payment-chip position-relative mt-auto"></div>
    <div class="position-relative">
        <p class="payment-number mb-1">1234 - 0837 - 9374 - {{ $card->last_four }}</p>
        <small>{{ $card->holder_name }}</small>
    </div>
    <div class="payment-card-side">
        <i class="bi bi-wallet2"></i>
        <span>{{ $card->brand }}</span>
    </div>
</div>
