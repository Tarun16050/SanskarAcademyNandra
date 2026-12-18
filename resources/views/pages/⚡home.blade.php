<?php

use Livewire\Attributes\Session;
use Livewire\Component;

/*
 * Public website — Home page (UI design v1.0, screen 01).
 * Content is static for now; swap the arrays below for database queries
 * (notices, events, gallery) once the ERP models exist.
 */
new class extends Component
{
    /** Active site language, shared across pages via the session. */
    #[Session(key: 'locale')]
    public string $lang = 'en';

    public function setLang(string $lang): void
    {
        $this->lang = in_array($lang, ['en', 'hi'], true) ? $lang : 'en';
    }

    public function with(): array
    {
        // Runs before every render, so all __() strings below use the chosen language.
        app()->setLocale($this->lang);

        return [
            'quickLinks' => [
                ['icon' => 'graduation-cap', 'title' => __('Admissions'), 'text' => __('Enquire, apply online and track your application status.'), 'href' => '#admissions'],
                ['icon' => 'credit-card', 'title' => __('Pay Fees Online'), 'text' => __('View dues and pay securely. Instant receipt on success.'), 'href' => '#'],
                ['icon' => 'bus', 'title' => __('Track School Bus'), 'text' => __('Parents can see their child’s bus live on the map.'), 'href' => '#'],
                ['icon' => 'file-text', 'title' => __('Results & Report Cards'), 'text' => __('View published results and download report cards.'), 'href' => '#'],
            ],
            'facilities' => [
                ['icon' => 'monitor', 'title' => __('Smart Classrooms'), 'text' => __('Digital boards and well-lit, ventilated rooms for every class.')],
                ['icon' => 'book', 'title' => __('Library'), 'text' => __('Books in English and Hindi, reading corners and periodicals.')],
                ['icon' => 'flask', 'title' => __('Science Labs'), 'text' => __('Physics, chemistry and biology labs for senior classes.')],
                ['icon' => 'trophy', 'title' => __('Sports & Playground'), 'text' => __('Outdoor ground for cricket, kabaddi, athletics and yoga.')],
                ['icon' => 'bus', 'title' => __('Safe Transport'), 'text' => __('Routes across Nandra and nearby villages with live GPS tracking.')],
                ['icon' => 'shield-check', 'title' => __('Safety & Security'), 'text' => __('CCTV, visitor register and trained staff on campus.')],
            ],
            'steps' => [
                ['title' => __('Enquiry'), 'text' => __('Fill the enquiry form or call the school office.')],
                ['title' => __('Application & Documents'), 'text' => __('Submit the form with birth certificate, photos and previous marksheet.')],
                ['title' => __('Verification'), 'text' => __('School verifies documents and may meet the parent and child.')],
                ['title' => __('Admission Confirmed'), 'text' => __('Pay admission fee, get admission number and portal login.')],
            ],
            'notices' => [
                ['day' => '12', 'month' => __('Dec'), 'title' => __('Half-yearly exam timetable — Classes 6 to 12'), 'tag' => __('Exams'), 'tone' => 'info'],
                ['day' => '10', 'month' => __('Dec'), 'title' => __('Winter uniform compulsory from 15 December'), 'tag' => __('Circular'), 'tone' => 'muted'],
                ['day' => '05', 'month' => __('Dec'), 'title' => __('Fee instalment 3 due on 20 December'), 'tag' => __('Fees'), 'tone' => 'warning'],
                ['day' => '01', 'month' => __('Dec'), 'title' => __('Annual sports day registrations open'), 'tag' => __('Event'), 'tone' => 'success'],
            ],
            'events' => [
                ['title' => __('Parent–Teacher Meeting'), 'when' => __('Sat, 20 Dec · 10:00 AM')],
                ['title' => __('Annual Sports Day'), 'when' => __('Fri, 9 Jan · 8:30 AM')],
                ['title' => __('Republic Day Celebration'), 'when' => __('Mon, 26 Jan · 8:00 AM')],
            ],
            'gallery' => [__('Annual Function'), __('Sports Day'), __('Science Exhibition'), __('Independence Day')],
        ];
    }
};
?>

