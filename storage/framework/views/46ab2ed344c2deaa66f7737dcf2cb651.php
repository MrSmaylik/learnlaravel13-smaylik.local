<h1>Редактирование категории</h1>
<form action="<?php echo e(route('categories.update', $category)); ?>" method="post">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>
    <div>
        <label for="name">Название категории</label>
        <input type="text" name="name" id="name" required value="<?php echo e(old('name', $category->name)); ?>">
    </div>
    <button type="submit">Обновить</button>
</form>
<?php /**PATH C:\OSPanel\home\learnlaravel13-smaylik.local\resources\views/categories/edit.blade.php ENDPATH**/ ?>