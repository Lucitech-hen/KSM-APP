<div class="vstack gap-3">
    @forelse ($transactions as $transaction)
        <div class="transaction-row">
            <div class="transaction-icon"><i class="bi bi-{{ $transaction->icon_key }}"></i></div>
            <div class="transaction-copy">
                <strong>{{ $transaction->title }}</strong>
                <span>{{ $transaction->transaction_date->format('F d, Y') }}</span>
            </div>
            <div class="transaction-amount">${{ number_format((float) $transaction->amount, 0) }}</div>
            <button class="btn btn-link text-dark p-0" type="button" aria-label="More options">
                <i class="bi bi-three-dots"></i>
            </button>
        </div>
    @empty
        <div class="empty-state">
            <i class="bi bi-receipt"></i>
            <p class="mb-0">No transactions yet.</p>
        </div>
    @endforelse
</div>
