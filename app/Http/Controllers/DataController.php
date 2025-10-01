<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataController extends Controller
{
    public function index()
    {
        // 原生sql
//        return DB::select('select * from laravel_users');

        // 查询全部
//        return DB::table('laravel_users')->get();
        // 查询单条
//        return DB::table('laravel_users')->find(20);

        // 查询键值对
//        return DB::table('laravel_users')->pluck('username', 'id');

        // 条件查询
//        return DB::table('laravel_users')->where('id', '>', 50)->get();
//        return DB::table('laravel_users')
//            ->where('username', 'like', '%小%')
//            ->orWhere('gender', '=', '女')
//            ->get();

        // 分块处理
//        DB::table('laravel_users')->orderBy('id', 'desc')->chunk(3, function ($users) {
//            foreach ($users as $user) {
//                echo $user->username.'-';
//            }
//            echo  '<br/>';
//        });

        // 查询函数
//        $count = DB::table('laravel_users')->count();
//        $max = DB::table('laravel_users')->max('price');
//        $min = DB::table('laravel_users')->min('price');
//        $avg = DB::table('laravel_users')->avg('price');
//        $sum = DB::table('laravel_users')->sum('price');
//        return json_encode(['count' => $count, 'max' => $max, 'min' => $min, 'avg' => $avg, 'sum' => $sum], JSON_THROW_ON_ERROR);

        // 查询构造器
//        return DB::table('laravel_users')->select('username', 'email')->get();


        // 联表查询
//        return DB::table('laravel_users')
//            ->join('laravel_books', 'laravel_users.id', '=', 'laravel_books.user_id')
//            ->select('laravel_users.id', 'laravel_users.username', 'laravel_books.title')
//            ->get();

        // 新增
//        return DB::table('laravel_users')->insertGetId(
//            [
//                'username' => 'huangzexiao2',
//                'password' => Hash::make('123321'),
//                'email' => '1520394133@qq.com',
//                'gender' => '男',
//                'price' => 100,
//                'details' => 'wu',
//            ]
//        );

        // 批量新增
//        DB::table('laravel_users')->insert(
//            [
//                [
//                    'username' => 'huangzexiao2',
//                    'password' => Hash::make('123321'),
//                    'email' => '1520394133@qq.com',
//                    'gender' => '男',
//                    'price' => 100,
//                    'details' => 'wu',
//                ],
//                [
//                    'username' => 'huangzexiao3',
//                    'password' => Hash::make('123321'),
//                    'email' => '1520394133@qq.com',
//                    'gender' => '男',
//                    'price' => 100,
//                    'details' => 'wu',
//                ]
//            ]
//        );

        // 更新
//        DB::table('laravel_users')->where('id', '=',100)->update(
//            [
//                'username' => 'huangzexiao_update'
//            ]
//        );

        // 更新json
//        DB::table('laravel_users')->where('id', '=',19)->update(
//            [
//                'list->uid' => 9999
//            ]
//        );


        // 删除
        DB::table('laravel_users')->where('id', '=',110)->delete();


        // 清空
//        DB::table('laravel_users')->delete();
//        DB::table('laravel_users')->truncate();

    }

}
