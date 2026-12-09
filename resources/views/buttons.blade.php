@extends('partials.layout')
@section('content')
    <button class="border-2 text-white bg-blue-400">Hello</button>
    <div class="inline-flex mt-6">
        <button
            class="rounded-s-sm border border-gray-200 px-3 py-2 font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900 focus:z-10 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white focus:outline-none disabled:pointer-events-auto disabled:opacity-50">
            View
        </button>

        <button
            class="-ms-px border border-gray-200 px-3 py-2 font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900 focus:z-10 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white focus:outline-none disabled:pointer-events-auto disabled:opacity-50">
            Edit
        </button>

        <button
            class="-ms-px rounded-e-sm border border-gray-200 px-3 py-2 font-medium text-gray-700 transition-colors hover:bg-gray-50 hover:text-gray-900 focus:z-10 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-white focus:outline-none disabled:pointer-events-auto disabled:opacity-50">
            Delete
        </button>
    </div>

    <button class="btn btn-primary">Click me!</button>

    {{-- Bootstrap .btn.btn-primary tehtud ainult Tailwindi klassidega --}}
    <button type="button"
        class="inline-block rounded-md border border-[#0d6efd] bg-[#0d6efd] px-3 py-1.5 text-center align-middle text-base leading-normal font-normal text-white select-none cursor-pointer transition-colors duration-150 ease-in-out hover:border-[#0a58ca] hover:bg-[#0b5ed7] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#3184fd]/50 active:border-[#0a53be] active:bg-[#0a58ca] disabled:pointer-events-none disabled:opacity-65">
        Bootstrap primary
    </button>
@endsection
