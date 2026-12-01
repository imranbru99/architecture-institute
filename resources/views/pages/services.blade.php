@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Archinstspan offers Portfolio Skills Diagnostic, Structural Math Coaching, Architectural History Block, Jackson St Drafting Lab, Architecture Learner Cohort, and Dean Progress Review across Tampa, Ybor City, Hyde Park, Westshore & Hillsborough County.</p>
        <div class="grid-3">
            @foreach([
                ['portfolio-skills-diagnostic','Portfolio Skills Diagnostic','https://images.unsplash.com/photo-1487958449943-2429e8be8625?auto=format&fit=crop&w=1600&q=80'],
                ['structural-math-coaching','Structural Math Coaching','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['architectural-history-block','Architectural History Block','https://images.unsplash.com/photo-1503387762-592deb58ef03?auto=format&fit=crop&w=1600&q=80'],
                ['jackson-st-drafting-lab','Jackson St Drafting Lab','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['architecture-learner-cohort','Architecture Learner Cohort','https://images.unsplash.com/photo-1534438327276-14e5300c1a88?auto=format&fit=crop&w=1600&q=80'],
                ['dean-progress-review','Dean Progress Review','https://images.unsplash.com/photo-1567427017940-514a48278001?auto=format&fit=crop&w=1600&q=80'],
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
