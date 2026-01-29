@extends('layouts.admin')

@section('title', 'General Settings')

@section('content')
    <div style="max-width: 900px; margin: 0 auto;">
        <h1 style="margin-bottom: 2rem; font-size: 2rem; font-weight: 700;">General Settings</h1>

        @if(session('success'))
            <div style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data"
            style="background: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow);">
            @csrf

            <!-- BRANDING SECTION -->
            <h3
                style="margin-bottom: 1.5rem; border-bottom: 2px solid var(--gray-200); padding-bottom: 0.5rem; color: var(--primary);">
                <i class="fas fa-magic"></i> Branding & Identity
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 1.5rem;">
                <div>
                    <label>Website Logo</label>
                    <input type="file" name="logo" accept="image/*">
                    @if(isset($settings['logo']))
                        <div
                            style="margin-top: 10px; padding: 10px; background: #f3f4f6; border-radius: 8px; display: inline-block;">
                            <img src="{{ asset($settings['logo']) }}" alt="Logo" style="height: 50px;">
                        </div>
                    @endif
                    <small style="display:block; color: var(--gray-600); margin-top: 5px;">Upload PNG or SVG (Max
                        2MB)</small>
                </div>

                <div>
                    <label>Favicon</label>
                    <input type="file" name="favicon" accept="image/*">
                    @if(isset($settings['favicon']))
                        <div
                            style="margin-top: 10px; padding: 10px; background: #f3f4f6; border-radius: 8px; display: inline-block;">
                            <img src="{{ asset($settings['favicon']) }}" alt="Favicon" style="height: 32px;">
                        </div>
                    @endif
                    <small style="display:block; color: var(--gray-600); margin-top: 5px;">Upload 32x32 PNG or ICO</small>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Site Name</label>
                <input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" placeholder="MG Events">
            </div>

            <!-- CONTACT SECTION -->
            <h3
                style="margin: 2rem 0 1.5rem; border-bottom: 2px solid var(--gray-200); padding-bottom: 0.5rem; color: var(--primary);">
                <i class="fas fa-address-card"></i> Contact Information
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label>Phone Number</label>
                    <input type="text" name="phone" value="{{ $settings['phone'] ?? '' }}" placeholder="+92 300 1234567">
                </div>
                <div>
                    <label>WhatsApp Number</label>
                    <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] ?? '' }}"
                        placeholder="+923001234567">
                    <small style="color: var(--gray-600);">Format: +923001234567 (no spaces)</small>
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ $settings['email'] ?? '' }}" placeholder="info@example.com">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Office Address</label>
                <textarea name="address" rows="3">{{ $settings['address'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Google Maps Embed Code</label>
                <textarea name="map_embed" rows="3"
                    placeholder='<iframe src="https://www.google.com/maps/embed...'>{{ $settings['map_embed'] ?? '' }}</textarea>
                <small style="color: var(--gray-600);">Go to Google Maps > Share > Embed a map > Copy HTML</small>
            </div>

            <!-- SOCIAL MEDIA SECTION -->
            <h3
                style="margin: 2rem 0 1.5rem; border-bottom: 2px solid var(--gray-200); padding-bottom: 0.5rem; color: var(--primary);">
                <i class="fas fa-share-alt"></i> Social Media Links
            </h3>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label>Facebook URL</label>
                    <input type="url" name="facebook" value="{{ $settings['facebook'] ?? '' }}"
                        placeholder="https://facebook.com/...">
                </div>
                <div>
                    <label>Instagram URL</label>
                    <input type="url" name="instagram" value="{{ $settings['instagram'] ?? '' }}"
                        placeholder="https://instagram.com/...">
                </div>
                <div>
                    <label>LinkedIn URL</label>
                    <input type="url" name="linkedin" value="{{ $settings['linkedin'] ?? '' }}"
                        placeholder="https://linkedin.com/...">
                </div>
                <div>
                    <label>Twitter/X URL</label>
                    <input type="url" name="twitter" value="{{ $settings['twitter'] ?? '' }}"
                        placeholder="https://twitter.com/...">
                </div>
            </div>

            <!-- SEO SECTION -->
            <h3
                style="margin: 2rem 0 1.5rem; border-bottom: 2px solid var(--gray-200); padding-bottom: 0.5rem; color: var(--primary);">
                <i class="fas fa-search"></i> SEO Defaults
            </h3>

            <div style="margin-bottom: 1.5rem;">
                <label>Default Mta Title</label>
                <input type="text" name="meta_title" value="{{ $settings['meta_title'] ?? '' }}"
                    placeholder="MG Events - Best Event Planner in Pakistan">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Default Meta Description</label>
                <textarea name="meta_description" rows="2">{{ $settings['meta_description'] ?? '' }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Meta Keywords</label>
                <textarea name="meta_keywords" rows="2"
                    placeholder="events, wedding, corporate, karachi">{{ $settings['meta_keywords'] ?? '' }}</textarea>
            </div>

            <!-- SCRIPTS SECTION -->
            <h3
                style="margin: 2rem 0 1.5rem; border-bottom: 2px solid var(--gray-200); padding-bottom: 0.5rem; color: var(--primary);">
                <i class="fas fa-code"></i> External Scripts
            </h3>

            <div style="margin-bottom: 1.5rem;">
                <label>Header Scripts (Google Analytics, Pixel etc)</label>
                <textarea name="header_scripts" rows="4"
                    style="font-family: monospace; font-size: 13px; background: #f9f9f9;">{{ $settings['header_scripts'] ?? '' }}</textarea>
                <small style="color: var(--gray-600);">Code added here will appear in the &lt;head&gt; section.</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Footer Content / Text</label>
                <textarea name="footer_text" rows="3">{{ $settings['footer_text'] ?? '' }}</textarea>

                <div style="text-align: right; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem; font-size: 1.1rem;">
                        <i class="fas fa-save"></i> Save All Settings
                    </button>
                </div>
        </form>
    </div>
@endsection