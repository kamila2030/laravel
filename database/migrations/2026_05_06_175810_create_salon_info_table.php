<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salon_info', function (Blueprint $table) {
            $table->id();
            $table->string('address')->default('г. Москва, ул. Цветочная, 15');
            $table->string('phone')->default('+7 (999) 123-45-67');
            $table->string('email')->default('hello@beautynest.ru');
            $table->string('work_hours')->default('Ежедневно с 10:00 до 21:00');
            $table->text('about')->default('BeautyNest — это пространство красоты и гармонии. Мы создали уютное место, где каждый клиент чувствует себя особенным.');
            $table->timestamps();
        });
        
        // Добавляем начальные данные
        DB::table('salon_info')->insert([
            'address' => 'г. Москва, ул. Цветочная, 15',
            'phone' => '+7 (999) 123-45-67',
            'email' => 'hello@beautynest.ru',
            'work_hours' => 'Ежедневно с 10:00 до 21:00',
            'about' => 'BeautyNest — это пространство красоты и гармонии. Мы создали уютное место, где каждый клиент чувствует себя особенным. Наши мастера — профессионалы с многолетним опытом, которые постоянно повышают квалификацию. Мы используем только премиальные материалы и следим за новейшими техниками. Приходите к нам — и вы влюбитесь в BeautyNest!',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('salon_info');
    }
};