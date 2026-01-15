@extends('layouts.master')

@section('title', 'Create Post')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h1>Create Post</h1>

    <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
            @error('name')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="thumbnail">Thumbnail</label>
            <input type="file" name="thumbnail" id="thumbnail" required>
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
                @forelse($categories as $category)
                    <label class="category-item {{ (is_array(old('categories')) && in_array($category->id, old('categories'))) ? 'selected' : '' }}">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" 
                            {{ (is_array(old('categories')) && in_array($category->id, old('categories'))) ? 'checked' : '' }}>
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
            <textarea name="description" id="description" rows="3" required>{{ old('description') }}</textarea>
            @error('description')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Content</label>
            <textarea name="content" id="content" rows="6">{{ old('content') }}</textarea>
            @error('content')
                <span style="color: #ef4444; font-size: 0.8rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn btn-primary">Publish Post</button>
            <a href="{{ route('posts.index') }}" class="btn" style="background: #e2e8f0; color: #475569;">Cancel</a>
        </div>
    </form>
</div>
@endsection
