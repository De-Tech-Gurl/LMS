<x-app-layout>

    {{-- HERO SECTION --}}
    <section class="relative h-[80vh] flex items-center justify-center">

        {{-- Background Image --}}
        <div class="absolute inset-0">
            <img src="{{ asset('build/assets/hero.webp') }}" loading="lazy" alt="AsproHub Training" class="w-full h-full object-cover blur-[1px]">
            <div class="absolute inset-0 bg-slate-900/30"></div>
        </div>

        {{-- Content --}}
        <div class="relative z-10 text-center max-w-3xl px-6">
            <h1 class="text-4xl md:text-5xl font-bold text-white leading-tight">
                Master Professional Certifications
            </h1>

            <p class="mt-6 text-lg text-gray-200">
                Expert-led training and comprehensive self-paced courses for
                PMP, CBAP, ITIL, and more.
            </p>

            {{-- CTA Buttons --}}
            <div class="mt-10 flex flex-col sm:flex-row justify-center gap-4">
                <a href="#"
                   class="bg-brand-600 hover:bg-brand-700 text-white
                          px-8 py-3 rounded-md font-semibold">
                    Browse Courses
                </a>

                <a href="#"
                   class="border border-brand-600 text-brand-600 bg-transparent hover:bg-brand-600 hover:text-white px-8 py-3 rounded-md font-semibold shadow-sm transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-600 dark:border-white/70 dark:text-white dark:hover:bg-brand-700">
                    Get Started
                </a>
            </div>
        </div>

    </section>

</x-app-layout>
