@extends('layouts.site')

@section('content')
    @php
        $circuits = [
            [
                'icon' => 'mountain',
                'title' => __('Kilimanjaro'),
                'image' => 'kilimanjaro.png',
                'names' => ['Arusha', 'Kilimanjaro'],
            ],
            [
                'icon' => 'north',
                'title' => __('Northern circuit'),
                'image' => 'northern.png',
                'names' => ['Arusha', 'Tarangire', 'Manyara', 'Ngorongoro', 'Serengeti'],
            ],
            [
                'icon' => 'south',
                'title' => __('Southern circuit'),
                'image' => 'southern.png',
                'names' => ['Mikumi', 'Ruaha', 'Nyerere'],
            ],
            [
                'icon' => 'center',
                'title' => __('Middle circuit'),
                'image' => 'middle.png',
                'names' => ['Babati', 'Kondoa', 'Dodoma'],
            ],
        ];
        $stats = [
            ['icon' => 'travelers', 'label' => __('Travelers served')],
            ['icon' => 'safari', 'label' => __('Safaris run')],
            ['icon' => 'nights', 'label' => __('Nights on the road')],
        ];
        $reasons = [
            ['icon' => 'safari', 'title' => __('The desk confirms'), 'body' => __('Each reservation is confirmed by the desk. Nothing on this site is charged.')],
            ['icon' => 'travelers', 'title' => __('Performance'), 'body' => __('Figures for travelers, safaris, and nights are shown when they are ready to publish.')],
            ['icon' => 'medal', 'title' => __('Awards'), 'body' => __('Awards and citations will be listed here when Travelers Diary chooses to publish them.')],
            ['icon' => 'partners', 'title' => __('Partnerships'), 'body' => __('Camps, guides, and conservation partners will be named here when those relationships are ready to be shown.')],
        ];
        $months = [
            ['key' => 'Jan', 'season' => 'green', 'height' => '42%', 'note' => __('Green season. The plains are green after the short rains.')],
            ['key' => 'Feb', 'season' => 'green', 'height' => '36%', 'note' => __('Green season. Calving season on the short-grass plains.')],
            ['key' => 'Mar', 'season' => 'rain', 'height' => '70%', 'note' => __('Rains. The long rains begin.')],
            ['key' => 'Apr', 'season' => 'rain', 'height' => '100%', 'note' => __('Rains. The long rains.')],
            ['key' => 'May', 'season' => 'rain', 'height' => '78%', 'note' => __('Rains. The long rains ease late in the month.')],
            ['key' => 'Jun', 'season' => 'dry', 'height' => '22%', 'note' => __('Dry season. The long dry season begins.')],
            ['key' => 'Jul', 'season' => 'dry', 'height' => '12%', 'note' => __('Dry season.')],
            ['key' => 'Aug', 'season' => 'dry', 'height' => '10%', 'note' => __('Dry season.')],
            ['key' => 'Sep', 'season' => 'dry', 'height' => '14%', 'note' => __('Dry season.')],
            ['key' => 'Oct', 'season' => 'dry', 'height' => '28%', 'note' => __('Dry season. The long dry season holds.')],
            ['key' => 'Nov', 'season' => 'rain', 'height' => '58%', 'note' => __('Rains. The short rains begin.')],
            ['key' => 'Dec', 'season' => 'green', 'height' => '48%', 'note' => __('Green season. Short rains and green plains.')],
        ];
        $bar = ['dry' => '#c9a24a', 'green' => '#2e9d57', 'rain' => '#3b82c4'];
    @endphp
    <div class="mx-auto max-w-3xl px-5 py-12">
        <p class="text-xs font-light tracking-[0.22em] text-pale">{{ __('Written by nature, lived by you') }}</p>
        <h1 class="display mt-3 text-4xl text-gold sm:text-5xl">{{ __('Our story') }}</h1>
        <p class="mt-5 max-w-2xl font-light leading-8 tracking-wide text-mist">
            {{ __('Travelers Diary plans safaris in Tanzania, Kenya, Uganda, Rwanda, and Zanzibar, including Kilimanjaro and the northern, southern, and middle circuits. Each reservation is confirmed by the desk. Nothing on this site is charged.') }}
        </p>

        <h2 class="display mt-12 text-2xl text-gold">{{ __('Why travel with us') }}</h2>
        <div class="side-row mt-4">
            @foreach ($reasons as $reason)
                <article class="reason-card">
                    <span class="text-gold">@include('partials.icons.'.$reason['icon'])</span>
                    <h3 class="display mt-3 text-lg text-pale">{{ $reason['title'] }}</h3>
                    <p class="mt-2 text-sm font-light leading-6 text-mist">{{ $reason['body'] }}</p>
                </article>
            @endforeach
        </div>

        <section class="mt-14">
            <p class="text-xs font-light tracking-[0.22em] text-pale">{{ __('Plan a safari') }}</p>
            <h2 class="display mt-3 text-3xl text-gold">{{ __('Best time to visit') }}</h2>
            <p class="mt-3 font-light leading-7 text-mist">{{ __('Typical season in northern Tanzania. The bars are a guide, not a rainfall figure.') }}</p>
            <div class="month-grid mt-6">
                @foreach ($months as $month)
                    <button type="button" class="month-cell" data-note="{{ $month['note'] }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        {{ __($month['key']) }}
                        <span class="month-bar" style="height: {{ $month['height'] }}; --bar: {{ $bar[$month['season']] }}"></span>
                    </button>
                @endforeach
            </div>
            <p id="month-note" class="mt-4 font-light leading-7 text-pale">{{ $months[0]['note'] }}</p>
            <p class="season-key mt-4 text-mist">
                <span><i style="background:#c9a24a"></i>{{ __('Dry season') }}</span>
                <span><i style="background:#2e9d57"></i>{{ __('Green season') }}</span>
                <span><i style="background:#3b82c4"></i>{{ __('Rains') }}</span>
            </p>
        </section>

        <div class="mt-12 grid gap-8 sm:grid-cols-2">
            @foreach ($circuits as $circuit)
                <section @if($circuit['icon'] === 'mountain') id="kilimanjaro" @endif>
                    <h2 class="display flex items-center gap-2 text-xl text-gold">
                        <span class="text-pale">@include('partials.icons.'.$circuit['icon'])</span>
                        {{ $circuit['title'] }}
                    </h2>
                    <div class="mt-4 text-pale">
                        @include('partials.circuit-map', ['title' => $circuit['title'], 'image' => $circuit['image'], 'names' => $circuit['names']])
                    </div>
                </section>
            @endforeach
        </div>

        <section class="mt-14">
            <h2 class="display text-2xl text-gold">{{ __('Performance') }}</h2>
            <ul class="mt-5 grid gap-4 sm:grid-cols-3">
                @foreach ($stats as $stat)
                    <li class="rounded-3xl border border-line px-4 py-5">
                        <span class="text-gold">@include('partials.icons.'.$stat['icon'])</span>
                        <p class="mt-3 text-3xl text-pale">—</p>
                        <p class="mt-1 text-sm font-light tracking-wide text-mist">{{ $stat['label'] }}</p>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="mt-14">
            <h2 class="display flex items-center gap-2 text-2xl text-gold">
                <span class="text-pale">@include('partials.icons.medal')</span>
                {{ __('Awards') }}
            </h2>
            <p class="mt-4 font-light leading-7 tracking-wide text-mist">{{ __('Awards and citations will be listed here when Travelers Diary chooses to publish them.') }}</p>
        </section>

        <section class="mt-14">
            <h2 class="display flex items-center gap-2 text-2xl text-gold">
                <span class="text-pale">@include('partials.icons.partners')</span>
                {{ __('Partnerships') }}
            </h2>
            <p class="mt-4 font-light leading-7 tracking-wide text-mist">{{ __('Camps, guides, and conservation partners will be named here when those relationships are ready to be shown.') }}</p>
        </section>
    </div>
    <script>
        (function () {
            var note = document.getElementById('month-note');
            var cells = [...document.querySelectorAll('.month-cell')];
            cells.forEach(function (cell) {
                cell.addEventListener('click', function () {
                    cells.forEach(function (item) { item.setAttribute('aria-pressed', item === cell ? 'true' : 'false'); });
                    note.textContent = cell.dataset.note;
                });
            });
        })();
    </script>
@endsection
