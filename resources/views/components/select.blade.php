@props(['name', 'label', 'required' => false, 'hint' => null])

<div class="field {{ $errors->has($name) ? 'has-error' : '' }}">
    <label for="{{ $name }}">{{ $label }} @if ($required)<span class="req">*</span>@endif</label>
    <select id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
        {{ $slot }}
    </select>
    @if ($hint)<small class="hint">{{ $hint }}</small>@endif
    @error($name)<small class="error">{{ $message }}</small>@enderror
</div>
