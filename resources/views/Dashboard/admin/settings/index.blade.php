@extends("Layout.layouttwo")
@section("AdminContent")

<style>
    /* Your existing styling kept intact */
    .gs-container { max-width: 1200px; margin: 0 auto; padding-bottom: 40px; font-family: 'Segoe UI', system-ui, sans-serif; }
    .gs-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; padding-bottom: 24px; margin-bottom: 30px; }
    .gs-title { font-size: 2rem; font-weight: 800; color: #111827; margin: 0; display: flex; align-items: center; gap: 16px; }
    .gs-subtitle { color: #6b7280; margin-top: 4px; font-size: 1rem; }
    .btn-save-settings { background-color: #B11F24; color: white; border: none; padding: 14px 35px; border-radius: 12px; font-weight: 700; box-shadow: 0 4px 12px rgba(177, 31, 36, 0.2); cursor: pointer; display: flex; align-items: center; gap: 8px; }
    .btn-save-settings:hover { background-color: #991b1f; transform: translateY(-1px); }
    .btn-save-settings:active { transform: scale(0.97); }
    .gs-grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-bottom: 30px; }
    .gs-grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
    .gs-card { background: white; border: 1px solid #e5e7eb; border-radius: 20px; padding: 30px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    .gs-section-label { font-size: 0.85rem; font-weight: 700; color: #6b7280; text-transform: uppercase; margin-bottom: 12px; }
    .gs-card-title { font-size: 0.9rem; font-weight: 700; color: #4b5563; text-transform: uppercase; border-bottom: 1px solid #f3f4f6; padding-bottom: 12px; margin-bottom: 20px; }
    .upload-zone { border: 2px dashed #e5e7eb; border-radius: 16px; padding: 30px 20px; background: #f9fafb; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; position: relative; min-height: 160px; cursor: pointer; }
    .upload-zone:hover { border-color: #B11F24; background: #fff8f8; }
    .upload-zone input[type="file"] { position: absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer; }
    .preview-container { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; pointer-events: none; }
    .preview-container img { max-height: 80px; object-fit: contain; border-radius: 8px; }
    .upload-prompt { font-size: 0.85rem; font-weight: 600; color: #4b5563; margin-top: 5px; }
    .upload-prompt span { color: #B11F24; text-decoration: underline; }
    .upload-specs { font-size: 0.75rem; color: #9ca3af; margin-top: 2px; }
    .form-control-custom { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; padding: 14px; font-size: 0.9rem; outline: none; width: 100%; box-sizing: border-box; }
    .form-control-custom:focus { border-color: #111827; background: #fff; }
    .input-icon-group { position: relative; margin-bottom: 16px; }
    .input-icon-group i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #9ca3af; pointer-events: none; }
    .input-icon-group .form-control-custom { padding-left: 46px; font-weight: 600; }
    .input-icon-group:focus-within i.fa-envelope { color: #B11F24; }
    .input-icon-group:focus-within i.fa-phone { color: #B11F24; }
    .input-icon-group:focus-within i.fa-facebook-f { color: #1877F2; }
    .input-icon-group:focus-within i.fa-twitter { color: #1DA1F2; }
    .input-icon-group:focus-within i.fa-linkedin-in { color: #0A66C2; }
    .input-icon-group:focus-within i.fa-tiktok { color: #000000; }
    .alert-toast { display: none; background: #10b981; color: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); align-items: center; gap: 12px; margin-bottom: 25px; font-weight: 600; }
    .alert-toast.active { display: flex; }
</style>

<div class="gs-container">
    @if(session('success'))
        <div class="alert-toast active">
            <i class="fa-solid fa-check-double text-xl"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form id="main-settings-form" method="POST" action="{{ route('settings.footer.update') }}" enctype="multipart/form-data">
        @csrf

        <div class="gs-header">
            <div>
                <h1 class="gs-title">
                    <i class="fa-solid fa-cogs" style="color: #B11F24;"></i> General Settings
                </h1>
                <p class="gs-subtitle">Manage branding, contact details, and social media presence</p>
            </div>
            <button type="submit" class="btn-save-settings">
                <i class="fa-solid fa-cloud-arrow-up"></i> Save Settings
            </button>
        </div>

        <div class="gs-card gs-grid-2">
            <!-- Logo Upload -->
            <div>
                <label class="gs-section-label">Main Header Logo</label>
                <div class="upload-zone">
                    <div class="preview-container">
                        @if($setting && $setting->logo)
                            <img id="logo-preview" src="{{ asset($setting->logo) }}?v={{ time() }}">
                            <i id="logo-icon" class="fa-solid fa-image text-4xl text-gray-400 hidden"></i>
                        @else
                            <img id="logo-preview" class="hidden">
                            <i id="logo-icon" class="fa-solid fa-image" style="font-size: 2.5rem; color: #B11F24;"></i>
                        @endif
                        <p class="upload-prompt">Drag & drop or <span>browse file</span></p>
                        <p class="upload-specs">Supports PNG, JPG (Max 2MB)</p>
                    </div>
                    <input type="file" name="logo" accept="image/*">
                </div>
            </div>

            <!-- Favicon Upload -->
            <div>
                <label class="gs-section-label">Browser Favicon</label>
                <div class="upload-zone">
                    <div class="preview-container">
                        @if($setting && $setting->favicon)
                            <img id="favicon-preview" src="{{ asset($setting->favicon) }}?v={{ time() }}" style="height: 40px;">
                            <i id="favicon-icon" class="fa-solid fa-earth-americas text-4xl text-gray-400 hidden"></i>
                        @else
                            <img id="favicon-preview" class="hidden">
                            <i id="favicon-icon" class="fa-solid fa-earth-americas" style="font-size: 2.5rem; color: #B11F24;"></i>
                        @endif
                        <p class="upload-prompt">Drag & drop or <span>browse file</span></p>
                        <p class="upload-specs">Supports ICO, PNG (32x32px)</p>
                    </div>
                    <input type="file" name="favicon" accept="image/x-icon, image/png">
                </div>
            </div>
        </div>

        <!-- Footer Text & Contact -->
        <div class="gs-grid-2">
            <div class="gs-card">
                <h3 class="gs-card-title">Footer Description</h3>
                <textarea name="footer_text" rows="6" class="form-control-custom" style="resize: vertical;" placeholder="Enter website footer details here...">{{ $setting->footer_text ?? '' }}</textarea>
            </div>

            <div class="gs-card" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <h3 class="gs-card-title">Contact Details</h3>
                    <div class="input-icon-group">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" value="{{ $setting->email ?? '' }}" placeholder="Email Address" class="form-control-custom">
                    </div>
                    <div class="input-icon-group">
                        <i class="fa-solid fa-phone"></i>
                        <input type="text" name="phone" value="{{ $setting->phone ?? '' }}" placeholder="Phone Number" class="form-control-custom">
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media -->
    <div class="gs-card">
    <h3 class="gs-card-title">Social Media Presence</h3>

    <div class="gs-grid-4">

        <div class="input-icon-group">
            <i class="fa-brands fa-facebook-f"></i>
            <input type="url" name="facebook" value="{{ $setting->facebook ?? '' }}" placeholder="Facebook URL" class="form-control-custom">
        </div>

        <div class="input-icon-group">
            <i class="fa-brands fa-x-twitter"></i>
            <input type="url" name="twitter" value="{{ $setting->twitter ?? '' }}" placeholder="Twitter URL" class="form-control-custom">
        </div>

        <div class="input-icon-group">
            <i class="fa-brands fa-instagram"></i>
            <input type="url" name="instagram" value="{{ $setting->instagram ?? '' }}" placeholder="Instagram URL" class="form-control-custom">
        </div>

        <div class="input-icon-group">
            <i class="fa-brands fa-linkedin-in"></i>
            <input type="url" name="linkedin" value="{{ $setting->linkedin ?? '' }}" placeholder="LinkedIn URL" class="form-control-custom">
        </div>

        <div class="input-icon-group">
            <i class="fa-brands fa-tiktok"></i>
            <input type="url" name="tiktok" value="{{ $setting->tiktok ?? '' }}" placeholder="TikTok URL" class="form-control-custom">
        </div>

    </div>
</div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const logoInput = document.querySelector('input[name="logo"]');
    const logoPreview = document.getElementById('logo-preview');
    const logoIcon = document.getElementById('logo-icon');

    const faviconInput = document.querySelector('input[name="favicon"]');
    const faviconPreview = document.getElementById('favicon-preview');
    const faviconIcon = document.getElementById('favicon-icon');

    // Logo preview
    logoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                logoPreview.src = e.target.result;
                logoPreview.classList.remove('hidden');
                logoIcon.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            logoPreview.classList.add('hidden');
            logoIcon.classList.remove('hidden');
        }
    });

    // Favicon preview
    faviconInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                faviconPreview.src = e.target.result;
                faviconPreview.classList.remove('hidden');
                faviconIcon.classList.add('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            faviconPreview.classList.add('hidden');
            faviconIcon.classList.remove('hidden');
        }
    });
});
</script>



@endsection
