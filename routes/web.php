<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;




Route::get('/', function () {
    return view('home', ['title' => 'Home']);
});
Route::get('/about', function () {
    return view('about', ['title' => 'About', 'name' => 'Syahdan Kasep']);
});
Route::get('/blog', function () {
    return view('blog', [
        'title' => 'Blog',
        'posts' => Post::all()

    ]);
});
Route::get('/blog/{post:slug}', function (Post $post) {
    return view('oneblog', ['post' => $post, 'title' => 'Single post']);
});
Route::get('/author/{user:username}', function (User $user) {
    return view('blog', ['posts' => $user->posts, 'title' => "Article(s) by ". $user->name]);
});
Route::get('/category/{category}', function (Category $category) {
    return view('blog', ['posts' => $category->posts, 'title' => "Article(s) in ". $category->name]);
});
Route::get('/contact', function () {
    return view('contact', ['title' => 'Contact']);
});
