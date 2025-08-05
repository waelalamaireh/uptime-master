<header class="w-full flex items-center bg-white shadow hidden sm:flex">
    <div class="w-1/2"></div>
    <div x-data="{ isOpen: false }" class="relative w-1/2 flex justify-end">
        <button @click="isOpen = !isOpen" class="z-10 w-20 h-15 px-10 focus:outline-none">
            <i class="fas fa-user text-gray-800 text-2xl"></i>
        </button>
        <button x-show="isOpen" @click="isOpen = false" class="h-full w-full fixed inset-0"></button>
        <div
            x-transition:enter="transition transform duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition transform duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            x-show="isOpen" class="absolute w-48 bg-white mx-2 rounded overflow-hidden mt-16 border">
            <a href="{{route('user.edit', auth()->user() )}}"
               class="block px-4 py-3 hover:bg-blue-600 hover:text-white cursor-pointer">
                <i class="fas fa-user-edit ml-2"></i>
                {{__('Edit Account')}}
            </a>
            <hr>
            <form action="{{route('logout')}}" method="post">
                @csrf
                <a class="block px-4 py-3 hover:bg-red-600 hover:text-white cursor-pointer"
                   onclick="event.preventDefault(); this.parentElement.submit()">
                    <i class="fas fa-sign-out-alt ml-2"></i>
                    {{__('Logout')}}
                </a>
            </form>
        </div>
    </div>
</header>


<header x-data="{ isOpen: false }" class="w-full bg-blue-600 sm:hidden">
    <div class="flex items-center justify-between p-3">
        <a href="{{route('dashboard.index')}}" class="text-white text-3xl font-semibold uppercase hover:text-gray-300">{{__('Dashboard')}}</a>
        <button @click="isOpen = !isOpen" class="text-white text-3xl focus:outline-none">
            <i x-show="!isOpen" class="fas fa-bars"></i>
            <i x-show="isOpen" class="fas fa-times"></i>
        </button>
    </div>

    <!-- Dropdown Nav -->
    <nav :class="isOpen ? 'flex': 'hidden'" class="flex flex-col py-4">
        <a href="{{route('dashboard.index')}}" class="flex items-center {{Request::is('dashboard') || Request::is('dashboard/*') ? 'bg-blue-600' : ''}} text-white p-3">
            <i class="fas fa-chart-bar ml-2"></i>
            {{__('Dashboard')}}
        </a>
        <a href="{{route('website.index')}}" class="flex items-center {{Request::is('website') || Request::is('website/*') ? 'bg-blue-600' : ''}} text-white p-3">
            <i class="fas fa-globe ml-2"></i>
            {{__('show websites')}}
        </a>

        <hr>
        <a href="#" class="flex items-center text-white p-3">
            <i class="fas fa-user ml-2"></i>
            {{__('Account')}}
        </a>
        <form action="{{route('logout')}}" method="post">
            @csrf
            <a class="flex items-center text-white p-3"
               onclick="event.preventDefault(); this.parentElement.submit()">
                <i class="fas fa-sign-out-alt ml-2"></i>
                {{__('Logout')}}
            </a>
        </form>

    </nav>
</header>

