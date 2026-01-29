@extends('layouts.admin')

@section('title', 'Edit Service')

@section('content')
    <div
        style="max-width: 900px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>Title</label>
                <input type="text" name="title" value="{{ $service->title }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Icon (Font Awesome Class)</label>
                <input type="text" name="icon" id="iconInput" value="{{ $service->icon }}" placeholder="fas fa-star"
                    readonly style="cursor: pointer;">
                <small style="color: #6b7280; display: block; margin-top: 0.25rem;">Click an icon below or leave
                    empty</small>

                <div
                    style="margin-top: 1rem; padding: 1rem; background: #f9fafb; border-radius: var(--radius); border: 1px solid #e5e7eb;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(50px, 1fr)); gap: 0.5rem;">
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-camera"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-camera" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-music"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-music" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-microphone"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-microphone" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-video"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-video" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-utensils"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-utensils" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-birthday-cake"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-birthday-cake" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-heart"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-heart" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-ring"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-ring" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-glass-cheers"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-glass-cheers" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-star"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-star" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-gift"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-gift" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-cocktail"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-cocktail" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-lightbulb"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-lightbulb" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-palette"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-palette" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-calendar-alt"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-calendar-alt" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                        <button type="button" class="icon-picker-btn" data-icon="fas fa-users"
                            style="padding: 0.75rem; background: white; border: 2px solid #e5e7eb; border-radius: 0.375rem; cursor: pointer; transition: all 0.15s;">
                            <i class="fas fa-users" style="font-size: 1.5rem; color: var(--accent);"></i>
                        </button>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const iconInput = document.getElementById('iconInput');
                        const iconButtons = document.querySelectorAll('.icon-picker-btn');
                        const currentIcon = iconInput.value;

                        // Pre-select current icon
                        iconButtons.forEach(btn => {
                            if (btn.getAttribute('data-icon') === currentIcon) {
                                btn.style.borderColor = 'var(--accent)';
                                btn.style.background = '#f3e8ff';
                            }
                        });

                        iconButtons.forEach(button => {
                            button.addEventListener('click', function () {
                                iconButtons.forEach(btn => {
                                    btn.style.borderColor = '#e5e7eb';
                                    btn.style.background = 'white';
                                });

                                this.style.borderColor = 'var(--accent)';
                                this.style.background = '#f3e8ff';

                                iconInput.value = this.getAttribute('data-icon');
                            });
                        });

                        iconInput.addEventListener('click', function () {
                            if (confirm('Clear icon selection?')) {
                                this.value = '';
                                iconButtons.forEach(btn => {
                                    btn.style.borderColor = '#e5e7eb';
                                    btn.style.background = 'white';
                                });
                            }
                        });
                    });
                </script>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Service Image</label>
                @if($service->image)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ asset($service->image) }}" alt="Current Image"
                            style="height: 100px; border-radius: var(--radius); object-fit: cover;">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Description</label>
                <textarea name="description" id="description">{{ $service->description }}</textarea>
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline"
                    style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Service</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.tiny.cloud/1/cbz2bivk0jenz9yacog2mvj1wdg0d0jn8nw2rm39ot2nsbh2/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#description',
            height: 400,
            menubar: false,
            plugins: ['lists', 'link', 'image', 'code'],
            toolbar: 'undo redo | blocks | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code',
            content_style: 'body { font-family:Inter,Helvetica,Arial,sans-serif; font-size:16px }'
        });
    </script>
@endsection