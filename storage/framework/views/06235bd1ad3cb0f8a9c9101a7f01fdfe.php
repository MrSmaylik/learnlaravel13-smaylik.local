<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
<a href="/products/create">Создать новую категорию</a>
<h1>Продукты</h1>
<ul>
    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li>
            <a href="<?php echo e(route('products.edit', $p)); ?>"><?php echo e($p->name); ?></a>
            <p><?php echo e($p->description); ?></p>
            <p><?php echo e($p->price); ?></p>
            <p><?php echo e($p->category->name); ?></p>
            <form action="<?php echo e(route('products.destroy', $p)); ?>" method="post">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button type="submit">Удалить</button>
            </form>
        </li>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
</body>
</html>
<?php /**PATH C:\OSPanel\home\learnlaravel13-smaylik.local\resources\views/products/index.blade.php ENDPATH**/ ?>