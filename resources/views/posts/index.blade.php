@extends('layout.app')

@section('content')
<h1>Posts</h1>

@if (session('message'))
    <p class="text-blue-500">{{ session('message') }}</p>
@endif

<form method="POST" action="{{ route('posts.store') }}">
    @csrf
    <input type="text" name="title" value={{old('title')}}>

    @if ($errors->has('title'))
        <p class="text-red-500">{{ $errors->first('title') }}</p>
    @endif

    <button>Create</button>
</form>

<ul>
    @foreach ($posts as $post)
        <li>
        {{ $post->title }}
        <!-- delete button -->
        <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
    @endforeach
</ul>
@endsection
