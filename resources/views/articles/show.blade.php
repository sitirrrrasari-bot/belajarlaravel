@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Detail Article</h3>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th width="20%">Title</th>
                    <td>{{ $article->title }}</td>
                </tr>
                <tr>
                    <th>Slug</th>
                    <td>{{ $article->slug }}</td>
                </tr>
                <tr>
                    <th>Content</th>
                    <td>{!! nl2br(e($article->content)) !!}</td>
                </tr>
                <tr>
                    <th>Author</th>
                    <td>{{ $article->author }}</td>
                </tr>
                <tr>
                    <th>Category</th>
                    <td>{{ $article->category ? $article->category->name : '-' }}</td>
                </tr>
                <tr>
                    <th>Created At</th>
                    <td>{{ $article->created_at->format('d M Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Updated At</th>
                    <td>{{ $article->updated_at->format('d M Y H:i') }}</td>
                </tr>
            </table>

            <div class="mt-3">
                <a href="{{ route('articles.index') }}" class="btn btn-secondary">Back</a>
                <a href="{{ route('articles.edit', $article->id) }}"class="btn btn-primary"> 
                    Edit</a>
                
                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this article?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
