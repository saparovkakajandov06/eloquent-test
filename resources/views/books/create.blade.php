@extends('layouts.app')

@section('content')
    <h1>Create book</h1>

    <form method="POST" action="{{ route('books.store') }}">
        @csrf

        <div>
            <label>Author</label>
            <select name="author_id">
                @foreach($authors as $id => $name)
                    <option value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Title</label>
            <input type="text" name="title">
        </div>

        <div>
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>

        <button type="submit">Save</button>
    </form>
@endsection
