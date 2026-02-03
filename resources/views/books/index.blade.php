@extends('layouts.app')

@section('content')
    <h1>Books</h1>

    <a href="{{ route('books.create') }}">Create book</a>

    <ul>
        @foreach($books as $book)
            <li>
                <strong>{{ $book->title }}</strong>
                — {{ $book->author->name }}
            </li>
        @endforeach
    </ul>

    {{ $books->links() }}
@endsection
