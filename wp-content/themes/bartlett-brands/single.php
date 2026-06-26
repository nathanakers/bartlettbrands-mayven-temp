@if(get_field('external_post'))
<?php
$url = get_field('url');
header("Location: {$url}");
?>
@else
@include('views/single-news')
@endif