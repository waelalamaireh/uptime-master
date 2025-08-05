<div class="p-10">
    <a href="{{route('dashboard.index')}}" class="text-gray-200 text-2xl font-semibold uppercase hover:text-white">
        <i class="fas fa-heartbeat"></i>
        {{config('app.name')}}</a>
</div>
<nav class="text-white text-base font-semibold pt-3">
    <div>
        <a href="{{route('dashboard.index')}}"
           class="flex items-center text-white p-5 hover:bg-blue-800 {{Request::is('dashboard') ? 'bg-blue-700' : 'opacity-75'}} ">
            <i class="fas fa-chart-bar ml-2"></i>
            {{__('Dashboard')}}
        </a>
        <a href="{{route('website.index')}}"
           class="flex items-center text-white p-5 hover:bg-blue-800 {{  Request::is('dashboard/website') || Request::is('dashboard/website/*') ? 'bg-blue-700' : 'opacity-75'}}  ">
            <i class="fas fa-globe ml-2"></i>
            {{__('websites management')}}
        </a>
        @if (auth()->user()->is_super_admin)
            <a href="{{route('user.index')}}"
               class="flex items-center text-white p-5 hover:bg-blue-800 {{ Request::is('dashboard/user') || Request::is('dashboard/user/*') ? 'bg-blue-700' : 'opacity-75'}}  ">
                <i class="fas fa-users ml-2"></i>
                {{__('users management')}}
            </a>
        @endif
    </div>
    <div class="mt-20">
        <a href="{{route('website.create')}}"
           class="btn btn-outline-primary block my-5 w-4/5 text-lg px-5 py-3 mx-auto truncate bg-white border-b-4 border-blue-300 hover:border-blue-100">
            <i class="fas fa-plus ml-2"></i>
            {{__('New website')}}
        </a>
    </div>
</nav>

