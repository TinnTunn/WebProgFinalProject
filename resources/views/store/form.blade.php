<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="store_name" class="form-label">{{ __('messages.store_name') }}</label>
        <input type="text" name="store_name" id="store_name" value="{{ old('store_name', $store->name ?? '') }}"
            class="form-control @error('store_name') is-invalid @enderror">
        @error('store_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="store_owner" class="form-label">{{ __('messages.seller') }}</label>
        <select name="store_owner" id="store_owner" class="form-select @error('store_owner') is-invalid @enderror">
            <option value="">-- {{ __('messages.choose') }} --</option>
            @foreach ($sellers as $s)
                <option value="{{ $s->id }}" {{ old('store_owner', $store->user_id ?? '') == $s->id ? 'selected' : '' }}>{{ $s->name }} ({{ $s->email }})</option>
            @endforeach
        </select>
        @error('store_owner') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-8">
        <label for="store_address" class="form-label">{{ __('messages.address') }}</label>
        <input type="text" name="store_address" id="store_address" value="{{ old('store_address', $store->address ?? '') }}"
            class="form-control @error('store_address') is-invalid @enderror">
        @error('store_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="store_area" class="form-label">{{ __('messages.area') }}</label>
        <input type="text" name="store_area" id="store_area" value="{{ old('store_area', $store->area ?? '') }}" placeholder="{{ __('messages.area_placeholder') }}"
            class="form-control @error('store_area') is-invalid @enderror">
        @error('store_area') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-6 col-md-4">
        <label for="store_latitude" class="form-label">Latitude</label>
        <input type="text" name="store_latitude" id="store_latitude" value="{{ old('store_latitude', $store->latitude ?? '') }}" placeholder="-6.2000000"
            class="form-control @error('store_latitude') is-invalid @enderror">
        @error('store_latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-6 col-md-4">
        <label for="store_longitude" class="form-label">Longitude</label>
        <input type="text" name="store_longitude" id="store_longitude" value="{{ old('store_longitude', $store->longitude ?? '') }}" placeholder="106.7800000"
            class="form-control @error('store_longitude') is-invalid @enderror">
        @error('store_longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-4 d-flex align-items-end">
        <button type="button" id="btnStoreLocation" class="btn btn-outline-secondary w-100">{{ __('messages.use_location') }}</button>
    </div>
    <div class="col-12">
        <p class="small text-muted mb-0">{{ __('messages.coordinates_hint') }}</p>
    </div>

    <div class="col-12 col-md-6">
        <label for="store_phone" class="form-label">{{ __('messages.phone') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
        <input type="text" name="store_phone" id="store_phone" value="{{ old('store_phone', $store->phone ?? '') }}" inputmode="numeric"
            class="form-control @error('store_phone') is-invalid @enderror">
        @error('store_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="store_logo" class="form-label">{{ __('messages.logo') }} <span class="text-muted small">({{ __('messages.logo_hint') }})</span></label>
        <div class="photo-frame square mb-2" id="store_logo_preview">
            @if ($store && $store->logo)
                <div class="photo-bg" style="background-image: url('{{ $store->logoUrl() }}')"></div>
                <img src="{{ $store->logoUrl() }}" alt="{{ $store->name }}">
            @else
                {{ __('messages.no_photo') }}
            @endif
        </div>
        <input type="file" name="store_logo" id="store_logo" accept=".jpg,.jpeg,.png" data-preview="store_logo_preview"
            class="form-control @error('store_logo') is-invalid @enderror">
        @error('store_logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-12">
        <label for="store_description" class="form-label">{{ __('messages.description') }} <span class="text-muted small">({{ __('messages.optional') }})</span></label>
        <textarea name="store_description" id="store_description" rows="2"
            class="form-control @error('store_description') is-invalid @enderror">{{ old('store_description', $store->description ?? '') }}</textarea>
        @error('store_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('btnStoreLocation').addEventListener('click', function () {
        if (!navigator.geolocation) {
            return;
        }
        navigator.geolocation.getCurrentPosition(function (pos) {
            document.getElementById('store_latitude').value = pos.coords.latitude.toFixed(7);
            document.getElementById('store_longitude').value = pos.coords.longitude.toFixed(7);
        });
    });
</script>
@endpush
