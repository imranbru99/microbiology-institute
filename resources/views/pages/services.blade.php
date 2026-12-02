@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Microbioforge offers Microbiology Skills Diagnostic, Lab Statistics Coaching, Pathogen Report Block, Clifton Road Micro Lab, Microbiology Cohort, and Lab Director Progress Review across Atlanta, Decatur, Sandy Springs, Brookhaven & Greater Atlanta.</p>
        <div class="grid-3">
            @foreach([
                ['microbiology-skills-diagnostic','Microbiology Skills Diagnostic','https://images.unsplash.com/photo-1576086218329-6ab87259f2b5?auto=format&fit=crop&w=1600&q=80'],
                ['lab-statistics-coaching','Lab Statistics Coaching','https://images.unsplash.com/photo-1582719478250-c89cae1dc37b?auto=format&fit=crop&w=1600&q=80'],
                ['pathogen-report-block','Pathogen Report Block','https://images.unsplash.com/photo-1505753163927-d7f8fc42b9d8?auto=format&fit=crop&w=1600&q=80'],
                ['clifton-road-micro-lab','Clifton Road Micro Lab','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['microbiology-cohort','Microbiology Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['lab-director-progress-review','Lab Director Progress Review','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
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
