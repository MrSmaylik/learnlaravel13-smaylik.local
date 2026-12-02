<h1>Редактирование продукта</h1>
<form action="<?php echo e(route('products.update', $product)); ?>" method="post">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <div>
        <label for="name">Название продукта</label>
        <input type="text" name="name" id="name" required value="<?php echo e(old('name', $product->name)); ?>">

        <label for="name">Описание</label>
        <textarea name="description" id="description" rows="3"><?php echo e(old('description', $product->description)); ?></textarea>

        <label for="name">Цена</label>
        <input type="number" name="price" id="price" min="0.01" step="0.01" required value="<?php echo e(old('price', $product->price)); ?>">

        <label for="name">Категория</label>
        <select name="category_id">
            <option value="">-- без категории --</option>
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($c->id); ?>">
                    <?php echo e($c->name); ?>

                </option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <button type="submit">Обновить</button>
</form>
<?php /**PATH C:\OSPanel\home\learnlaravel13-smaylik.local\resources\views/products/edit.blade.php ENDPATH**/ ?>