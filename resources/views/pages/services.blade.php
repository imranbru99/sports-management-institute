@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sportsmgmtforge offers Sports Leadership Diagnostic, Analytics & Metrics Coaching, League Policy Literacy Block, Champions Way Arena Lab, Sports Management Cohort, and Athletic Director Progress Review across Orlando, Lake Nona, Winter Park, Kissimmee & Greater Orlando.</p>
        <div class="grid-3">
            @foreach([
                ['sports-leadership-diagnostic','Sports Leadership Diagnostic','https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=1600&q=80'],
                ['analytics-metrics-coaching','Analytics & Metrics Coaching','https://images.unsplash.com/photo-1574629810360-9ef2d99d03e4?auto=format&fit=crop&w=1600&q=80'],
                ['league-policy-literacy-block','League Policy Literacy Block','https://images.unsplash.com/photo-1579959570880-840a227f84ae?auto=format&fit=crop&w=1600&q=80'],
                ['champions-way-arena-lab','Champions Way Arena Lab','https://images.unsplash.com/photo-1571902949902-229f0e773188?auto=format&fit=crop&w=1600&q=80'],
                ['sports-management-cohort','Sports Management Cohort','https://images.unsplash.com/photo-1517644533978-34e07938de1e?auto=format&fit=crop&w=1600&q=80'],
                ['athletic-director-progress-review','Athletic Director Progress Review','https://images.unsplash.com/photo-1566577134094-6d2ab0bc52c7?auto=format&fit=crop&w=1600&q=80'],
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
