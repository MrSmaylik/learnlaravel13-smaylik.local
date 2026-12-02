<h1>Редактирование категории</h1>
<form action="{{route('categories.update', $category)}}" method="post">
    @csrf
    @method('PUT')
    <div>
        <label for="name">Название категории</label>
        <input type="text" name="name" id="name" required value="{{old('name', $category->name)}}">
    </div>
    <button type="submit">Обновить</button>
</form>
