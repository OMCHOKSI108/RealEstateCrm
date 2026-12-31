<div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('Additional Information') }}</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                @foreach($customFieldDefs as $cfd)
                <div class="col-md-4 mb-3">
                    <label class="form-label {{ $cfd->required ? 'required' : '' }}">{{ __($cfd->name) }}</label>
                    @if($cfd->field_type === 'text')
                        <input type="text" name="custom_fields[{{ $cfd->slug }}]" class="form-control" value="{{ old('custom_fields.' . $cfd->slug, $cfValues[$cfd->slug] ?? '') }}" {{ $cfd->required ? 'required' : '' }}>
                    @elseif($cfd->field_type === 'textarea')
                        <textarea name="custom_fields[{{ $cfd->slug }}]" class="form-control" rows="2" {{ $cfd->required ? 'required' : '' }}>{{ old('custom_fields.' . $cfd->slug, $cfValues[$cfd->slug] ?? '') }}</textarea>
                    @elseif($cfd->field_type === 'number')
                        <input type="number" step="any" name="custom_fields[{{ $cfd->slug }}]" class="form-control" value="{{ old('custom_fields.' . $cfd->slug, $cfValues[$cfd->slug] ?? '') }}" {{ $cfd->required ? 'required' : '' }}>
                    @elseif($cfd->field_type === 'date')
                        <input type="date" name="custom_fields[{{ $cfd->slug }}]" class="form-control" value="{{ old('custom_fields.' . $cfd->slug, $cfValues[$cfd->slug] ?? '') }}" {{ $cfd->required ? 'required' : '' }}>
                    @elseif($cfd->field_type === 'select')
                        <select name="custom_fields[{{ $cfd->slug }}]" class="form-select" {{ $cfd->required ? 'required' : '' }}>
                            <option value="">{{ __('-- Select --') }}</option>
                            @foreach($cfd->options ?? [] as $opt)
                                <option value="{{ $opt }}" {{ old('custom_fields.' . $cfd->slug, $cfValues[$cfd->slug] ?? '') == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    @elseif($cfd->field_type === 'checkbox')
                        <div>
                            <input type="hidden" name="custom_fields[{{ $cfd->slug }}]" value="0">
                            <label class="form-check">
                                <input type="checkbox" name="custom_fields[{{ $cfd->slug }}]" value="1" class="form-check-input" {{ old('custom_fields.' . $cfd->slug, $cfValues[$cfd->slug] ?? '') ? 'checked' : '' }}>
                                <span class="form-check-label">{{ __('Yes') }}</span>
                            </label>
                        </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </div>