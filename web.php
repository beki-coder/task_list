<?php

use Illuminate\Support\Facades\Route;
//use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response;


// Route::get('/', function () {
//     return view('welcome')
//});
class Task{
   public function __construct(
      public int $id,
      public string $title,
      public string $description,
      public ?string $long_description,
      public bool $completed,
      public string $created_at,
      public string $updated_at
   ){

   }
}
$tasks=[
       new Task(
         1,
         'grocery',
         'task 1 description',
         'task 1 long description',
          false,
          '2023-03-23',
          '2023-04-30'
       ),
       new Task(
         2,
         'seld old tv',
         'task 2 description',
         'task 2 long description',
         true,
        '2023-04-10',
        '2023-04-20'

       )

      ];
Route::get('/', function(){
   return redirect()->route('tasks.index');
 }) ;     
Route::get('/tasks', function () use($tasks) {
    return view('index',[
      'tasks'=>$tasks
    ]);
 })->name('tasks.index');
 Route::get('/tasks/{id}', function($id) use($tasks){
    //return 'there is one single task';
    $task=collect($tasks)->firstWhere('id', $id);

     if(!$task){
      abort(404);
     }
    
    return view('show',[
      'task'=>$task
    ]);
 })->name('tasks.show');



 // routes/web.php

// Route::get('/database', [DatabaseController::class, 'index']);
// Route::get('/database/{table}', [DatabaseController::class, 'show']);
