@props(['name', 'label', 'type' => 'text', 'value' => null])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           {{ $attributes->merge([
               'class' => 'form-control'.($errors->has($name) ? ' is-invalid' : ''),
               'value' => old($name, $value),
               'aria-invalid' => $errors->has($name) ? 'true' : 'false',
           ]) }}>
    @error($name)
        <p class="validation-error">{{ $message }}</p>
    @enderror
</div>
