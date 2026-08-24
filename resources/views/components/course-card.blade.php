@props([
    'code',
    'title',
    'units' => 3
])

<article {{ $attributes->merge(['class' => 'card']) }}>

    <h2>
        <a href="{{ route('courses.show', $code) }}">
            {{ $code }}
        </a>
    </h2>

    <p>{{ $title }}</p>

    <small>{{ $units }} units</small>

</article>