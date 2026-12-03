<x-layouts.app :title="$course->name">
    <h1>{{ $course->name }}</h1>
    <table>
        <tr><th>ID</th><td>{{ $course->id }}</td></tr>
        <tr><th>Name</th><td>{{ $course->name }}</td></tr>
        <tr><th>Code</th><td>{{ $course->code }}</td></tr>
        <tr><th>Description</th><td>{{ $course->description ?? '—' }}</td></tr>
        <tr><th>Credits</th><td>{{ $course->credits }}</td></tr>
    </table>
    <br>
    <a href="{{ route('courses.edit', $course) }}" class="btn">Edit</a>
    <a href="{{ route('courses.index') }}" class="btn">Back</a>
</x-layouts.app>