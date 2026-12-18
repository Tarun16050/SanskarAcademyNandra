@php
    $quickLinks = [
        'About School' => '#about',
        'Academics' => '#facilities',
        'Admissions' => '#admissions',
        'Faculty' => '#',
        'Facilities' => '#facilities',
        'Careers' => '#',
    ];

    $portalLinks = [
        'Portal Login' => '#',
        'Pay Fees Online' => '#',
        'Track School Bus' => '#',
        'Results' => '#',
        'Downloads' => '#',
        'Calendar' => '#',
    ];
@endphp

<footer id="contact" class="bg-primary-dark text-white/80">
    <div class="container-site grid gap-10 py-16 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
        <div>
            <h2 class="text-xl font-extrabold text-white">Sanskar Vaily Public School</h2>
            <p class="mt-4 max-w-sm text-sm leading-relaxed">
                MP Board school, Nursery to Class 12, English &amp; Hindi medium. Nandra, Madhya Pradesh.
            </p>
        </div>

        <div>
            <h3 class="font-bold text-accent">Quick links</h3>
            <ul class="mt-4 space-y-3 text-[15px]">
                @foreach ($quickLinks as $label => $href)
                    <li><a href="{{ $href }}" class="hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="font-bold text-accent">Parents &amp; students</h3>
            <ul class="mt-4 space-y-3 text-[15px]">
                @foreach ($portalLinks as $label => $href)
                    <li><a href="{{ $href }}" class="hover:text-white">{{ $label }}</a></li>
                @endforeach
            </ul>
        </div>

        <div>
            <h3 class="font-bold text-accent">Contact</h3>
            <ul class="mt-4 space-y-3 text-[15px]">
                <li><a href="tel:+910000000000" class="hover:text-white">+91 00000 00000</a></li>
                <li><a href="mailto:info@svpsnandra.in" class="hover:text-white">info@svpsnandra.in</a></li>
                <li>Nandra, Madhya Pradesh</li>
                <li>Mon–Sat · 8:00 AM – 2:30 PM</li>
            </ul>
        </div>
    </div>

    <div class="container-site">
        <div class="flex flex-col gap-4 border-t border-white/10 py-6 text-sm text-white/60 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} Sanskar Vaily Public School, Nandra. All rights reserved.</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Terms of Use</a>
                <a href="#" class="hover:text-white">Disclaimer</a>
            </div>
        </div>
    </div>
</footer>
