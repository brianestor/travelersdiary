@extends('layouts.site')

@section('content')
    @php
        $still = \App\Support\Media::still($tour->slug);
        $map = [
            'image' => 'northern.png',
            'title' => __('Northern circuit'),
            'names' => ['Arusha', 'Tarangire', 'Manyara', 'Ngorongoro', 'Serengeti'],
        ];
    @endphp
    <div class="mx-auto max-w-6xl px-5 py-12">
        <p class="text-sm text-mist">
            <a href="{{ route('safaris') }}" class="hover:text-gold">{{ __('Popular safari') }}</a>
            / {{ $tour->country }}
        </p>
        <x-split :item="$still">
            <p class="text-sm font-light tracking-[0.16em] text-pale">
                {{ $tour->region }} · {{ trans_choice('{1} :count day|[2,*] :count days', $tour->duration_days, ['count' => $tour->duration_days]) }} · {{ __('from') }} {{ \App\Support\Format::money($tour->priceFrom()) }}
            </p>
            <h1 class="display mt-3 text-4xl text-gold sm:text-5xl">{{ $tour->title }}</h1>
            <p class="mt-4 max-w-2xl text-lg font-light leading-8 tracking-wide text-mist">{{ $tour->summary }}</p>
        </x-split>

        <div class="mt-10 grid items-start gap-10 lg:grid-cols-[1.2fr_0.8fr]">
            <div>
                <div class="safari-tabs" role="tablist">
                    <button type="button" role="tab" id="tab-days" aria-controls="panel-days" aria-selected="true">{{ __('Itinerary') }}</button>
                    <button type="button" role="tab" id="tab-cost" aria-controls="panel-cost" aria-selected="false">{{ __('Cost') }}</button>
                    <button type="button" role="tab" id="tab-questions" aria-controls="panel-questions" aria-selected="false">{{ __('Questions') }}</button>
                    <button type="button" role="tab" id="tab-map" aria-controls="panel-map" aria-selected="false">{{ __('Map') }}</button>
                </div>

                <div id="panel-days" role="tabpanel" aria-labelledby="tab-days" class="mt-6">
                    <ol class="space-y-5">
                        @foreach($tour->days as $day)
                            <li class="border-l border-gold pl-4">
                                <p class="text-sm tracking-[0.14em] text-gold">{{ __('Day :n', ['n' => $day->day]) }}</p>
                                <h3 class="display mt-1 text-xl text-pale">{{ $day->title }}</h3>
                                <p class="mt-1 font-light leading-7 tracking-wide text-mist">{{ $day->body }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div id="panel-cost" role="tabpanel" aria-labelledby="tab-cost" class="mt-6" hidden>
                    <p class="text-lg text-pale">{{ __('From :price per person', ['price' => \App\Support\Format::money($tour->priceFrom())]) }}</p>
                    <p class="mt-2 font-light leading-7 text-mist">{{ __('The figure is a starting price per person. The desk confirms the reservation. Nothing on this site is charged.') }}</p>
                    <div class="mt-8 grid gap-8 sm:grid-cols-2">
                        <div>
                            <h2 class="display text-xl text-gold">{{ __('Included') }}</h2>
                            <ul class="mt-3 list-disc space-y-2 pl-5 text-sm font-light leading-6 tracking-wide text-mist">
                                @foreach($tour->lines->where('kind', 'inclusion') as $line)
                                    <li>{{ $line->body }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <h2 class="display text-xl text-gold">{{ __('Not included') }}</h2>
                            <ul class="mt-3 list-disc space-y-2 pl-5 text-sm font-light leading-6 tracking-wide text-mist">
                                @foreach($tour->lines->where('kind', 'exclusion') as $line)
                                    <li>{{ $line->body }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div id="panel-questions" role="tabpanel" aria-labelledby="tab-questions" class="mt-6 space-y-4" hidden>
                    <details class="rounded-2xl border border-line px-4 py-3" open>
                        <summary class="cursor-pointer text-pale">{{ __('What does the listed price mean?') }}</summary>
                        <p class="mt-2 font-light leading-7 text-mist">{{ __('The figure is a starting price per person. The desk confirms the reservation. Nothing on this site is charged.') }}</p>
                    </details>
                    <details class="rounded-2xl border border-line px-4 py-3">
                        <summary class="cursor-pointer text-pale">{{ __('Where does this route run?') }}</summary>
                        <p class="mt-2 font-light leading-7 text-mist">{{ $tour->region }} · {{ $tour->country }}</p>
                    </details>
                    <p class="font-light leading-7 text-mist">{{ $tour->field_note }}</p>
                    @if($tour->diaryEntries->isNotEmpty())
                        <p class="text-sm">
                            <a href="{{ route('diary') }}" class="text-gold hover:underline">{{ __('Read the diary pages from this route') }}</a>
                        </p>
                    @endif
                </div>

                <div id="panel-map" role="tabpanel" aria-labelledby="tab-map" class="mt-6" hidden>
                    @include('partials.circuit-map', $map)
                </div>
            </div>
            @include('partials.departure-picker', ['tour' => $tour, 'departures' => $tour->departures, 'panel' => 'night'])
        </div>
    </div>
    <script>
        (function () {
            var tabs = [...document.querySelectorAll('[role="tab"]')];
            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    tabs.forEach(function (item) {
                        var selected = item === tab;
                        item.setAttribute('aria-selected', selected ? 'true' : 'false');
                        document.getElementById(item.getAttribute('aria-controls')).hidden = !selected;
                    });
                });
            });
        })();
    </script>
@endsection
