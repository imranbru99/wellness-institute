@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Wellnessforge offers Holistic Wellness Diagnostic, Habit Metrics Coaching, Nutrition Literacy Block, Pearl St Practice Lab, Wellness Coach Cohort, and Program Lead Progress Review across Boulder, Longmont, Louisville, Nederland & Boulder County.</p>
        <div class="grid-3">
            @foreach([
                ['holistic-wellness-diagnostic','Holistic Wellness Diagnostic','https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1600&q=80'],
                ['habit-metrics-coaching','Habit Metrics Coaching','https://images.unsplash.com/photo-1540555706448-4d14ba68d1d5?auto=format&fit=crop&w=1600&q=80'],
                ['nutrition-literacy-block','Nutrition Literacy Block','https://images.unsplash.com/photo-1512621776951-a96181d4e59f?auto=format&fit=crop&w=1600&q=80'],
                ['pearl-st-practice-lab','Pearl St Practice Lab','https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?auto=format&fit=crop&w=1600&q=80'],
                ['wellness-coach-cohort','Wellness Coach Cohort','https://images.unsplash.com/photo-1506126619698-51c0c1c0a2c0?auto=format&fit=crop&w=1600&q=80'],
                ['program-lead-progress-review','Program Lead Progress Review','https://images.unsplash.com/photo-1515377869741-b7f1a795b244?auto=format&fit=crop&w=1600&q=80'],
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
