<?php $__env->startSection('title', 'О салоне'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h1 class="section-title">О салоне</h1>
        <p class="section-subtitle">Узнайте больше о BeautyNest</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; margin-bottom: 3rem;">
        <div class="card">
            <h2 style="color: #5c3d38; font-size: 1.4rem; margin-bottom: 1rem;">Наша философия</h2>
            <p style="color: #8a6a65; line-height: 1.7;"><?php echo e($salonInfo->about ?? 'BeautyNest — это пространство красоты и гармонии. Мы создали уютное место, где каждый клиент чувствует себя особенным.'); ?></p>
        </div>
        <div style="display: grid; gap: 1rem;">
            <div class="card" style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 45px; height: 45px; background: #f1e6e3; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-map-marker-alt" style="color: #b5837a;"></i></div>
                <div><strong>Адрес</strong><br><span style="color: #8a6a65; font-size: 0.85rem;"><?php echo e($salonInfo->address ?? 'г. Москва, ул. Цветочная, 15'); ?></span></div>
            </div>
            <div class="card" style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 45px; height: 45px; background: #f1e6e3; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-phone-alt" style="color: #b5837a;"></i></div>
                <div><strong>Телефон</strong><br><span style="color: #8a6a65; font-size: 0.85rem;"><?php echo e($salonInfo->phone ?? '+7 (999) 123-45-67'); ?></span></div>
            </div>
            <div class="card" style="display: flex; align-items: center; gap: 1rem;">
                <div style="width: 45px; height: 45px; background: #f1e6e3; border-radius: 12px; display: flex; align-items: center; justify-content: center;"><i class="fas fa-envelope" style="color: #b5837a;"></i></div>
                <div><strong>Email</strong><br><span style="color: #8a6a65; font-size: 0.85rem;"><?php echo e($salonInfo->email ?? 'hello@beautynest.ru'); ?></span></div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; text-align: center;">
        <div class="card">
            <div style="font-size: 2rem; font-weight: 700; color: #b5837a;">30+</div>
            <div style="color: #8a6a65;">Услуг</div>
        </div>
        <div class="card">
            <div style="font-size: 2rem; font-weight: 700; color: #b5837a;">14</div>
            <div style="color: #8a6a65;">Мастеров</div>
        </div>
        <div class="card">
            <div style="font-size: 2rem; font-weight: 700; color: #b5837a;">5000+</div>
            <div style="color: #8a6a65;">Клиентов</div>
        </div>
        <div class="card">
            <div style="font-size: 2rem; font-weight: 700; color: #b5837a;">10+</div>
            <div style="color: #8a6a65;">Лет опыта</div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/redsever/Рабочий стол/beauty-salon/resources/views/about.blade.php ENDPATH**/ ?>