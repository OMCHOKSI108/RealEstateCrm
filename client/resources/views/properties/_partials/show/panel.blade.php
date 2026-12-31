<section class="editorial-gallery" aria-label="{{ __('Property photographs') }}">
        <figure class="editorial-gallery-main">
            <a href="{{ $propertyPhotos->first()->url }}" target="_blank" rel="noopener noreferrer">
                <x-property-photograph :photo="$propertyPhotos->first()" :address="$property->full_address" :priority="true" />
            </a>
            @if($propertyPhotos->first()->caption)<figcaption>{{ $propertyPhotos->first()->caption }}</figcaption>@endif
        </figure>
        @if($propertyPhotos->count() > 1)
            <div class="editorial-gallery-thumbs">
                @foreach($propertyPhotos->skip(1)->take(3) as $photo)
                    <a href="{{ $photo->url }}" target="_blank" rel="noopener noreferrer"><x-property-photograph :photo="$photo" :address="$property->full_address" /></a>
                @endforeach
            </div>
        @endif
        <p class="mt-3 mb-0"><a href="{{ route('leads.show', $property->lead_id) }}" class="editorial-text-link">{{ __('View all photos & activity') }} <span aria-hidden="true">↗</span></a></p>
    </section>