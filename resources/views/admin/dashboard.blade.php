@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12 text-center py-5">
        <h3>Redirecting to new dashboard...</h3>
        <p>If you are not redirected automatically, <a href="{{ route('admin.dashboard') }}">click here</a>.</p>
    </div>
</div>

<script>
    // Redirect to the new dashboard
    setTimeout(function() {
        window.location.href = "{{ route('admin.dashboard') }}";
    }, 2000);
</script>
@endsection
