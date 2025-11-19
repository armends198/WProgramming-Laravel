<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\JobController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobListingController;

Route::get('/', function () {
    return view('home');
});


//Route::get('/jobs', function (){
//   return  "Avaible jobs";
//});

Route::get('/jobs', function(){
    return "<h1>Avaible Jobs</h1>";
});

Route::get('/job-listings', [JobListingController::class, 'index']);

Route::get('/job-listings/create', [JobListingController::class, 'create']);

Route::post('/job-listings', [JobListingController::class, 'store']);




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

/*Route::get('/jobs/index', function(){
    return view('jobs.index');
});

Route::get('/jobs/create', function(){
    return view('jobs.create'); 
}); 
*/
/*Route::get('/jobs/index', function(){
    return view('jobs.index', [
        'title' => 'Jobs List',
    ]);
});
*/
/*
Route::get('/jobs/index', function(){
    return view('jobs.index')->with('title', 'Job List');
});

Route::get('jobs/index', function(){
    $jobs = [
        'Web Developer',
        'Software Engineer',
        'System Analyst',
        'Database Administrator',
    ];
   return view('jobs/index', [
        'title' => 'Available Jobs',
        'jobs' => $jobs
   ]) ;
});*/
/*
Route::get('/jobs/index', function(){
     $jobs = [
        'Software Engineer',
        'Web Developer',
        'Data Scientist',
    ];
    return view('jobs.index')->with('title', 'Jobs List')->with('jobs', $jobs);
});
*/
/*
Route::get('/jobs/index', function(){
    $title = 'Jobs List'; 
    $jobs = [
        'Software Engineer',
        'Web Developer',
        'Data Scientist',
    ];
    return view('jobs.index', compact('title', 'jobs'));
});
*/

Route::get('/jobs/index', [JobController::class, 'index']);
Route::get('/jobs', [JobController::class, 'index']);
Route::get('jobs/create', [JobController::class, 'create']);
Route::post('/jobs', [JobController::class, 'store']);
Route::get('/jobs/{id}', [JobController::class, 'show']);
Route::get('/jobs/{id}/edit', [JobController::class, 'edit']);
Route::put('/jobs/{id}', [JobController::class, 'update']);
Route::delete('/jobs/{id}', [JobController::class, 'destroy']);
Route::get('/pages/index', [HomeController::class, 'index'  ]);
