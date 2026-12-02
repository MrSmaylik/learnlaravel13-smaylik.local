<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//#Передача параметра
//Route::get('/posts/{id}/{userid}', function ($id, $userid) {
//   return 'post ' . $id . ' by ' . $userid;
//});
//
//#Передача необязательного параметра
//Route::get('/posts/page/{page?}', function ($page = 1) {
//    return 'page number ' . $page;
//});

#https://learnlaravel13-smaylik.local/posts/page - 1
#https://learnlaravel13-smaylik.local/posts/page/12 - 12

#Маршрут на получение из бд всех пользователей
#Route::get('/users', [UserController::class, 'index'])->name('users.index');
#Route::get('/posts', [PostController::class, 'index'])->name('post.index');

Route::resource('categories', CategoryController::class);
Route::resource('products', ProductController::class);

// 15
Route::get('/test', function () {
    return 'test';
});
Route::get('/dir/test', function () {
    return 'dir test';
});

Route::get('/about', function () {
    return 'about';
});

Route::get('/contacts', function () {
    return 'contacts';
});

// 16
//Route::get('/user/{id}', function ($id) {
//    return 'user ' . $id;
//});
//
//Route::get('/user/{name}', function ($name) {
//    return 'user ' . $name;
//});

//Route::get('/city/{name}', function ($name) {
//    return 'city ' . $name;
//});

// 17
//Route::get('/user/{surname}/{name}', function ($surname, $name) {
//    return $surname . ' ' . $name;
//});

Route::get('/city/{country}/{name}', function ($country, $name) {
    return 'Страна: ' . $country . ' ' . 'Город: ' . $name;
});

Route::get('/post/{id}/comment/{num}', function ($id, $num) {
    return 'Айди: ' . $id . ' ' . 'Номер комментария: ' . $num;
});

// 18

Route::get('/city/{city?}', function ($city = 'Minsk') {
    return 'Город ' . $city;
});

Route::get('/page/{page?}', function ($page = '1') {
    return 'Page ' . $page;
});

// 19

Route::get('/user/{id}', function ($id) {
    return 'userss ' . $id;
})->where('id', '[0-9]+');

Route::get('/product/{code}', function ($code) {
    return 'code ' . $code;
})->where('code', '[0-9]{4}');

// 20

Route::get('/user/{id}/{name}', function ($id, $name) {
    return 'User id ' . $id . ' name ' . $name;
})->where([
    'id'   => '[0-9]+',
    'name' => '[a-z]{3,}',
]);

Route::get('/posts/{date}', function ($date) {
    return 'Post date ' . $date;
})->where('date', '\d{4}-\d{2}-\d{2}');

Route::get('/{year}/{month}/{day}', function ($year, $month, $day) {
    return 'Date: ' . $year . '-' . $month . '-' . $day;
})->where([
    'year'  => '\d{4}',
    'month' => '\d{2}',
    'day'   => '\d{2}',
]);

Route::get('/users/{order}', function ($order) {
    return 'Sort by ' . $order;
})->where('order', 'name|surname|age');

Route::get('/product/{code}', function ($code) {
    return 'Product code ' . $code;
})->where('code', '\d{4}');

// 21

Route::get('/user/{id}', function ($id) {
    return 'user ' . $id;
})->whereNumber('id');

Route::get('/city/{name}', function ($name) {
    return 'city ' . $name;
})->whereAlpha('name');

Route::get('/tag/{slug}', function ($slug) {
    return 'tag ' . $slug;
})->whereAlphaNumeric('slug');

Route::get('/users/{order}', function ($order) {
    return 'sort: ' . $order;
})->whereIn('order', ['name', 'surname', 'age']);

// 22

Route::get('/post/{slug}', function ($slug) {
    return 'post ' . $slug;
});

Route::get('/user/{id}', function ($id) {
    return 'user ' . $id;
});

// 23

Route::get('/user/all', function () {
    return 'all';
});

Route::get('/user/{id}', function ($id) {
    return 'id';
});

Route::get('/page/about', function () {
    return 'about';
});

Route::get('/page', function () {
    return 'page';
});

Route::get('/page/{num}', function ($num) {
    return 'num';
});

Route::get('/user/all', function () {
    return 'all';
});

Route::get('/user', function () {
    return 'user';
});

Route::get('/user/{id?}', function ($id = null) {
    return 'id';
});

Route::get('/user/all/desc', function () {
    return 'all desc';
});

Route::get('/user/all', function () {
    return 'all';
});

Route::get('/user/{name}/{id?}', function ($name, $id = null) {
    return 'name id';
});

// 24

Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return 'all';
    });
    Route::get('/user/{id}', function ($id) {
        return $id;
    });
});

Route::prefix('shop')->group(function () {
    Route::prefix('product')->group(function () {
        Route::get('/all', function () {
            return 'all';
        });
        Route::get('/{id}', function ($id) {
            return $id;
        });
    });

    Route::prefix('category')->group(function () {
        Route::get('/{id}', function ($id) {
            return $id;
        });
    });
});

// 25

Route::get('/user/profile', function () {
    return 'profile';
})->name('user.profile');

Route::get('/user/{id}', function ($id) {
    return $id;
})->name('user.show');

Route::get('/about', function () {
    return 'about';
})->name('about');
