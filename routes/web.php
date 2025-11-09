<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

//Route::get('/jobs', function (){
//   return  "Avaible jobs";
//});

Route::get('/jobs', function(){
    return "<h1>Avaible Jobs</h1>";
});


//Route::post('/submit', function(){
//    return "Submitted";
//});
//Route::match(['get', 'post'], '/submit', function(){
//    return "Submitted";
//});


//Route::any('/submit', function(){
//   return "Submitted";
//});


//Route::get('/jobs', function(){
  //  return 'Avaible Jobs';
//})->name('jobs');

//Route::get('/test', function(){
    //$url = route('jobs');
  //  return "<a href='$url'> Click here</a>";
//});


//Route::get('/api/users', function(){
  //  return [
    //    'name' => 'John Doe',
      //  'email' => 'john@example.com'
    //];
//});
//Route::redirect('/here', '/there');


//Route::get('post/{id}', function(string $id){
  //  return "Post ID: ".$id;
//});

//Route::get('/posts/{post}/comments/{comment}', function (string $postId, string $commentId) {
  //  return 'Post '.$postId.' Comment '.$commentId;
//});

//Route::get('/user/{name?}', function ($name = null) {
  //  return $name ? 'User '.$name : 'No user specified';
//});

//Route::get('/user/{id}', function ($id) {
  //  return 'User '.$id;
//})->where('id', '[0-9]+');
//Route::get('/test', function (Illuminate\Http\Request $request) {
  //  return $request;
//});

//Route::get('/user', function (Request $request) {
 //   return $request->only(['name', 'age']);
//});

//Route::get('/test', function () {
  //  return response('Hello, World!');
//});

//Route::get('/test', function () {
//    return response('Hello World', 200);
//});
//Route::get('/test', function () {
//    return response()->json(['name' => 'John Doe']);
//});
//Route::get('/download', function () {
//    return response()->download(public_path('favicon.ico'));
//});
//Route::get('/test', function () {
//    return response('Hello World')->cookie('name', 'John Doe');
//});