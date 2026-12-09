@extends('partials.layout')
@section('content')
    <div class="container mx-auto">
        <h2 class="text-2xl font-semibold my-4">{{ __('Dashboard') }}</h2>
        <div class="card bg-base-300 shadow-sm">
            <div class="card-body">
                <p>{{ __("You're logged in!") }}</p>
            </div>
        </div>
    </div>
@endsection
