@extends('layouts.app')
@section('title', 'task list')
@section('content')

{{-- @if (count($tasks)){
    <div>there is task</div>
}
@else
 <div>there is no task</div>  --}}
 @forelse($tasks as $task)
   <div>
    <a href="{{route('tasks.show',['id'=>$task->id])}}">{{$task->title}}</a>
   </div>
   @empty
   <div>there are no tasks</div>
 @endforelse
@endsection
