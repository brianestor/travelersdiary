@extends('layouts.site')

@section('content')
    @php
        $places = [
            ['id' => 'tanzania', 'name' => __('Tanzania'), 'image' => 'elephant.jpg', 'alt' => __('An elephant standing in green grass with hills behind it')],
            ['id' => 'kenya', 'name' => __('Kenya'), 'image' => 'lion.jpg', 'alt' => __('A male lion standing beside a river in dry grass')],
            ['id' => 'uganda', 'name' => __('Uganda'), 'image' => 'uganda.jpg', 'alt' => __('Mist over a green forest')],
            ['id' => 'rwanda', 'name' => __('Rwanda'), 'image' => 'rwanda.jpg', 'alt' => __('Rolling green hills')],
            ['id' => 'zanzibar', 'name' => __('Zanzibar'), 'image' => 'zanzibar.jpg', 'alt' => __('A quiet coast and a dhow')],
        ];
        $filters = [
            'all' => __('All'),
            'tanzania' => __('Tanzania'),
            'kenya' => __('Kenya'),
            'uganda' => __('Uganda'),
            'rwanda' => __('Rwanda'),
            'zanzibar' => __('Zanzibar'),
            'kilimanjaro' => __('Kilimanjaro'),
        ];
    @endphp
    <div class="mx-auto max-w-6xl px-5 py-12">
        <p class="text-xs font-light tracking-[0.22em] text-pale">{{ __('The routes') }}</p>
        <h1 class="display mt-3 text-4xl text-gold sm:text-5xl">{{ __('Popular safari') }}</h1>
        <p class="mt-4 max-w-2xl font-light leading-7 tracking-wide text-mist">
            {{ __('Two journeys are listed with departures. The desk also plans routes in Tanzania, Kenya, Uganda, Rwanda, and Zanzibar.') }}
        </p>

        <h2 class="display mt-10 text-2xl text-gold">{{ __('Where we work') }}</h2>
        <div class="side-row mt-4">
            @foreach ($places as $place)
                <a id="{{ $place['id'] }}" href="#listed-routes" class="side-card place-card" data-place="{{ $place['id'] }}">
                    <img src="{{ asset('media/'.$place['image']) }}" alt="{{ $place['alt'] }}">
                    <span>
                        <strong>{{ $place['name'] }}</strong>
                        {{ __('Where we work') }}
                    </span>
                </a>
            @endforeach
        </div>

        <h2 id="listed-routes" class="display mt-12 text-2xl text-gold">{{ __('Listed routes') }}</h2>
        <div class="chip-row mt-4" role="group" aria-label="{{ __('Listed routes') }}">
            @foreach ($filters as $key => $label)
                <button type="button" class="chip" data-filter="{{ $key }}" aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}">{{ $label }}</button>
            @endforeach
        </div>
        <div class="side-row mt-4" id="route-row">
            @foreach ($tours as $tour)
                @php $still = \App\Support\Media::still($tour->slug); @endphp
                <article class="side-card route-slide" data-country="{{ \Illuminate\Support\Str::slug($tour->country) }}" style="background-image: url('{{ asset(ltrim($still['src'], '/')) }}')">
                    <div>
                        <p class="text-xs tracking-[0.14em]">{{ $tour->country }} · {{ trans_choice('{1} :count day|[2,*] :count days', $tour->duration_days, ['count' => $tour->duration_days]) }}</p>
                        <h3 class="display mt-2 text-2xl">{{ $tour->title }}</h3>
                        <p class="mt-2 text-sm">{{ __('From :price per person', ['price' => \App\Support\Format::money($tour->priceFrom())]) }}</p>
                        <a href="{{ route('safari', $tour->slug) }}" class="mt-4 inline-flex rounded-full border border-white/70 px-4 py-2 text-sm">{{ __('View the route') }}</a>
                    </div>
                </article>
            @endforeach
        </div>
        <p id="route-empty" class="mt-4 hidden font-light leading-7 text-mist"></p>
    </div>
    <script>
        (function () {
            var row = document.getElementById('route-row');
            var empty = document.getElementById('route-empty');
            var chips = [...document.querySelectorAll('[data-filter]')];
            var cards = [...row.querySelectorAll('[data-country]')];
            var desk = @json(__('The desk can plan a route in :place. There is no fixed departure listed here yet.'));
            function apply(key, label) {
                chips.forEach(function (chip) {
                    chip.setAttribute('aria-pressed', chip.dataset.filter === key ? 'true' : 'false');
                });
                var shown = 0;
                cards.forEach(function (card) {
                    var match = key === 'all' || card.dataset.country === key;
                    card.hidden = !match;
                    if (match) shown += 1;
                });
                empty.classList.toggle('hidden', shown > 0);
                empty.textContent = desk.replace(':place', label);
            }
            chips.forEach(function (chip) {
                chip.addEventListener('click', function () {
                    apply(chip.dataset.filter, chip.textContent.trim());
                });
            });
            document.querySelectorAll('[data-place]').forEach(function (tile) {
                tile.addEventListener('click', function () {
                    var chip = chips.find(function (item) { return item.dataset.filter === tile.dataset.place; });
                    if (chip) apply(chip.dataset.filter, chip.textContent.trim());
                });
            });
            var hash = (location.hash || '').replace('#', '');
            var fromHash = chips.find(function (item) { return item.dataset.filter === hash; });
            if (fromHash) apply(fromHash.dataset.filter, fromHash.textContent.trim());
        })();
    </script>
@endsection
