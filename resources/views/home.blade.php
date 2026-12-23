@extends('layouts.app')

@section('title', 'TITAN IRON — Marcus Vance | Pro Bodybuilder & Official Store')

@section('content')
    {{-- Section 1: Hero (Pinned 360-degree GSAP ScrollTrigger Canvas inside #hero-pin-wrapper) --}}
    @include('sections.hero')

    {{-- Section 2: My Journey (Homepage 3-card preview; full timeline on /journey) --}}
    @include('sections.journey', ['isHomePreview' => true])

    {{-- Section 3: Achievements (Verified Honors) --}}
    @include('sections.achievements', ['isHomePreview' => true])

    {{-- Section 4: Lifestyle (Homepage editorial excerpt cards; full articles on /lifestyle) --}}
    @include('sections.lifestyle', ['isHomePreview' => true])

    {{-- Section 5: Official Store (Strictly outside pinned hero wrapper, normal page scrolling) --}}
    @include('sections.store', ['isHomePreview' => true])

    {{-- Section 6: Interactive Fitness Calculators (Macro/TDEE & 1RM Strength) --}}
    @include('sections.calculators', ['isHomePreview' => true])

    {{-- Section 7: 1-on-1 Athlete Coaching & Transformation Packages --}}
    @include('sections.coaching', ['isHomePreview' => true])
@endsection
