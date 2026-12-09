@extends('partials.layout')
@section('content')
    <div class="container mx-auto space-y-6 my-4">
        <h2 class="text-2xl font-semibold">{{ __('Profile') }}</h2>

        <div class="card bg-base-300 shadow-sm">
            <div class="card-body max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="card bg-base-300 shadow-sm">
            <div class="card-body max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="card bg-base-300 shadow-sm">
            <div class="card-body max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
@endsection
