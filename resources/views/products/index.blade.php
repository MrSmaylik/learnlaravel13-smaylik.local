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
    @foreach($products as $p)
        <li>
            <a href="{{route('products.edit', $p)}}">{{$p->name}}</a>
            <p>{{$p->description}}</p>
            <p>{{$p->price}}</p>
            <p>{{$p->category->name}}</p>
            <form action="{{route('products.destroy', $p)}}" method="post">
                @csrf
                @method('DELETE')
                <button type="submit">Удалить</button>
            </form>
        </li>
    @endforeach
</ul>
</body>
</html>
