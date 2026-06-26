@layout('layouts/master')
<?php /* Template Name: Jobs */ ?>
@section('content')
    <section class="jobs">
        <div class="container">
            <div class="heading">
               @if(get_field('jobs.title'))
                    <h1>{{ get_field('jobs.title') }}</h1>
               @endif
            </div>
            @if(!empty(get_field('jobs.list')))
                <ul class="jobs-list">
                    @foreach(get_field('jobs.list') as $job)
                        <li>
                            @if(!empty( $job['title'] ))
                                <strong class="job-title">{{ $job['title'] }}</strong>
                            @endif
                            @if(!empty( $job['link']['title'] ))
                                <a href="{{ $job['link']['url'] }}" target="{{ $job['link']['target'] }}" class="detail-link"><span>{{ $job['link']['title'] }}</span></a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="note">
                    @if(get_field('jobs.note'))
                        {{ get_field('jobs.note') }}
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
