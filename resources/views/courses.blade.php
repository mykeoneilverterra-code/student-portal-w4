<x-layout title="Courses — Student Portal">

    <h1>Courses</h1>

    <ul>
        @forelse ($courses as $course)
            <li>
                {{ $course['code'] }}
                -
                {{ $course['title'] }}
                -
                {{ $course['units'] }} units
            </li>
        @empty
            <li>No courses available.</li>
        @endforelse
    </ul>

</x-layout>