{{-- A labelled text field that keeps what was typed and shows its own error. --}}
@props(['name', 'label', 'type' => 'text', 'hint' => null, 'value' => null, 'bag' => 'default'])
@php($error = $errors->getBag($bag)->first($name))
<div class="text-field">
    <label for="{{ $name }}">{{ $label }}</label>
    @if ($hint)<small id="{{ $name }}-hint">{{ $hint }}</small>@endif
    @if ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" {{ $attributes }}>{{ old($name, $value) }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'password')value="{{ old($name, $value) }}"@endif @if ($error)aria-invalid="true"@endif aria-describedby="{{ $error ? "$name-error" : ($hint ? "$name-hint" : '') }}" {{ $attributes }}>
    @endif
    @if ($error)<p class="field-error" id="{{ $name }}-error">{{ $error }}</p>@endif
</div>
