@extends('templates.app')

@section('title', 'Dashboard | KSM Finance')

@section('content')
    @php
        $chartWidth = 630;
        $chartHeight = 130;
        $chartPointsString = collect($chartPoints)
            ->map(fn ($value, $index) => (($index * ($chartWidth / (count($chartPoints) - 1))).','.($chartHeight - $value)))
            ->implode(' ');
        $peakIndex = 7;
        $peakX = $peakIndex * ($chartWidth / (count($chartPoints) - 1));
        $peakY = $chartHeight - $chartPoints[$peakIndex];
    @endphp

    <div class="dashboard-grid">
        <section class="dashboard-card-panel">
            <div class="section-kicker mb-4">
                <i class="bi bi-grid-fill"></i>
                <span>Dashboard</span>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title mb-0">My Card</h2>
            </div>

            <div class="card-stack mb-4">
                @include('partials.dashboard-card', ['card' => $card])

                <button class="add-card-button" type="button">
                    <span class="add-card-icon">+</span>
                    <span>Add New<br>Card</span>
                </button>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="section-title mb-0">Transaction</h2>
                <button class="filter-pill" type="button">Monthly <i class="bi bi-chevron-down ms-2"></i></button>
            </div>

            @include('partials.transaction-list', ['transactions' => $transactions])
        </section>

        <section class="analytics-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div class="segmented-control">
                    <button type="button">Expenses</button>
                    <button class="active" type="button">Income</button>
                </div>
                <button class="filter-pill" type="button">Weekly <i class="bi bi-chevron-down ms-2"></i></button>
            </div>

            <div class="income-chart">
                <svg viewBox="0 0 {{ $chartWidth }} {{ $chartHeight }}" role="img" aria-label="Weekly income chart">
                    @for ($line = 0; $line <= 6; $line++)
                        <line x1="{{ $line * ($chartWidth / 6) }}" y1="0" x2="{{ $line * ($chartWidth / 6) }}" y2="{{ $chartHeight }}" />
                    @endfor
                    <polyline points="{{ $chartPointsString }}" />
                    <circle cx="{{ $peakX }}" cy="{{ $peakY }}" r="9" />
                    <circle class="chart-marker-dot" cx="{{ $peakX }}" cy="{{ $peakY }}" r="4" />
                </svg>
                <div class="chart-tooltip" style="left: {{ ($peakX / $chartWidth) * 100 }}%; top: {{ max(0, ($peakY / $chartHeight) * 100 - 16) }}%;">
                    $1,087.00
                </div>
                <div class="chart-days">
                    @foreach (['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                        <span>{{ $day }}</span>
                    @endforeach
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                <h2 class="section-title mb-0">History</h2>
                <a class="small text-decoration-none text-muted" href="#">See All</a>
            </div>

            <div class="vstack gap-3">
                @forelse ($historyItems as $item)
                    <div class="history-row">
                        <div class="transaction-icon"><i class="bi bi-{{ $item->icon_key }}"></i></div>
                        <div>
                            <strong>{{ $item->title }}</strong>
                            <span>{{ $item->transaction_date->format('F d, Y') }}</span>
                        </div>
                        <strong class="ms-auto">${{ number_format((float) $item->amount, 0) }}</strong>
                    </div>
                @empty
                    <div class="empty-state">No payment history yet.</div>
                @endforelse
            </div>
        </section>

        <aside class="side-panel">
            <div class="panel-actions mb-4">
                <button class="icon-button" type="button" aria-label="Filters"><i class="bi bi-sliders2"></i></button>
                <button class="icon-button" type="button" aria-label="Settings"><i class="bi bi-gear"></i></button>
                <button class="icon-button" type="button" aria-label="More"><i class="bi bi-three-dots"></i></button>
            </div>

            <h2 class="section-title mb-3">Recent Contact</h2>
            <div class="contact-strip mb-4">
                @foreach ($contacts as $contact)
                    <button class="contact-avatar" type="button" title="{{ $contact->name }}" style="--avatar-color: {{ $contact->avatar_color }}">
                        {{ $contact->initials }}
                    </button>
                @endforeach
            </div>

            <h2 class="section-title mb-3">Services</h2>
            @include('partials.service-grid', ['services' => $services])

            <div class="carousel-dots my-4" aria-hidden="true">
                <span class="active"></span><span></span><span></span><span></span>
            </div>

            <h2 class="section-title mb-3">Send Money</h2>
            <div class="send-money-card">
                <label class="form-label text-muted small" for="amount">Enter the amount</label>
                <div class="amount-input">
                    <span>$</span>
                    <input id="amount" type="text" value="784,00" aria-label="Transfer amount">
                    <i class="bi bi-cash-coin"></i>
                </div>

                <div class="recipient-row">
                    <span class="profile-avatar small"><i class="bi bi-wallet2"></i></span>
                    <span>{{ $contacts->first()?->name ?? 'Camilla Marthin' }}</span>
                    <i class="bi bi-chevron-down ms-auto"></i>
                </div>

                <button class="btn btn-primary w-100 rounded-4 py-3" type="button">Send Money</button>
            </div>
        </aside>
    </div>
@endsection
