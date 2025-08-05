<!doctype html>
<html lang="en" dir="rtl">
<head>
    @include('layouts.head')
    @section('title', config('app.name'))
</head>
<body>
<div class="bg-white min-h-screen flex">
    <aside class="relative flex-initial w-1/6 bg-blue-600 hidden sm:block shadow-xl">
        @include('layouts.components.side-bar')
    </aside>
    <div class="flex-grow flex flex-col">
        @include('layouts.components.header')
        <div class="w-full flex-col">
            <div class="min-h-screen">
                @yield('content')
            </div>
            @include('layouts.components.footer')
        </div>
    </div>
</div>
</body>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')

</html>
