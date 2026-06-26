@if( ! is_404() )

@include('views/home')

@else

@include('views/404')

@endif