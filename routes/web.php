<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\OnceController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// http://127.0.0.1:8000/
Route::get('/', static function () {
    return view('welcome');
});

//Route::match(['get', 'post'], '/index', static function ()  {
//    return 'Hello, world!';
//});

// 简单接口
// http://127.0.0.1:8000/index/
Route::get('/index/', static function () {
    return 'index';
});

// http://127.0.0.1:8000/index/123
Route::get('/index/{id?}', static function ($id = null) {
    return 'index' . $id;
});

// 路由
// http://127.0.0.1:8000/task
Route::get('task', [TaskController::class, 'index']);

// 路由参数绑定与验证
// http://127.0.0.1:8000/task/write/123/abc
Route::get('/task/write/{id}/{name}', [TaskController::class, 'write'])
    ->where(['id' => '^[0-9]+$', 'name' => '^[a-z]+$']);

// http://127.0.0.1:8000/task/read/123
// http://127.0.0.1:8000/task/read/abc
Route::get('/task/read/{id}', [TaskController::class, 'read'])
    ->where(['id' => '.*']);

// 路由重定向
// http://127.0.0.1:8000/index
//Route::redirect('index', 'task', 301);

// 路由视图
// http://127.0.0.1:8000/view
Route::view('view', 'view', ['name' => 'huangzexiao1']);
// http://127.0.0.1:8000/view
Route::get('view', static function () {
    return view('view', ['name' => 'huangzexiao2']);
});

// 路由分组1路由前缀（推荐）
Route::prefix('api/admin')->group(static function () {
    Route::get('index', static function () {
        return 'admin index';
    });
    Route::get('login', static function () {
        return 'admin login';
    });
});

// 路由分组2
Route::group(['prefix' => 'api/admin'], static function () {
    Route::get('index', static function () {
        return 'admin index';
    });
    Route::get('login', static function () {
        return 'admin login';
    });
});

// 单控制器
// http://127.0.0.1:8000/once
Route::get('once', OnceController::class);

// 路由回退
Route::fallback(static function () {
//    return redirect('/');
    return view('404');
});


Route::get('test', static function () {
    dump('test');
//    return Route::currentRouteName();
    return Route::currentRouteAction();
});

// 单个资源路由
Route::resource('blog', BlogController::class);


Route::get('data', DataController::class . '@index');

