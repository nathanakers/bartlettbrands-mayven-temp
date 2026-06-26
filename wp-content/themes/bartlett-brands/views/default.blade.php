@layout('layouts/master')
@section('content')
@while(have_posts())
<?php the_post(); ?>
<div class="container">
    <div class="studio">
        <h1>{{ the_title() }}</h1>
    </div>
    <section>
        {{ the_content() }}
    </section>
</div>
@endwhile
@endsection
