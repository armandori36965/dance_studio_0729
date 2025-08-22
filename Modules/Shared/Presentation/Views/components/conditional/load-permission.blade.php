@if (auth()->check() && auth()->user()->can($permission))
    @include($component)
@endif
