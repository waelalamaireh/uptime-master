<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{__('Login')}}</title>
        <link href="{{ mix('css/app.css') }}" rel="stylesheet">
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.3.1/css/all.css">

    </head>
</head>

<style>
</style>
<body class="bg-gray-100 antialiased">
<div class="flex flex-col items-center my-20 justify-center">
    <h1 class="text-gray-700 text-5xl my-8">
        <i class="fas fa-heartbeat"></i>
        {{ config('app.name', 'Laravel') }}
    </h1>

    <div class="container mx-auto flex flex-wrap justify-center">
        <div class="flex flex-col w-2/3 lg:w-1/3 break-words bg-white rounded shadow-md">

            <div class="font-semibold bg-gray-200 text-gray-700 py-3 px-6 mb-0">
                {{ __('Login') }}
            </div>

            <form class="w-full p-6" method="POST" action="{{ route('login') }}">
                @csrf

                <div class="flex flex-wrap">
                    <x-text-input label="{{ __('E-Mail Address') }}"
                                  name="email" type="text" required value="{{ old('email') }}">
                        @error('email')
                        {{ $message }}
                        @enderror
                    </x-text-input>
                </div>

                <div class="flex flex-wrap">
                    <x-text-input label="{{ __('Password') }}"
                                  name="password" type="password" required value="{{ old('password') }}">
                        @error('password')
                        {{ $message }}
                        @enderror
                    </x-text-input>
                </div>

                <div class="flex mb-6">
                    <label class="inline-flex items-center cursor-pointer">
                        <input
                            id="customCheckLogin"
                            type="checkbox"
                            class="form-checkbox text-gray-800 ml-1 w-5 h-5 transition duration-300 ease-in-out"/>
                        <span class="ml-2 text-sm font-semibold text-gray-700">
                        {{ __('Remember Me') }}
                        </span>
                    </label>
                </div>

                <div class="flex flex-wrap items-center">
                    <button type="submit" class="btn btn-primary">
                        {{ __('Login') }}
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>




@section('content')

@endsection
