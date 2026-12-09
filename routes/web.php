<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return 'レシピアプリについて';
});

Route::get('/admin/recipes', function () {
    return 'レシピ一覧';
});

Route::get('/admin/recipes/search', function (Request $request) {
    $keyword = $request->query('keyword');
    return "検索キーワード: {$keyword}";
});

Route::get('/admin/recipes/{id}', function ($id) {
    return "レシピID: {$id}";
})->whereNumber('id');
