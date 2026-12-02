<h1>Редактирование продукта</h1>
<form action="{{route('products.update', $product)}}" method="post">
    @csrf
    @method('PUT')
    <div>
        <label for="name">Название продукта</label>
        <input type="text" name="name" id="name" required value="{{old('name', $product->name)}}">

        <label for="name">Описание</label>
        <textarea name="description" id="description" rows="3">{{old('description', $product->description)}}</textarea>

        <label for="name">Цена</label>
        <input type="number" name="price" id="price" min="0.01" step="0.01" required value="{{old('price', $product->price)}}">

        <label for="name">Категория</label>
        <select name="category_id">
            <option value="">-- без категории --</option>
            @foreach($categories as $c)
                <option value="{{$c->id}}">
                    {{$c->name}}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit">Обновить</button>
</form>
