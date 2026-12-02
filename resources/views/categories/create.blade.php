<h1>Создание категории</h1>
<form action="{{route('categories.store')}}" method="post">
    @csrf
    <div>
        <label for="name">Название категории</label>
        <input type="text" name="name" id="name" required>
    </div>
    <button type="submit">Создать</button>
</form>
