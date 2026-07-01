<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Specialist;
use App\Models\Service;

class MastersWithSpecializationsSeeder extends Seeder
{
    public function run()
    {
        // Удаляем старых мастеров
        Specialist::truncate();
        
        $masters = [
            // Стилисты-парикмахеры
            ['name' => 'Анна Соколова', 'specialization' => 'Стилист-парикмахер', 'exp' => 12, 'bio' => 'Мастер международного класса. Работала в лучших салонах Москвы и Парижа. Создаёт образы для телеведущих и селебрити.'],
            ['name' => 'Екатерина Волкова', 'specialization' => 'Колорист-эксперт', 'exp' => 8, 'bio' => 'Специалист по сложному окрашиванию. Тренер-колорист ведущих брендов. Превращает любые идеи в реальность.'],
            ['name' => 'Мария Лебедева', 'specialization' => 'Парикмахер-универсал', 'exp' => 7, 'bio' => 'Мастер всех видов стрижек. Находит индивидуальный подход к каждому клиенту. Работает с любым типом волос.'],
            ['name' => 'Ольга Морозова', 'specialization' => 'Стилист-парикмахер', 'exp' => 10, 'bio' => 'Эксперт по вечерним и свадебным прическам. Участница международных чемпионатов.'],
            ['name' => 'Ирина Новикова', 'specialization' => 'Колорист-эксперт', 'exp' => 6, 'bio' => 'Специалист по бережному осветлению и тонированию. Использует только премиальные красители.'],
            
            // Маникюр и педикюр
            ['name' => 'Светлана Кузнецова', 'specialization' => 'Мастер маникюра', 'exp' => 9, 'bio' => 'Нейл-стилист с художественным образованием. Создаёт уникальный дизайн любой сложности.'],
            ['name' => 'Татьяна Павлова', 'specialization' => 'Мастер педикюра', 'exp' => 7, 'bio' => 'Специалист по аппаратному педикюру. Работает с самыми сложными случаями. Обеспечивает комфорт и идеальный результат.'],
            ['name' => 'Виктория Романова', 'specialization' => 'Мастер маникюра', 'exp' => 5, 'bio' => 'Молодой, но очень талантливый мастер. Постоянно следит за трендами и внедряет новинки.'],
            ['name' => 'Елена Григорьева', 'specialization' => 'Мастер педикюра', 'exp' => 11, 'bio' => 'Опытный специалист по медицинскому и SPA-педикюру. Рекомендуют подологи.'],
            ['name' => 'Алина Дмитриева', 'specialization' => 'Нейл-стилист', 'exp' => 6, 'bio' => 'Специалист по объёмному дизайну и лепке. Участница конкурсов nail-art.'],
            
            // Визажисты
            ['name' => 'Наталья Фёдорова', 'specialization' => 'Визажист', 'exp' => 8, 'bio' => 'Топ-визажист салона. Работает с профессиональными брендами декоративной косметики.'],
            ['name' => 'Юлия Смирнова', 'specialization' => 'Визажист', 'exp' => 6, 'bio' => 'Специалист по свадебному и вечернему макияжу. Делает модные контуринг.'],
            ['name' => 'Ксения Михайлова', 'specialization' => 'Визажист', 'exp' => 5, 'bio' => 'Мастер smm-визажа. Подбирает образ под цветотип и особенности лица.'],
            
            // SPA и массаж
            ['name' => 'Ольга Киселёва', 'specialization' => 'SPA-специалист', 'exp' => 7, 'bio' => 'Специалист по уходовым процедурам. Владеет техниками массажа лица и тела.'],
            ['name' => 'Марина Белова', 'specialization' => 'Косметолог', 'exp' => 9, 'bio' => 'Врач-косметолог. Проводит профессиональный уход и аппаратные методики.'],
            ['name' => 'Дарья Кудрявцева', 'specialization' => 'Массажист', 'exp' => 6, 'bio' => 'Специалист по релакс-массажу и лимфодренажу. Сертифицированный инструктор.'],
            
            // Бровисты и ресницы
            ['name' => 'Александра Орлова', 'specialization' => 'Бровист', 'exp' => 5, 'bio' => 'Специалист по моделированию бровей и перманентному макияжу.'],
            ['name' => 'Кристина Макарова', 'specialization' => 'Лэшмейкер', 'exp' => 4, 'bio' => 'Мастер по наращиванию ресниц. Создаёт любые эффекты: от натуральных до объёмных.'],
            ['name' => 'Валерия Егорова', 'specialization' => 'Бровист', 'exp' => 6, 'bio' => 'Топ-мастер по оформлению бровей. Обучает других мастеров.'],
            
            // Дополнительные специалисты
            ['name' => 'Вероника Андреева', 'specialization' => 'Стилист-имиджмейкер', 'exp' => 10, 'bio' => 'Помогает с подбором гардероба и созданием целостного образа.'],
            ['name' => 'Людмила Алексеева', 'specialization' => 'Маникюр-СПА', 'exp' => 8, 'bio' => 'Специалист по уходу за ногтями и кутикулой. Испанский маникюр.'],
            ['name' => 'Надежда Тихонова', 'specialization' => 'Топ-стилист', 'exp' => 15, 'bio' => 'Арт-директор салона. Работает со сложными кейсами и непослушными волосами.'],
            ['name' => 'Полина Борисова', 'specialization' => 'Депиляция', 'exp' => 7, 'bio' => 'Специалист по шугарингу и восковой депиляции. Безболезненно и качественно.'],
        ];
        
        // Получаем все услуги
        $services = Service::all();
        
        // Создаём мастеров и привязываем к услугам
        foreach ($masters as $index => $master) {
            $specialist = Specialist::create([
                'name' => $master['name'],
                'specialization' => $master['specialization'],
                'photo_url' => 'https://randomuser.me/api/portraits/women/' . ($index + 10) . '.jpg',
                'experience_years' => $master['exp'],
                'bio' => $master['bio'],
                'achievements' => json_encode([
                    '🏆' . rand(5, 20) . ' сертификатов',
                    '⭐' . rand(50, 500) . ' довольных клиентов',
                    '🎓 Стажировка в Европе'
                ]),
                'is_top' => $index < 5 ? true : ($index % 5 == 0 ? true : false)
            ]);
            
            // Привязываем мастера к подходящим услугам
            if (str_contains($master['specialization'], 'Парикмахер') || str_contains($master['specialization'], 'Стилист') || str_contains($master['specialization'], 'Колорист')) {
                $serviceIds = Service::whereIn('name', ['Стрижка женская', 'Окрашивание'])->pluck('id')->toArray();
                $specialist->services()->attach($serviceIds);
            } elseif (str_contains($master['specialization'], 'Маникюр') || str_contains($master['specialization'], 'Нейл')) {
                $serviceIds = Service::where('name', 'Маникюр')->pluck('id')->toArray();
                $specialist->services()->attach($serviceIds);
            } elseif (str_contains($master['specialization'], 'Визажист')) {
                $serviceIds = Service::whereIn('id', [2, 3])->pluck('id')->toArray();
                $specialist->services()->attach($serviceIds);
            } elseif (str_contains($master['specialization'], 'SPA') || str_contains($master['specialization'], 'Косметолог') || str_contains($master['specialization'], 'Массажист')) {
                $serviceIds = Service::whereIn('id', [1, 2])->pluck('id')->toArray();
                $specialist->services()->attach($serviceIds);
            } else {
                $serviceIds = Service::inRandomOrder()->limit(2)->pluck('id')->toArray();
                $specialist->services()->attach($serviceIds);
            }
        }
        
        // Добавляем дополнительный сервис "SPA-уход" если его нет
        if (!Service::where('name', 'SPA-уход')->exists()) {
            Service::create([
                'name' => 'SPA-уход за лицом',
                'description' => 'Глубокое очищение, массаж и питательная маска',
                'price' => 3500,
                'duration_minutes' => 90
            ]);
        }
    }
}