@php
    $tagTones = [
        'info' => 'bg-info/10 text-info',
        'muted' => 'bg-page text-muted',
        'warning' => 'bg-accent/15 text-warning',
        'success' => 'bg-success/10 text-success',
    ];
@endphp

<div lang="{{ $lang }}">
    <x-site.header active="home" :lang="$lang" />

    <main>
        {{-- ============ HERO ============ --}}
        <section class="bg-primary text-white">
            <div class="container-site grid items-center gap-14 py-16 lg:grid-cols-[1.1fr_1fr] lg:py-24">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-warning">
                        <span class="size-1.5 rounded-full bg-accent"></span>
                        {{ __('Admissions open · Session 2027–28') }}
                    </span>

                    <h1 class="mt-6 text-4xl leading-[1.05] font-extrabold tracking-tight sm:text-6xl">
                        {{ __('Rooted in values.') }}<br>{{ __('Ready for tomorrow.') }}
                    </h1>

                    <p class="mt-5 font-hindi text-3xl font-bold text-accent" lang="hi">संस्कार से सफलता तक</p>

                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/80">
                        {{ __('A bilingual English and Hindi medium school for Nursery to Class 12, following the MP Board curriculum — with caring teachers, modern classrooms and safe, GPS-tracked transport.') }}
                    </p>

                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="#admissions" class="btn-accent">{{ __('Apply for Admission') }}</a>
                        <a href="#gallery" class="btn-white">{{ __('Take a Campus Tour') }}</a>
                    </div>

                    <dl class="mt-10 flex flex-wrap gap-x-10 gap-y-6">
                        <div>
                            <dt class="sr-only">{{ __('Classes') }}</dt>
                            <dd class="text-2xl font-extrabold">{{ __('Nursery–12') }}</dd>
                            <dd class="text-sm text-white/70">{{ __('Classes') }}</dd>
                        </div>
                        <div>
                            <dt class="sr-only">{{ __('Medium') }}</dt>
                            <dd class="text-2xl font-extrabold">EN + <span class="font-hindi" lang="hi">हिं</span></dd>
                            <dd class="text-sm text-white/70">{{ __('Bilingual medium') }}</dd>
                        </div>
                        <div>
                            <dt class="sr-only">{{ __('Transport') }}</dt>
                            <dd class="text-2xl font-extrabold">GPS</dd>
                            <dd class="text-sm text-white/70">{{ __('Tracked school buses') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Campus photo + latest notice --}}
                <div class="relative pb-10 lg:pb-0">
                    <div class="grid aspect-[4/3.3] place-items-center rounded-2xl bg-white/10 text-white/80">
                        {{-- Replace with: <img src="{{ asset('images/campus.jpg') }}" alt="School campus" class="size-full rounded-2xl object-cover"> --}}
                        <div class="flex flex-col items-center gap-3 text-sm">
                            <x-site.icon name="image" class="size-8" />
                            {{ __('School campus photo') }}
                        </div>
                    </div>

                    <a href="#notices" class="absolute bottom-0 left-4 max-w-xs rounded-2xl bg-white p-5 text-ink shadow-xl transition hover:-translate-y-0.5 sm:-left-8 lg:bottom-[-1.5rem]">
                        <span class="flex items-center gap-2 text-xs font-bold tracking-widest text-warning uppercase">
                            <x-site.icon name="bell" class="size-4 text-accent" /> {{ __('Latest notice') }}
                        </span>
                        <span class="mt-2 block font-bold leading-snug">{{ __('Half-yearly exam timetable for Classes 6–12 published') }}</span>
                        <span class="mt-1 block text-xs text-muted">{{ __('12 Dec 2026') }}</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- ============ QUICK LINKS ============ --}}
        <section class="bg-page py-12">
            <div class="container-site grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($quickLinks as $link)
                    <a href="{{ $link['href'] }}" class="group flex flex-col rounded-2xl border border-line bg-white p-6 transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="grid size-11 place-items-center rounded-xl bg-accent-soft text-warning">
                            <x-site.icon :name="$link['icon']" />
                        </span>
                        <h3 class="mt-5 text-lg font-bold text-ink">{{ $link['title'] }}</h3>
                        <p class="mt-2 flex-1 text-sm leading-relaxed text-muted">{{ $link['text'] }}</p>
                        <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-primary">
                            {{ __('Open') }} <x-site.icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" />
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- ============ ABOUT ============ --}}
        <section id="about" class="scroll-mt-8 py-20">
            <div class="container-site grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
                <div class="grid aspect-[1.13] place-items-center rounded-2xl bg-soft text-primary">
                    {{-- Replace with a real classroom photo --}}
                    <div class="flex flex-col items-center gap-3 text-sm">
                        <x-site.icon name="image" class="size-8" />
                        {{ __('Students in classroom photo') }}
                    </div>
                </div>

                <div>
                    <p class="eyebrow">{{ __('About our school') }}</p>
                    <h2 class="section-title mt-3 sm:text-5xl">{{ __('Education with sanskar, discipline and care') }}</h2>
                    <p class="mt-5 text-lg leading-relaxed text-muted">
                        {{ __('Sanskar Vaily Public School, Nandra nurtures every child from Nursery to Class 12 under the MP Board, in both English and Hindi medium.') }}
                    </p>

                    <div class="mt-7 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-page p-5">
                            <h3 class="font-bold text-primary">{{ __('Our Vision') }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('Confident, value-driven citizens ready for a changing world.') }}</p>
                        </div>
                        <div class="rounded-2xl bg-page p-5">
                            <h3 class="font-bold text-primary">{{ __('Our Mission') }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ __('Quality bilingual education, strong values and every child’s safety.') }}</p>
                        </div>
                    </div>

                    <figure class="mt-6 flex items-center gap-5 rounded-2xl bg-accent-soft p-6">
                        <span class="grid size-14 shrink-0 place-items-center rounded-full bg-accent text-lg font-extrabold text-ink">P</span>
                        <div>
                            <blockquote class="font-semibold leading-snug text-ink">
                                {{ __('“Every child is capable of greatness when guided with patience and values.”') }}
                            </blockquote>
                            <figcaption class="mt-1 text-sm text-muted">{{ __('— Principal, SVPS Nandra') }}</figcaption>
                        </div>
                    </figure>
                </div>
            </div>
        </section>

        {{-- ============ FACILITIES ============ --}}
        <section id="facilities" class="scroll-mt-8 bg-page py-20">
            <div class="container-site">
                <div class="mx-auto max-w-3xl text-center">
                    <p class="eyebrow">{{ __('Facilities') }}</p>
                    <h2 class="section-title mt-3 sm:text-5xl">{{ __('Everything a child needs to grow') }}</h2>
                    <p class="mt-4 text-lg text-muted">{{ __('Safe, well-equipped spaces for learning, sport and creativity.') }}</p>
                </div>

                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities as $facility)
                        <div class="rounded-2xl border border-line bg-white p-7 transition hover:shadow-lg">
                            <span class="grid size-11 place-items-center rounded-xl bg-soft text-primary">
                                <x-site.icon :name="$facility['icon']" />
                            </span>
                            <h3 class="mt-5 text-xl font-bold text-ink">{{ $facility['title'] }}</h3>
                            <p class="mt-3 leading-relaxed text-muted">{{ $facility['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============ ADMISSIONS ============ --}}
        <section id="admissions" class="scroll-mt-8 bg-primary py-20 text-white">
            <div class="container-site">
                <div class="mx-auto max-w-4xl text-center">
                    <p class="eyebrow">{{ __('Admissions 2027–28') }}</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-5xl">{{ __('Simple, transparent admission in 4 steps') }}</h2>
                    <p class="mt-4 text-lg text-white/75">{{ __('Apply online or visit the school office. Track your application status anytime.') }}</p>
                </div>

                <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($steps as $step)
                        <li class="rounded-2xl bg-white/8 p-6">
                            <span class="grid size-10 place-items-center rounded-full bg-accent font-extrabold text-ink">{{ $loop->iteration }}</span>
                            <h3 class="mt-5 text-lg font-bold">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-white/70">{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-12 flex flex-wrap justify-center gap-4">
                    <a href="#" class="btn-accent">{{ __('Start Online Application') }}</a>
                    <a href="#" class="btn-white">{{ __('Download Prospectus') }}</a>
                </div>
            </div>
        </section>

        {{-- ============ NOTICES & EVENTS ============ --}}
        <section id="notices" class="scroll-mt-8 py-20">
            <div class="container-site">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">{{ __('Stay updated') }}</p>
                        <h2 class="section-title mt-3 sm:text-5xl">{{ __('Notices & upcoming events') }}</h2>
                    </div>
                    <a href="#" class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary hover:underline">
                        {{ __('View all notices') }} <x-site.icon name="arrow-right" class="size-4" />
                    </a>
                </div>

                <div class="mt-10 grid gap-8 lg:grid-cols-[1.6fr_1fr]">
                    <ul class="divide-y divide-line self-start overflow-hidden rounded-2xl border border-line">
                        @foreach ($notices as $notice)
                            <li>
                                <a href="#" class="flex items-center gap-5 px-6 py-4 transition hover:bg-page">
                                    <span class="flex size-14 shrink-0 flex-col items-center justify-center rounded-xl bg-soft text-primary">
                                        <span class="text-lg leading-none font-extrabold">{{ $notice['day'] }}</span>
                                        <span class="mt-1 text-[10px] font-bold uppercase">{{ $notice['month'] }}</span>
                                    </span>
                                    <span class="flex-1 font-medium text-ink">{{ $notice['title'] }}</span>
                                    <span @class(['inline-flex shrink-0 items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold', $tagTones[$notice['tone']]])>
                                        <span class="size-1.5 rounded-full bg-current"></span>{{ $notice['tag'] }}
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="rounded-2xl bg-page p-7">
                        <h3 class="text-xl font-bold text-ink">{{ __('Upcoming events') }}</h3>
                        <ul class="mt-5 space-y-4">
                            @foreach ($events as $event)
                                <li class="flex items-center gap-4 rounded-xl bg-white p-4">
                                    <span class="grid size-11 shrink-0 place-items-center rounded-lg bg-accent-soft text-accent">
                                        <x-site.icon name="calendar" />
                                    </span>
                                    <span>
                                        <span class="block font-bold text-ink">{{ $event['title'] }}</span>
                                        <span class="block text-sm text-muted">{{ $event['when'] }}</span>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                        <a href="#" class="btn-outline mt-5 w-full">{{ __('View school calendar') }}</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ GALLERY ============ --}}
        <section id="gallery" class="scroll-mt-8 bg-page py-20">
            <div class="container-site">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="eyebrow">{{ __('Gallery') }}</p>
                    <h2 class="section-title mt-3 sm:text-5xl">{{ __('Life at Sanskar Vaily') }}</h2>
                    <p class="mt-4 text-lg text-muted">{{ __('Moments from celebrations, sports, labs and classrooms.') }}</p>
                </div>

                <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($gallery as $album)
                        {{-- Replace placeholders with album cover images --}}
                        <a href="#" class="grid aspect-[1.3] place-items-center rounded-2xl bg-soft text-primary transition hover:-translate-y-1 hover:shadow-lg">
                            <span class="flex flex-col items-center gap-3 text-sm">
                                <x-site.icon name="image" class="size-8" />
                                {{ $album }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <div class="mt-10 text-center">
                    <a href="#" class="btn-outline">{{ __('Open full gallery') }}</a>
                </div>
            </div>
        </section>
    </main>

    <x-site.footer />
</div>
