<h1>Создание категории</h1>
<form action="<?php echo e(route('categories.store')); ?>" method="post">
    <?php echo csrf_field(); ?>
    <div>
        <label for="name">Название категории</label>
        <input type="text" name="name" id="name" required>
    </div>
    <button type="submit">Создать</button>
</form>
<?php /**PATH C:\OSPanel\home\learnlaravel13-smaylik.local\resources\views/categories/create.blade.php ENDPATH**/ ?>