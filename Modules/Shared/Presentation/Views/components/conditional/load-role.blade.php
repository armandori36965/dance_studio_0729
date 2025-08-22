@if (auth()->check() && auth()->user()->hasRole($role))
    @include($component)
@endif
