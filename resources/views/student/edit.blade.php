<x-layouts.app title="Edit Student">
    <h1>Edit Student: {{ $student->name }}</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <x-students.form :student="$student" />

        <button type="submit" class="btn">Update Student</button>
        <a href="{{ route('students.index') }}" class="btn">Back to Students</a>
    </form>
</x-layouts.app>