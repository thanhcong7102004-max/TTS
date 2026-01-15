@extends('layouts.master')

@section('title', 'Edit Post')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h1>Edit Post</h1>

    <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name', $post->name) }}" required>
            @error('name')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="thumbnail">Thumbnail (Leave blank to keep current)</label>
            <input type="file" name="thumbnail" id="thumbnail">
            @if($post->thumbnail)
                <div style="margin-top: 0.5rem;">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="Current" style="width: 100px; border-radius: 0.5rem; border: 1px solid var(--border);">
                </div>
            @endif
            @error('thumbnail')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label style="display: flex; justify-content: space-between;">
                <span>Categories <span style="color: #ef4444;">*</span></span>
                <small><a href="{{ route('categories.create') }}" target="_blank">+ Add New Category</a></small>
            </label>
            <div class="category-grid" id="category-container">
                @php
                    $postCategoryIds = $post->categories->pluck('id')->toArray();
                @endphp
                @forelse($categories as $category)
                    <label class="category-item {{ (is_array(old('categories', $postCategoryIds)) && in_array($category->id, old('categories', $postCategoryIds))) ? 'selected' : '' }}">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                            {{ (is_array(old('categories', $postCategoryIds)) && in_array($category->id, old('categories', $postCategoryIds))) ? 'checked' : '' }}>
                        <span>{{ $category->name }}</span>
                    </label>
                @empty
                    <div class="no-categories">
                        <p>No categories found.</p>
                        <a href="{{ route('categories.create') }}" class="btn btn-primary" style="font-size: 0.8rem;">Create your first category</a>
                    </div>
                @endforelse
            </div>
            @error('categories')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
            <span id="category-error" style="color: #ef4444; font-size: 0.8rem; display: none;">Please select at least one category.</span>
        </div>

        <script>
            document.querySelectorAll('.category-item input').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        this.closest('.category-item').classList.add('selected');
                    } else {
                        this.closest('.category-item').classList.remove('selected');
                    }
                });
            });

            document.querySelector('form').addEventListener('submit', function(e) {
                const checked = document.querySelectorAll('input[name="categories[]"]:checked');
                if (checked.length === 0) {
                    e.preventDefault();
                    document.getElementById('category-error').style.display = 'block';
                    document.getElementById('category-container').style.borderColor = '#ef4444';
                }
            });
        </script>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="3" required>{{ old('description', $post->description) }}</textarea>
            @error('description')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" id="content" rows="6">{{ old('content', $post->content) }}</textarea>
            @error('content')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Update Post</button>
            <a href="{{ route('posts.index') }}" class="btn" style="background: #e2e8f0; color: #475569;">Cancel</a>
        </div>
    </form>
</div>
@endsection
