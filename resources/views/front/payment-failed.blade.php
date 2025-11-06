@extends('front.layouts.app')
@section('content')

<main class="main-content">

    <div class="container text-center mt-5">
    <div class="alert alert-danger p-4 rounded">
        <h2 class="mb-3">❌ Payment Failed</h2>
        <p>Unfortunately, your payment could not be processed.</p>

        @if(session('error'))
            <div class="alert alert-warning mt-3">
                <strong>Error:</strong> {{ session('error') }}
            </div>
        @endif

        <a href="{{ url('/') }}" class="btn btn-primary mt-4">Back to Home</a>
    </div>
</div>


</main>

@endsection
