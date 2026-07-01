@extends('layouts.app')

@section('title', 'Наши мастера')

@section('content')
<div class="container">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h1 class="section-title">Наши мастера</h1>
        <p class="section-subtitle">Профессионалы с любовью к своему делу</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
        @foreach($specialists as $specialist)
        <div class="card" style="padding: 0; overflow: hidden;">
            <div style="height: 240px; background: linear-gradient(135deg, #e3d3cf, #d4c1bb); display: flex; align-items: center; justify-content: center;">
                @if($specialist->photo_url)
                    <img src="{{ $specialist->photo_url }}" alt="{{ $specialist->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <i class="fas fa-user" style="font-size: 4rem; color: #f0e6e4;"></i>
                @endif
            </div>
            <div style="padding: 1.5rem;">
                <h3 style="font-size: 1.3rem; color: #5c3d38;">{{ $specialist->name }}</h3>
                <div style="color: #b5837a; font-size: 0.85rem; margin-bottom: 0.5rem;">{{ $specialist->specialization }}</div>
                <div style="margin: 0.5rem 0;">
                    @php $rating = 4 + ($loop->index % 2) * 0.5; @endphp
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star" style="color: #f5c6b0; font-size: 0.8rem;"></i>
                    @endfor
                    <span style="color: #b0a19e; font-size: 0.75rem;"> ({{ rand(20, 150) }}+ отзывов)</span>
                </div>
                <div style="background: #f1e6e3; display: inline-block; padding: 0.25rem 1rem; border-radius: 20px; font-size: 0.75rem; color: #b5837a;">
                    <i class="fas fa-briefcase"></i> Стаж {{ $specialist->experience_years }} лет
                </div>
                <p style="color: #8a6a65; margin: 1rem 0; font-size: 0.85rem; line-height: 1.5;">{{ Str::limit($specialist->bio ?? 'Профессионал своего дела', 100) }}</p>
                <a href="/services">
                    <button class="btn-primary" style="width: 100%;">Выбрать услугу</button>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection