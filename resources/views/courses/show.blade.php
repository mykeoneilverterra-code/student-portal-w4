<x-layout title="{{ $code }} — Student Portal">

    <h1>{{ $code }}</h1>

    <h2>{{ $title }}</h2>

    <p>{{ $units }} units</p>

    <a href="{{ route('courses.index') }}">
        Back to Courses
    </a>

</x-layout>