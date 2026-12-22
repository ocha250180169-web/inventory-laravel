@props(['name', 'label', 'value' => null, 'required' => false])

<div class="field {{ $errors->has($name) ? 'has-error' : '' }}">
    <label for="{{ $name }}">{{ $label }} @if ($required)<span class="req">*</span>@endif</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="3" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @error($name)<small class="error">{{ $message }}</small>@enderror
</div>
