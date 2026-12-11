<?php

use Illuminate\Support\Facades\Route;

// 06 API ルーティング: 画面ではなく JSON を返す読み取り専用 API
// データは DB ではなく database/data/recipes.json（モックデータ）から読み込む

Route::get('/test', function () {
    return response()->json(['message' => 'API is working!']);
});

Route::get('/recipes', function () {
    $recipes = json_decode(file_get_contents(database_path('data/recipes.json')), true);

    return response()->json($recipes);
});

Route::get('/recipes/{id}', function ($id) {
    $recipes = json_decode(file_get_contents(database_path('data/recipes.json')), true);

    foreach ($recipes as $recipe) {
        if ($recipe['id'] === (int) $id) {
            return response()->json($recipe);
        }
    }

    return response()->json(['message' => 'Recipe not found'], 404);
});
