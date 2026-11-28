<!DOCTYPE html>
<html>
<head>
    <title>Edit Course</title>
</head>
<body>

<h1>Edit Course</h1>

@if($errors->any())
    <div style="color: red;">
        <h3>Please fix the following errors:</h3>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="/courses/{{ $course->id }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $course->name) }}" maxlength="255" required>
    </div>

    <br>

    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
    </div>

    <br>

    <div>
        <label for="duration">Duration (weeks)</label>
        <input type="number" id="duration" name="duration"
               value="{{ old('duration', $course->duration) }}" min="1" required>
    </div>

    <br>

    <div>
        <label for="fee">Fee</label>
        <input type="number" id="fee" name="fee"
               value="{{ old('fee', $course->fee) }}" min="0" max="99999999.99"
               step="0.01" required>
    </div>

    <br>

    <div>
        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty" required>
            <option value="">Select difficulty</option>
            <option value="Easy" @selected(old('difficulty', $course->difficulty) === 'Easy')>Easy</option>
            <option value="Medium" @selected(old('difficulty', $course->difficulty) === 'Medium')>Medium</option>
            <option value="Hard" @selected(old('difficulty', $course->difficulty) === 'Hard')>Hard</option>
        </select>
    </div>

    <br>

    <div>
        <input type="hidden" name="is_active" value="0">
        <label for="is_active">
            <input type="checkbox" id="is_active" name="is_active" value="1"
                   @checked(old('is_active', $course->is_active) == 1)>
            Active
        </label>
    </div>

    <br>

    <button type="submit">Update Course</button>
</form>

<br>

<a href="/courses">Back to Courses</a>

</body>
</html>