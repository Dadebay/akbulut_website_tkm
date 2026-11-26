@props(['name', 'label' => null, 'current' => null, 'required' => false, 'hint' => 'JPG, PNG — max 5MB'])

<div class="form-group">
    @if($label)
        <label>{{ $label }}</label>
    @endif
    <label class="image-upload-box {{ $current ? 'has-preview' : '' }}" data-image-upload>
        <input type="file" name="{{ $name }}" accept="image/*" {{ $required ? 'required' : '' }}>
        <img src="{{ $current }}" class="upload-preview" alt="">
        <div class="upload-placeholder">
            <div class="upload-icon"><i class="fas fa-cloud-arrow-up"></i></div>
            <div class="upload-text">Surat saýlaň ýa-da şu ýere süýräň</div>
            <div class="upload-hint">{{ $hint }}</div>
        </div>
    </label>
    @error($name)
        <span class="invalid-feedback d-block">{{ $message }}</span>
    @enderror
</div>

@once
    @push('page_scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('[data-image-upload]').forEach(function (box) {
                    var input = box.querySelector('input[type="file"]');
                    var preview = box.querySelector('.upload-preview');

                    function showFile(file) {
                        if (!file) return;
                        var reader = new FileReader();
                        reader.onload = function (e) {
                            preview.src = e.target.result;
                            box.classList.add('has-preview');
                        };
                        reader.readAsDataURL(file);
                    }

                    input.addEventListener('change', function () {
                        showFile(input.files && input.files[0]);
                    });

                    ['dragenter', 'dragover'].forEach(function (evt) {
                        box.addEventListener(evt, function (e) {
                            e.preventDefault();
                            box.classList.add('dragover');
                        });
                    });

                    ['dragleave', 'drop'].forEach(function (evt) {
                        box.addEventListener(evt, function (e) {
                            e.preventDefault();
                            box.classList.remove('dragover');
                        });
                    });

                    box.addEventListener('drop', function (e) {
                        if (e.dataTransfer.files.length) {
                            input.files = e.dataTransfer.files;
                            showFile(e.dataTransfer.files[0]);
                        }
                    });
                });
            });
        </script>
    @endpush
@endonce
