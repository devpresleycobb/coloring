@php
    $funPrompts = [
        'A friendly dragon reading a book',
        'A cat astronaut on the moon',
        'A pirate ship sailing on clouds',
        'A magical treehouse in an enchanted forest',
    ];

    $galleryItems = [
        ['src' => 'images/coloring-unicorn.jpg', 'label' => 'Unicorn Meadow'],
        ['src' => 'images/coloring-dinosaur.jpg', 'label' => 'Dino Adventure'],
        ['src' => 'images/coloring-castle.jpg', 'label' => 'Princess Castle'],
        ['src' => 'images/coloring-rocket.jpg', 'label' => 'Space Explorer'],
        ['src' => 'images/coloring-ocean.jpg', 'label' => 'Under the Sea'],
        ['src' => 'images/coloring-butterfly.jpg', 'label' => 'Butterfly Garden'],
    ];
@endphp

@extends('layouts.landing')

@section('title', 'ColorSpark')

@section('content')
    <div class="colorspark-theme min-h-screen bg-background">
        <nav class="sticky top-0 z-50 border-b border-border bg-background/80 backdrop-blur-md">
            <div class="container mx-auto flex h-16 items-center justify-between px-4">
                <div class="flex items-center gap-2">
                    <svg class="h-7 w-7 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m14.622 17.897-10.68-2.913" />
                        <path d="M18.376 2.622a1 1 0 1 1 3.002 3.002L17.36 9.643a.5.5 0 0 0 0 .707l.944.944a2.41 2.41 0 0 1 0 3.408l-.944.944a.5.5 0 0 1-.707 0L8.354 7.348a.5.5 0 0 1 0-.707l.944-.944a2.41 2.41 0 0 1 3.408 0l.944.944a.5.5 0 0 0 .707 0z" />
                        <path d="M9 8c-1.804 2.71-3.97 3.46-6.583 3.948a.507.507 0 0 0-.302.819l7.32 8.883a1 1 0 0 0 1.185.204C12.735 20.405 16 16.792 16 15" />
                    </svg>
                    <span class="font-fredoka text-xl font-bold text-foreground">ColorSpark</span>
                </div>

                <div class="hidden items-center gap-6 md:flex">
                    <a href="#gallery" class="font-nunito text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Gallery</a>
                    <a href="#pricing" class="font-nunito text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">Pricing</a>
                    <a href="#faq" class="font-nunito text-sm font-medium text-muted-foreground transition-colors hover:text-foreground">FAQ</a>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="inline-flex h-9 items-center justify-center rounded-md px-3 font-nunito text-sm font-semibold text-muted-foreground transition-colors hover:bg-accent hover:text-accent-foreground">
                        Log in
                    </a>
                    @if ($canRegister)
                        <a href="{{ route('register') }}" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-5 font-nunito text-sm font-semibold text-primary-foreground shadow-xs transition-colors hover:bg-primary/90">
                            Sign up free
                        </a>
                    @endif
                </div>
            </div>
        </nav>

        <section class="relative overflow-hidden pb-16 pt-12 md:pb-24 md:pt-20">
            <div class="pointer-events-none absolute -left-32 -top-32 h-64 w-64 rounded-full bg-fun-pink/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -right-32 top-20 h-80 w-80 rounded-full bg-fun-blue/10 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 left-1/2 h-48 w-48 -translate-x-1/2 rounded-full bg-fun-yellow/15 blur-3xl"></div>

            <div class="container relative mx-auto px-4 text-center">
                <div class="mx-auto max-w-2xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-sm font-semibold text-primary">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z" />
                            <path d="M20 2v4" />
                            <path d="M22 4h-4" />
                            <circle cx="4" cy="20" r="2" />
                        </svg>
                        AI-Powered Coloring Pages
                    </div>

                    <h1 class="mb-4 font-fredoka text-4xl leading-tight font-bold text-foreground md:text-6xl">
                        Create magical <span class="text-gradient-hero">coloring pages</span> in seconds
                    </h1>

                    <p class="mb-8 text-lg text-muted-foreground">
                        Type what you imagine and watch it become a beautiful coloring page. Perfect for kids, classrooms, and creative fun!
                    </p>

                    <div class="mx-auto max-w-xl">
                        <div class="flex gap-2 rounded-2xl border-2 border-border bg-card p-2 shadow-playful transition-all focus-within:border-primary/40">
                            <input
                                type="text"
                                name="prompt"
                                placeholder="Describe your coloring page..."
                                data-colorspark-prompt
                                class="h-10 flex-1 border-0 bg-transparent px-3 text-base text-foreground shadow-none outline-none placeholder:text-muted-foreground"
                            >
                            <button type="button" class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-6 text-sm font-bold font-nunito text-primary-foreground transition-colors hover:bg-primary/90">
                                <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m21.64 3.64-1.28-1.28a1.21 1.21 0 0 0-1.72 0L2.36 18.64a1.21 1.21 0 0 0 0 1.72l1.28 1.28a1.2 1.2 0 0 0 1.72 0L21.64 5.36a1.2 1.2 0 0 0 0-1.72" />
                                    <path d="m14 7 3 3" />
                                    <path d="M5 6v4" />
                                    <path d="M19 14v4" />
                                    <path d="M10 2v2" />
                                    <path d="M7 8H3" />
                                    <path d="M21 16h-4" />
                                    <path d="M11 3H9" />
                                </svg>
                                Create
                            </button>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                            <span class="text-xs text-muted-foreground">Try:</span>
                            @foreach ($funPrompts as $prompt)
                                <button
                                    type="button"
                                    data-prompt="{{ $prompt }}"
                                    class="rounded-full bg-muted px-3 py-1 text-xs font-medium text-muted-foreground transition-colors hover:bg-primary/10 hover:text-primary"
                                >
                                    {{ $prompt }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="gallery" class="py-16 md:py-24">
            <div class="container mx-auto px-4">
                <div class="mb-12 text-center">
                    <h2 class="mb-3 font-fredoka text-3xl font-bold text-foreground md:text-4xl">
                        See what others have created
                    </h2>
                    <p class="text-muted-foreground">
                        Hundreds of unique coloring pages generated by our AI — here are some favorites!
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-6 lg:grid-cols-3">
                    @foreach ($galleryItems as $index => $item)
                        <div class="group relative overflow-hidden rounded-2xl border border-border bg-card shadow-card transition-all hover:-translate-y-1 hover:shadow-playful" style="animation-delay: {{ $index * 80 }}ms;">
                            <div class="aspect-square overflow-hidden">
                                <img
                                    src="{{ asset($item['src']) }}"
                                    alt="{{ $item['label'] }}"
                                    loading="lazy"
                                    width="512"
                                    height="512"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                                >
                            </div>
                            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-foreground/60 to-transparent p-4 opacity-0 transition-opacity group-hover:opacity-100">
                                <span class="font-fredoka text-sm font-semibold text-primary-foreground">{{ $item['label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="py-16 md:py-24">
            <div class="container mx-auto px-4">
                <div class="mx-auto max-w-2xl rounded-3xl bg-gradient-hero p-8 text-center md:p-12">
                    <svg class="mx-auto mb-4 h-10 w-10 animate-float text-fun-yellow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M11.525 2.295a.53.53 0 0 1 .95 0l2.31 4.679a2.123 2.123 0 0 0 1.595 1.16l5.166.756a.53.53 0 0 1 .294.904l-3.736 3.638a2.123 2.123 0 0 0-.611 1.878l.882 5.14a.53.53 0 0 1-.771.56l-4.618-2.428a2.122 2.122 0 0 0-1.973 0L6.396 21.01a.53.53 0 0 1-.77-.56l.881-5.139a2.122 2.122 0 0 0-.611-1.879L2.16 9.795a.53.53 0 0 1 .294-.906l5.165-.755a2.122 2.122 0 0 0 1.597-1.16z" />
                    </svg>
                    <h2 class="mb-3 font-fredoka text-3xl font-bold text-primary-foreground md:text-4xl">
                        Unlimited coloring pages await!
                    </h2>
                    <p class="mb-6 text-primary-foreground/80">
                        Subscribe today and generate as many coloring pages as your little artists can dream up.
                    </p>
                    <button type="button" class="inline-flex h-11 items-center justify-center rounded-full bg-card px-8 font-nunito text-lg font-bold text-foreground shadow-playful transition-colors hover:bg-card/90">
                        Start creating — it's free to try!
                    </button>
                </div>
            </div>
        </section>

        <footer class="border-t border-border py-8">
            <div class="container mx-auto flex flex-col items-center gap-4 px-4 text-center md:flex-row md:justify-between md:text-left">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m14.622 17.897-10.68-2.913" />
                        <path d="M18.376 2.622a1 1 0 1 1 3.002 3.002L17.36 9.643a.5.5 0 0 0 0 .707l.944.944a2.41 2.41 0 0 1 0 3.408l-.944.944a.5.5 0 0 1-.707 0L8.354 7.348a.5.5 0 0 1 0-.707l.944-.944a2.41 2.41 0 0 1 3.408 0l.944.944a.5.5 0 0 0 .707 0z" />
                        <path d="M9 8c-1.804 2.71-3.97 3.46-6.583 3.948a.507.507 0 0 0-.302.819l7.32 8.883a1 1 0 0 0 1.185.204C12.735 20.405 16 16.792 16 15" />
                    </svg>
                    <span class="font-fredoka text-sm font-bold text-foreground">ColorSpark</span>
                </div>
                <p class="text-xs text-muted-foreground">
                    © {{ now()->year }} ColorSpark. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const promptInput = document.querySelector('[data-colorspark-prompt]');

            if (!promptInput) {
                return;
            }

            document.querySelectorAll('[data-prompt]').forEach((button) => {
                button.addEventListener('click', () => {
                    promptInput.value = button.dataset.prompt ?? '';
                    promptInput.focus();
                });
            });
        });
    </script>
@endpush
