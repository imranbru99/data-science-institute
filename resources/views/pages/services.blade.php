@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Datasciencrest offers Data Aptitude Diagnostic, Statistics Math Coaching, Data Storytelling Block, Park Avenue Analytics Lab, Data Science Cohort, and Lead Scientist Progress Review across San Jose, Downtown, Willow Glen, Campbell & Silicon Valley.</p>
        <div class="grid-3">
            @foreach([
                ['data-aptitude-diagnostic','Data Aptitude Diagnostic','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['statistics-math-coaching','Statistics Math Coaching','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['data-storytelling-block','Data Storytelling Block','https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1600&q=80'],
                ['park-avenue-analytics-lab','Park Avenue Analytics Lab','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['data-science-cohort','Data Science Cohort','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['lead-scientist-progress-review','Lead Scientist Progress Review','https://images.unsplash.com/photo-1588196749392-9758473b7b0b?auto=format&fit=crop&w=1600&q=80'],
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
