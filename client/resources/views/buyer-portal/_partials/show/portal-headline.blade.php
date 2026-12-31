<section class="bp-hero container" aria-labelledby="portal-headline">
        <div class="bp-hero-copy">
            @if($tenant->logo_path)
                <img src="{{ asset('storage/' . $tenant->logo_path) }}" alt="{{ $tenant->name }}" class="bp-logo">
            @endif
            <span class="editorial-kicker">{{ $isRE ? __('Homes. Places. Possibilities.') : __('Property. Perspective. Possibility.') }}</span>
            <h1 id="portal-headline">{{ $tenant->buyer_portal_headline ?: $tenant->name }}</h1>
            <p>{{ $tenant->buyer_portal_description ?: ($isRE ? __('Find a place that feels like you. Explore available properties and tell us what you have in mind.') : __('A considered approach to your next investment. Explore available properties and find the right opportunity.')) }}</p>
            <a href="#properties" class="editorial-text-link">{{ __('Explore the collection') }} <span aria-hidden="true">↓</span></a>
        </div>
        <figure class="bp-hero-photograph">
            @include('layouts._editorial-photograph')
            <figcaption>{{ __('Architecture & landscape') }} · <a href="https://unsplash.com/photos/sHaEWugVo9s" target="_blank" rel="noopener noreferrer">{{ __('Alex Geerts / Unsplash') }}</a></figcaption>
        </figure>
    </section>