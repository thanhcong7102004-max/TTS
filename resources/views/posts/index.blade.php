@extends('layouts.master')

@section('title', 'Posts List')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1>Posts List</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Add New Post</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Thumbnail</th>
                <th>Name</th>
                <th>Categories</th>
                <th>Description</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->name }}" class="thumbnail-preview">
                </td>
                <td>
                    <strong>{{ $post->name }}</strong><br>
                    <small style="color: var(--text-muted)">{{ $post->slug }}</small>
                </td>
                <td>
                    @foreach($post->categories as $cat)
                        <span class="badge">{{ $cat->name }}</span>
                    @endforeach
                </td>
                <td>{{ Str::limit($post->description, 50) }}</td>
                <td>{{ $post->created_at->format('d/m/Y') }}</td>
                <td>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('posts.edit', $post) }}" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Edit</a>
                        <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
