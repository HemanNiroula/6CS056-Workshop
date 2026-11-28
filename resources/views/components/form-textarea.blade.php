@props(['name', 'label', 'value' => null])

<div class="form-group">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}"
              {{ $attributes->merge([
                  'class' => 'form-control'.($errors->has($name) ? ' is-invalid' : ''),
                  'aria-invalid' => $errors->has($name) ? 'true' : 'false',
              ]) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="validation-error">{{ $message }}</p>
    @enderror
</div>
