<div class="alert {{ $cssClass() }}" role="alert">
    @if ($message)
        {{ $message }}
    @else
        {{ $slot }}
    @endif
</div>