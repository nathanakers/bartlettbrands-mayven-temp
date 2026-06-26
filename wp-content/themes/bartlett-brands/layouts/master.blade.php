<!DOCTYPE html>
<html lang="en">

@include('partials/head')

<body class="{{ isset($class) ? $class : false }}">
	<div id="wrapper" {{ 'project' == get_post_type() ? 'class="header-transparent"' : '' }}>
	    @include('partials/header')

	    @yield('content')

	    @include('partials/footer')
	</div>
    {{ wp_footer() }}
</body>
</html>
