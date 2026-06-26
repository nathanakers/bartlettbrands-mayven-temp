@layout('layouts/master')
@section('content')

<div class="container events">
    <div class="head">
        @if(option('404.title'))
            <h1>{{ option('404.title') }}</h1>
        @endif
        @if(option('404.subtitle'))
            <h2>{{ option('404.subtitle') }}</h2>
        @endif
        @if(option('404.content'))
            {{ option('404.content') }}
        @endif
    </div>
</div>
@endsection
