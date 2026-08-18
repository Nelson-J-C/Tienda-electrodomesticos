<main class="electro-error-layout">

    <section class="electro-error-card">

        <div class="electro-error-card__icon">
            <i class="{{ $icon }}"></i>
        </div>

        <span class="electro-error-card__status">
            {{ $code }}
        </span>

        <h1 class="electro-error-card__title">
            {{ $title }}
        </h1>

        <p class="electro-error-card__description">
            {{ $description }}
        </p>

        <div class="electro-error-card__actions">
            <a href="{{ url('/') }}" class="electro-primary-button electro-primary-button--inline">
                <i class="bi bi-house-door-fill electro-primary-button__icon"></i>
                Volver atras
            </a>
        </div>
    </section>
</main>
