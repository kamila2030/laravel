<?php $__env->startSection('title', 'Услуги'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div style="text-align: center; margin-bottom: 3rem;">
        <h1 class="section-title">Наши услуги</h1>
        <p class="section-subtitle">Выберите процедуру и запишитесь к лучшим мастерам</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem;">
        <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card">
            <div style="width: 50px; height: 50px; background: #f1e6e3; border-radius: 15px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                <?php if(str_contains($service->name, 'Стрижка')): ?> <i class="fas fa-cut" style="font-size: 1.3rem; color: #b5837a;"></i>
                <?php elseif(str_contains($service->name, 'Окрашивание')): ?> <i class="fas fa-palette" style="font-size: 1.3rem; color: #b5837a;"></i>
                <?php elseif(str_contains($service->name, 'Маникюр')): ?> <i class="fas fa-hand-peace" style="font-size: 1.3rem; color: #b5837a;"></i>
                <?php elseif(str_contains($service->name, 'Педикюр')): ?> <i class="fas fa-shoe-prints" style="font-size: 1.3rem; color: #b5837a;"></i>
                <?php elseif(str_contains($service->name, 'Макияж')): ?> <i class="fas fa-paint-brush" style="font-size: 1.3rem; color: #b5837a;"></i>
                <?php elseif(str_contains($service->name, 'Массаж')): ?> <i class="fas fa-hand-holding-heart" style="font-size: 1.3rem; color: #b5837a;"></i>
                <?php else: ?> <i class="fas fa-star" style="font-size: 1.3rem; color: #b5837a;"></i>
                <?php endif; ?>
            </div>
            <h3 style="font-size: 1.3rem; color: #5c3d38; margin-bottom: 0.5rem;"><?php echo e($service->name); ?></h3>
            <p style="color: #8a6a65; font-size: 0.85rem; line-height: 1.5; margin-bottom: 1rem;"><?php echo e(Str::limit($service->description, 80)); ?></p>
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin: 1rem 0;">
                <div style="font-size: 1.4rem; font-weight: 600; color: #b5837a;"><?php echo e(number_format($service->price, 0, ',', ' ')); ?> ₽</div>
                <div style="color: #b0a19e; font-size: 0.8rem;"><i class="far fa-clock"></i> <?php echo e($service->duration_minutes); ?> мин</div>
            </div>
            <a href="<?php echo e(route('appointment.form', $service->id)); ?>">
                <button class="btn-primary" style="width: 100%;">Записаться</button>
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/redsever/Рабочий стол/beauty-salon/resources/views/services.blade.php ENDPATH**/ ?>