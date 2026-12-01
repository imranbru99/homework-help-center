@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Tasknest offers Homework Skills Diagnostic, Math Homework Coaching, Reading Support Block, Supervised Homework Lab, Peer Study Cohort, and Guardian Progress Review across Columbus, Dublin, Westerville, Gahanna & Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['homework-skills-diagnostic','Homework Skills Diagnostic','https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80'],
                ['math-homework-coaching','Math Homework Coaching','https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1600&q=80'],
                ['reading-support-block','Reading Support Block','https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1600&q=80'],
                ['supervised-homework-lab','Supervised Homework Lab','https://images.unsplash.com/photo-1505373877841-8d25f7d46678?auto=format&fit=crop&w=1600&q=80'],
                ['peer-study-cohort','Peer Study Cohort','https://images.unsplash.com/photo-1511578314322-379afb476865?auto=format&fit=crop&w=1600&q=80'],
                ['guardian-progress-review','Guardian Progress Review','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
