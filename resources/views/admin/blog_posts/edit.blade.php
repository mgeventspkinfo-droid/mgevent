@extends('layouts.admin')

@section('title', 'Edit Blog Post')

@section('content')
    <div style="max-width: 1000px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.blog_posts.update', $blogPost) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label>Title</label>
                    <input type="text" name="title" value="{{ $blogPost->title }}" required>
                </div>

                <div>
                    <label>Category</label>
                    <select name="blog_category_id" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $blogPost->blog_category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label>Featured Image</label>
                    @if($blogPost->image)
                        <div style="margin-bottom: 1rem;">
                            <img src="{{ Storage::url($blogPost->image) }}" alt="Current Image" style="height: 100px; border-radius: var(--radius);">
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/*">
                </div>

                <div>
                    <label>Publish Date (Leave empty for Draft)</label>
                    <input type="datetime-local" name="published_at" value="{{ $blogPost->published_at ? $blogPost->published_at->format('Y-m-d\TH:i') : '' }}">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Excerpt (Short Summary)</label>
                <textarea name="excerpt" rows="2">{{ $blogPost->excerpt }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ $blogPost->is_featured ? 'checked' : '' }} style="margin-right: 0.5rem;">
                <label for="is_featured" style="font-weight: 600; margin-bottom: 0; display: inline;">Featured Post</label>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-size: 1.1rem; font-weight: 600;">✨ Content</label>
                <textarea name="content" id="content">{{ $blogPost->content }}</textarea>
            </div>

            <div style="text-align: right; margin-top: 2rem; padding-top: 1rem; border-top: 2px solid #e5e7eb;">
                <a href="{{ route('admin.blog_posts.index') }}" class="btn btn-outline" style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Post</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.tiny.cloud/1/cbz2bivk0jenz9yacog2mvj1wdg0d0jn8nw2rm39ot2nsbh2/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#content',
            height: 500,
            menubar: true,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | bold italic forecolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | image link | help',
            content_style: 'body { font-family:Inter,Helvetica,Arial,sans-serif; font-size:16px }',
            image_title: true,
            automatic_uploads: true,
            file_picker_types: 'image',
            block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Quote=blockquote'
        });
    </script>
@endsection