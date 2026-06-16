<div class="row g-3">
    @foreach ($services as $service)
        <div class="col-6">
            <button class="service-card" type="button">
                <i class="bi bi-{{ $service->icon_key }}"></i>
                <span>{{ $service->name }}</span>
            </button>
        </div>
    @endforeach
</div>
