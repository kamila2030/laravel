@extends('layouts.app')

@section('title', 'Запись к мастеру')

@section('content')
<div class="container" style="max-width: 700px;">
    <div class="card" style="padding: 2.5rem;">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="color: #d47a9a; font-size: 2rem;">📅 Запись в салон</h2>
            <p style="color: #c48a9e;">Выберите услугу и мастера</p>
        </div>

        <form id="appointmentForm">
            @csrf
            <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><i class="fas fa-cut"></i> Выберите услугу</label>
                <select id="service_id" style="width: 100%; padding: 12px; border: 2px solid #ffe0e7; border-radius: 25px; font-size: 1rem;">
                    <option value="">-- Выберите услугу --</option>
                    @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }} — {{ number_format($service->price, 0, ',', ' ') }} ₽</option>
                    @endforeach
                </select>
            </div>

            <div id="specialistBlock" style="margin-bottom: 1.5rem; display: none;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><i class="fas fa-user-friends"></i> Выберите мастера</label>
                <div id="mastersList" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;"></div>
                <input type="hidden" id="specialist_id">
            </div>

            <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><i class="fas fa-user"></i> Ваше имя</label>
                <input type="text" id="client_name" placeholder="Например: Анна Иванова" style="width: 100%; padding: 12px; border: 2px solid #ffe0e7; border-radius: 25px;">
            </div>

            <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><i class="fas fa-phone-alt"></i> Телефон</label>
                <input type="tel" id="client_phone" placeholder="+7 (999) 123-45-67" style="width: 100%; padding: 12px; border: 2px solid #ffe0e7; border-radius: 25px;">
            </div>

            <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;"><i class="fas fa-calendar-alt"></i> Дата и время</label>
                <input type="datetime-local" id="appointment_time" style="width: 100%; padding: 12px; border: 2px solid #ffe0e7; border-radius: 25px;">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%; padding: 14px; font-size: 1.1rem;">✨ Записаться ✨</button>
        </form>
    </div>
</div>

<style>
    .master-card {
        background: #fffafb;
        border: 2px solid #ffe0e7;
        border-radius: 20px;
        padding: 1rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
    }
    .master-card:hover, .master-card.selected {
        border-color: #f0a6bb;
        background: #fef5f7;
        box-shadow: 0 5px 15px rgba(240, 166, 187, 0.2);
    }
    .master-photo {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        margin: 0 auto 0.5rem;
        overflow: hidden;
        background: linear-gradient(135deg, #f5c6d4, #f0a6bb);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .master-photo img { width: 100%; height: 100%; object-fit: cover; }
    .master-name { font-weight: bold; color: #d47a9a; margin-top: 0.5rem; }
    .master-spec { font-size: 0.8rem; color: #c48a9e; }
    .master-exp { font-size: 0.7rem; color: #bc6f8c; margin-top: 0.3rem; }
</style>

@push('scripts')
<script>
    document.getElementById('service_id').addEventListener('change', function() {
        const serviceId = this.value;
        if (!serviceId) {
            document.getElementById('specialistBlock').style.display = 'none';
            return;
        }
        
        fetch(`/get-specialists/${serviceId}`)
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('mastersList');
                if (!data.specialists || data.specialists.length === 0) {
                    container.innerHTML = '<div style="text-align: center; color: #c48a9e; padding: 2rem;">😔 Нет мастеров для этой услуги</div>';
                    document.getElementById('specialistBlock').style.display = 'block';
                    return;
                }
                
                let html = '';
                data.specialists.forEach(m => {
                    html += `
                        <div class="master-card" data-id="${m.id}">
                            <div class="master-photo">
                                ${m.photo_url ? `<img src="${m.photo_url}" alt="${m.name}">` : '<div style="font-size: 2rem;">💇‍♀️</div>'}
                            </div>
                            <div class="master-name">${m.name}</div>
                            <div class="master-spec">${m.specialization || 'Мастер'}</div>
                            <div class="master-exp">🎓 стаж ${m.experience_years || '?'} лет</div>
                        </div>
                    `;
                });
                container.innerHTML = html;
                document.getElementById('specialistBlock').style.display = 'block';
                
                document.querySelectorAll('.master-card').forEach(card => {
                    card.addEventListener('click', function() {
                        document.querySelectorAll('.master-card').forEach(c => c.classList.remove('selected'));
                        this.classList.add('selected');
                        document.getElementById('specialist_id').value = this.dataset.id;
                    });
                });
            })
            .catch(error => {
                console.error('Ошибка:', error);
                document.getElementById('mastersList').innerHTML = '<div style="text-align: center; color: #e883a0;">⚠️ Ошибка загрузки мастеров</div>';
                document.getElementById('specialistBlock').style.display = 'block';
            });
    });
    
    document.getElementById('appointmentForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const serviceId = document.getElementById('service_id').value;
        const specialistId = document.getElementById('specialist_id').value;
        const clientName = document.getElementById('client_name').value.trim();
        const clientPhone = document.getElementById('client_phone').value.trim();
        const appointmentTime = document.getElementById('appointment_time').value;
        
        if (!serviceId) { alert('❌ Пожалуйста, выберите услугу'); return; }
        if (!specialistId) { alert('❌ Пожалуйста, выберите мастера'); return; }
        if (!clientName) { alert('❌ Пожалуйста, введите ваше имя'); return; }
        if (!clientPhone) { alert('❌ Пожалуйста, введите номер телефона'); return; }
        if (!appointmentTime) { alert('❌ Пожалуйста, выберите дату и время'); return; }
        
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.textContent = '⏳ Отправка...';
        submitBtn.disabled = true;
        
        fetch('{{ route("appointment.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                service_id: serviceId,
                specialist_id: specialistId,
                client_name: clientName,
                client_phone: clientPhone,
                appointment_time: appointmentTime
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showToast('✅ Вы успешно записаны! Ждем вас в салоне 💕');
                document.getElementById('appointmentForm').reset();
                document.getElementById('specialistBlock').style.display = 'none';
                document.getElementById('specialist_id').value = '';
            } else {
                showToast('❌ ' + (data.message || 'Ошибка при записи'), 'error');
            }
        })
        .catch(error => {
            showToast('❌ Ошибка при записи. Попробуйте позже.', 'error');
        })
        .finally(() => {
            submitBtn.textContent = '✨ Записаться ✨';
            submitBtn.disabled = false;
        });
    });
</script>
@endpush
@endsection