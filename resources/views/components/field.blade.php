@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null, 'readonly' => false])

<div class="field {{ $errors->has($name) ? 'has-error' : '' }}">
    <label for="{{ $name }}">{{ $label }} @if ($required)<span class="req">*</span>@endif</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ old($name, $value) }}" @if ($readonly) readonly @endif {{ $attributes }}>
    @if ($hint)<small class="hint">{{ $hint }}</small>@endif
    @error($name)<small class="error">{{ $message }}</small>@enderror
</div>
