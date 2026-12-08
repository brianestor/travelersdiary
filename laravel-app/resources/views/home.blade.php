@extends('layouts.site')

@section('content')
    @php $media = \App\Support\Media::all(); @endphp
    <div>
        <x-split :item="$media['plains']" hero>
            <form class="trip-card" method="get" action="{{ route('plan') }}">
                <p class="trip-card-title">{{ __('Where do we start?') }}</p>
                <div class="trip-card-kinds">
                    <label>
                        <input type="radio" name="type" value="safari" checked>
                        <span class="trip-kind-mark" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><circle cx="8" cy="7" r="2.1"/><circle cx="12.2" cy="5.2" r="2.1"/><circle cx="16.2" cy="7.2" r="2.1"/><circle cx="15.2" cy="11.2" r="1.8"/><ellipse cx="10.2" cy="15.6" rx="4.2" ry="3.4"/></svg>
                        </span>
                        {{ __('Safari') }}
                    </label>
                    <label>
                        <input type="radio" name="type" value="kilimanjaro">
                        <span class="trip-kind-mark trip-kind-mark-kili" aria-hidden="true">@include('partials.icons.mountain')</span>
                        {{ __('Kilimanjaro') }}
                    </label>
                </div>
                <p class="trip-card-when" id="trip-when" data-safari="{{ __('When would you like to go on Safari?') }}" data-kilimanjaro="{{ __('When would you like to go on Kilimanjaro?') }}">{{ __('When would you like to go on Safari?') }}</p>
                <label class="trip-card-month">
                    <span class="sr-only">{{ __('Month') }}</span>
                    <input type="month" name="month" min="{{ now()->format('Y-m') }}" value="{{ now()->format('Y-m') }}" required>
                </label>
                <button type="submit" class="trip-card-go">{{ __('Design my safari') }}</button>
                <p class="trip-card-note">{{ __('The desk confirms the request. Nothing is charged.') }}</p>
            </form>
            <p class="text-sm font-light tracking-[0.22em] text-pale">{{ __('Written by nature, lived by you') }}</p>
            <h1 class="display mt-4 text-4xl text-gold sm:text-5xl">Travelers Diary</h1>
            <p class="mt-5 max-w-xl text-lg font-light leading-8 tracking-wide text-mist">
                {{ __('Experience life-changing safaris in Tanzania wildlife, starting from the wild variety of creatures from the highland to the rivers. You live the days and keep the page.') }}
            </p>
            <a href="{{ route('story') }}" class="mt-6 inline-flex w-fit rounded-full bg-gold px-5 py-2.5 text-sm text-night hover:bg-pale focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-gold">{{ __('Our story') }}</a>
            <script>
                (function () {
                    var line = document.getElementById('trip-when');
                    var form = line && line.closest('form');
                    if (!form) return;
                    function sync() {
                        var picked = form.querySelector('input[name="type"]:checked');
                        line.textContent = picked && picked.value === 'kilimanjaro' ? line.dataset.kilimanjaro : line.dataset.safari;
                    }
                    form.addEventListener('change', sync);
                })();
            </script>
        </x-split>

        @php
            $reasons = [
                ['icon' => 'safari', 'title' => __('The desk confirms'), 'body' => __('Each reservation is confirmed by the desk. Nothing on this site is charged.')],
                ['icon' => 'travelers', 'title' => __('Performance'), 'body' => __('Figures for travelers, safaris, and nights are shown when they are ready to publish.')],
                ['icon' => 'medal', 'title' => __('Awards'), 'body' => __('Awards and citations will be listed here when Travelers Diary chooses to publish them.')],
                ['icon' => 'partners', 'title' => __('Partnerships'), 'body' => __('Camps, guides, and conservation partners will be named here when those relationships are ready to be shown.')],
            ];
            $places = [
                ['id' => 'tanzania', 'name' => __('Tanzania'), 'image' => 'elephant.jpg', 'alt' => __('An elephant standing in green grass with hills behind it')],
                ['id' => 'kenya', 'name' => __('Kenya'), 'image' => 'lion.jpg', 'alt' => __('A male lion standing beside a river in dry grass')],
                ['id' => 'uganda', 'name' => __('Uganda'), 'image' => 'uganda.jpg', 'alt' => __('Mist over a green forest')],
                ['id' => 'rwanda', 'name' => __('Rwanda'), 'image' => 'rwanda.jpg', 'alt' => __('Rolling green hills')],
                ['id' => 'zanzibar', 'name' => __('Zanzibar'), 'image' => 'zanzibar.jpg', 'alt' => __('A quiet coast and a dhow')],
            ];
        @endphp

        <section class="home-band">
            <h2 class="home-band-title">{{ __('Why travel with us') }}</h2>
            <div class="side-row">
                @foreach ($reasons as $reason)
                    <article class="side-card why-card">
                        <span>@include('partials.icons.'.$reason['icon'])</span>
                        <h3>{{ $reason['title'] }}</h3>
                        <p>{{ $reason['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="home-band">
            <h2 class="home-band-title">{{ __('Popular adventures') }}</h2>
            <div class="chip-row home-chips" role="group" aria-label="{{ __('Popular adventures') }}">
                <button type="button" class="chip" data-home-filter="all" aria-pressed="true">{{ __('All') }}</button>
                <button type="button" class="chip" data-home-filter="safari" aria-pressed="false">{{ __('Safari') }}</button>
                <button type="button" class="chip" data-home-filter="kilimanjaro" aria-pressed="false">{{ __('Kilimanjaro') }}</button>
            </div>
            <div class="side-row" id="home-routes">
                @foreach ($tours as $tour)
                    @php $still = \App\Support\Media::still($tour->slug); @endphp
                    <article class="side-card route-slide" data-kind="safari" style="background-image: url('{{ asset(ltrim($still['src'], '/')) }}')">
                        <div>
                            <h3 class="display text-2xl">{{ $tour->title }}</h3>
                            <p class="mt-1 text-sm">{{ trans_choice('{1} :count day|[2,*] :count days', $tour->duration_days, ['count' => $tour->duration_days]) }}</p>
                            <p class="mt-3 text-sm">{{ __('From :price per person', ['price' => \App\Support\Format::money($tour->priceFrom())]) }}</p>
                            <a href="{{ route('safari', $tour->slug) }}" class="mt-4 inline-flex rounded-full border border-white/70 px-4 py-2 text-sm">{{ __('View the route') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p id="home-routes-empty" class="mt-4 hidden text-center font-light leading-7 text-mist"></p>
        </section>

        <section class="home-band">
            <h2 class="home-band-title">{{ __('Where we work') }}</h2>
            <div class="place-grid">
                @foreach ($places as $place)
                    <a href="{{ route('safaris') }}#{{ $place['id'] }}" class="place-card">
                        <img src="{{ asset('media/'.$place['image']) }}" alt="{{ $place['alt'] }}">
                        <span><strong>{{ $place['name'] }}</strong></span>
                    </a>
                @endforeach
            </div>
        </section>
        <script>
            (function () {
                var row = document.getElementById('home-routes');
                var empty = document.getElementById('home-routes-empty');
                var chips = [...document.querySelectorAll('[data-home-filter]')];
                var cards = [...row.querySelectorAll('[data-kind]')];
                var desk = @json(__('The desk can plan a route in :place. There is no fixed departure listed here yet.'));
                function apply(key, label) {
                    chips.forEach(function (chip) {
                        chip.setAttribute('aria-pressed', chip.dataset.homeFilter === key ? 'true' : 'false');
                    });
                    var shown = 0;
                    cards.forEach(function (card) {
                        var match = key === 'all' || card.dataset.kind === key;
                        card.hidden = !match;
                        if (match) shown += 1;
                    });
                    empty.classList.toggle('hidden', shown > 0);
                    empty.textContent = desk.replace(':place', label);
                }
                chips.forEach(function (chip) {
                    chip.addEventListener('click', function () {
                        apply(chip.dataset.homeFilter, chip.textContent.trim());
                    });
                });
            })();
        </script>
    </div>
@endsection
