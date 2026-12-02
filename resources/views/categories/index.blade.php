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
    <h1>Продукты</h1>
    <a href="/categories/create">Создать новый продукт</a>
    <ul>
        @foreach($categories as $c)
            <li>
                <a href="{{route('categories.edit', $c)}}">{{$c->name}}</a>
                <form action="{{route('categories.destroy', $c)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Удалить</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
