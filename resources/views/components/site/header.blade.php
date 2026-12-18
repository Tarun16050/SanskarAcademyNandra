{{--
    Site top bar + main navigation.
    Must be rendered inside a Livewire component that has a public `$lang` property
    and a `setLang()` action (the EN / हिंदी toggle).
--}}
@props(['active' => 'home', 'lang' => 'en'])

@php
    $links = [
        'home' => ['label' => 'Home', 'href' => '#top'],
        'about' => ['label' => 'About', 'href' => '#about'],
        'academics' => ['label' => 'Academics', 'href' => '#facilities'],
        'admissions' => ['label' => 'Admissions', 'href' => '#admissions'],
        'facilities' => ['label' => 'Facilities', 'href' => '#facilities'],
        'notices' => ['label' => 'Notices', 'href' => '#notices'],
        'contact' => ['label' => 'Contact', 'href' => '#contact'],
    ];
@endphp

<header id="top" x-data="{ open: false }" class="relative z-30">
    {{-- Top bar --}}
    <div class="bg-primary-dark text-sm text-white/85">
        <div class="container-site flex items-center justify-between gap-4 py-2.5">
            <div class="flex flex-wrap items-center gap-x-6 gap-y-1">
                <a href="tel:+910000000000" class="flex items-center gap-2 hover:text-white">
                    <x-site.icon name="phone" class="size-4" /> +91 00000 00000
                </a>
                <a href="mailto:info@svpsnandra.in" class="hidden items-center gap-2 hover:text-white sm:flex">
                    <x-site.icon name="mail" class="size-4" /> info@svpsnandra.in
                </a>
                <span class="hidden items-center gap-2 md:flex">
                    <x-site.icon name="map-pin" class="size-4" /> {{ __('Nandra, Madhya Pradesh') }}
                </span>
            </div>

            <div class="flex items-center gap-5">
                <span class="hidden lg:inline">{{ __('MP Board · Nursery to Class 12') }}</span>
                <div class="flex rounded-full bg-white/10 p-1 text-xs font-semibold" role="group" aria-label="{{ __('Language') }}">
                    <button type="button" wire:click="setLang('en')"
                        @class(['rounded-full px-3 py-1 transition', 'bg-accent text-ink' => $lang === 'en', 'text-white/85 hover:text-white' => $lang !== 'en'])
                        aria-pressed="{{ $lang === 'en' ? 'true' : 'false' }}">English</button>
                    <button type="button" wire:click="setLang('hi')" lang="hi"
                        @class(['rounded-full px-3 py-1 transition', 'bg-accent text-ink' => $lang === 'hi', 'text-white/85 hover:text-white' => $lang !== 'hi'])
                        aria-pressed="{{ $lang === 'hi' ? 'true' : 'false' }}">हिंदी</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Main nav --}}
    <div class="border-b border-line bg-white">
        <div class="container-site flex items-center justify-between gap-6 py-4">
            <a href="#top" class="flex min-w-0 items-center gap-3">
                <span class="grid size-12 shrink-0 place-items-center rounded-full border-[3px] border-accent bg-primary text-lg font-extrabold text-white">SV</span>
                <span class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-primary sm:text-lg sm:whitespace-nowrap">{{ __('Sanskar Vaily Public School') }}</span>
                    @if ($lang === 'hi')
                        <span class="block text-sm text-muted sm:whitespace-nowrap" lang="en">Sanskar Vaily Public School · Nandra</span>
                    @else
                        <span class="block font-hindi text-sm text-muted sm:whitespace-nowrap" lang="hi">संस्कार वैली पब्लिक स्कूल · नांदरा</span>
                    @endif
                </span>
            </a>

            <nav class="hidden items-center gap-6 text-[15px] whitespace-nowrap xl:flex" aria-label="Main">
                @foreach ($links as $key => $link)
                    <a href="{{ $link['href'] }}"
                        @class(['transition hover:text-primary', 'font-bold text-primary' => $active === $key, 'text-muted' => $active !== $key])
                        @if ($active === $key) aria-current="page" @endif>{{ __($link['label']) }}</a>
                @endforeach
            </nav>

            <div class="hidden items-center gap-3 whitespace-nowrap xl:flex">
                <a href="#" class="btn-outline">{{ __('Portal Login') }}</a>
                <a href="#admissions" class="btn-accent">{{ __('Apply for Admission') }}</a>
            </div>

            <button type="button" class="rounded-lg p-2 text-primary hover:bg-soft xl:hidden" @click="open = !open"
                :aria-expanded="open.toString()" aria-controls="mobile-menu" aria-label="{{ __('Toggle menu') }}">
                <x-site.icon name="menu" class="size-6" x-show="!open" />
                <x-site.icon name="x" class="size-6" x-show="open" x-cloak />
            </button>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" x-show="open" x-collapse x-cloak class="border-t border-line xl:hidden">
            <nav class="container-site flex flex-col gap-1 py-4" aria-label="Mobile">
                @foreach ($links as $key => $link)
                    <a href="{{ $link['href'] }}" @click="open = false"
                        @class(['rounded-lg px-3 py-2 hover:bg-page', 'font-bold text-primary' => $active === $key, 'text-muted' => $active !== $key])>{{ __($link['label']) }}</a>
                @endforeach
                <div class="mt-3 grid grid-cols-2 gap-3">
                    <a href="#" class="btn-outline">{{ __('Portal Login') }}</a>
                    <a href="#admissions" @click="open = false" class="btn-accent">{{ __('Apply for Admission') }}</a>
                </div>
            </nav>
        </div>
    </div>
</header>
