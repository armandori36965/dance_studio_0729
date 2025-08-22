@if (auth()->check() && auth()->user()->hasAnyPermission($permissions))
    {{ $slot }}
@endif
