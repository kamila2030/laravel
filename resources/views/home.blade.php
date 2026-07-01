@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<div class="hero" style="background: linear-gradient(135deg, #f1e6e3 0%, #eaddd8 100%); text-align: center; padding: 4rem 2rem; border-radius: 30px; margin-bottom: 3rem;">
    <h2 style="font-size: 2.5rem; font-weight: 600; color: #5c3d38; margin-bottom: 1rem;">Преображение начинается здесь</h2>
    <p style="font-size: 1.1rem; color: #8a6a65; max-width: 550px; margin: 0 auto;">Профессиональный уход, любовь к деталям и атмосфера, в которой хочется оставаться</p>
    <a href="/services" class="btn-primary" style="margin-top: 2rem; display: inline-block;">Записаться сейчас</a>
</div>

<div class="container">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2rem; padding: 1rem 0 2rem;">
        <div class="card" style="text-align: center;">
            <div style="width: 60px; height: 60px; background: #f1e6e3; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-trophy" style="font-size: 1.5rem; color: #b5837a;"></i>
            </div>
            <h4 style="color: #5c3d38; margin-bottom: 0.5rem;">Топ-мастера</h4>
            <p style="color: #b0a19e; font-size: 0.85rem;">Опыт от 5 лет</p>
        </div>
        <div class="card" style="text-align: center;">
            <div style="width: 60px; height: 60px; background: #f1e6e3; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-leaf" style="font-size: 1.5rem; color: #b5837a;"></i>
            </div>
            <h4 style="color: #5c3d38; margin-bottom: 0.5rem;">Натуральные средства</h4>
            <p style="color: #b0a19e; font-size: 0.85rem;">Только премиум-бренды</p>
        </div>
        <div class="card" style="text-align: center;">
            <div style="width: 60px; height: 60px; background: #f1e6e3; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-couch" style="font-size: 1.5rem; color: #b5837a;"></i>
            </div>
            <h4 style="color: #5c3d38; margin-bottom: 0.5rem;">Уютная атмосфера</h4>
            <p style="color: #b0a19e; font-size: 0.85rem;">VIP-зона отдыха</p>
        </div>
        <div class="card" style="text-align: center;">
            <div style="width: 60px; height: 60px; background: #f1e6e3; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                <i class="fas fa-gift" style="font-size: 1.5rem; color: #b5837a;"></i>
            </div>
            <h4 style="color: #5c3d38; margin-bottom: 0.5rem;">Подарки клиентам</h4>
            <p style="color: #b0a19e; font-size: 0.85rem;">Скидка 10% на 2-ю услугу</p>
        </div>
    </div>
</div>
@endsection