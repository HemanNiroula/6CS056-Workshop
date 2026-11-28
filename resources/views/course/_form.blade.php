@props(['course'])

<x-form-input name="name" label="Course name" :value="$course->name" maxlength="255" required />
<x-form-textarea name="description" label="Description" :value="$course->description" />
<x-form-input name="duration" label="Duration in weeks" type="number"
              :value="$course->duration" min="1" required />
<x-form-input name="fee" label="Fee" type="number" :value="$course->fee"
              min="0" max="99999999.99" step="0.01" required />

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty"
            class="form-control{{ $errors->has('difficulty') ? ' is-invalid' : '' }}" required>
        <option value="">Select difficulty</option>
        @foreach(['Easy', 'Medium', 'Hard'] as $difficulty)
            <option value="{{ $difficulty }}"
                    @selected(old('difficulty', $course->difficulty) === $difficulty)>
                {{ $difficulty }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="validation-error">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">
    <label class="checkbox-label" for="is_active">
        <input id="is_active" type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $course->is_active ?? true))>
        Active
    </label>
    @error('is_active')
        <p class="validation-error">{{ $message }}</p>
    @enderror
</div>
