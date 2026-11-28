<x-layouts.app title="Student Details">
    <h1>Student Details</h1>

    <section class="detail-card">
        <p><strong>ID:</strong> {{ $student->id }}</p>
        <p><strong>Name:</strong> {{ $student->name }}</p>
        <p><strong>Email:</strong> {{ $student->email }}</p>
        <p><strong>Phone:</strong> {{ $student->phone }}</p>
        <p><strong>Address:</strong> {{ $student->address ?: 'Not provided' }}</p>
        <p>
            <strong>Date of Birth:</strong>
            {{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}
        </p>
        <p><strong>Age:</strong> {{ $student->age ?? 'Not provided' }}</p>
    </section>

    <p>
        <a class="button" href="{{ route('students.edit', $student) }}">Edit Student</a>
        <a class="back-link" href="{{ route('students.index') }}">Back to Students</a>
    </p>
</x-layouts.app>
