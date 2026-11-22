@props(['class' => ''])

<form method="POST" action="{{ route('logout') }}" class="{{ $class }}">
    @csrf
    {{ $slot }}
</form>
