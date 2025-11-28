@extends('layouts.public')

@section('content')
    <div align="center">
        <h1 class="mt-6 mb-2 text-xl font-medium">Welcome to VeracityHub</h1>
        <p class="mb-6 text-[13px] leading-[20px] text-[#706f6c] dark:text-[#A1A09A]">
            Your platform for secure, verified communication and API services.
        </p>

        <a href="{{ url('/v2/docs/phone-verify') }}" class="inline-block px-5 py-2 bg-[#1b1b18] hover:bg-black border border-black  rounded dark:bg-[#eeeeec] dark:border-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white dark:hover:border-white">
            API Documentation
        </a>
    </div>
@endsection
