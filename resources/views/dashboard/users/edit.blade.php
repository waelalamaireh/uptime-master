@extends('layouts.app')
@section('title', __('edit user'))

@section('content')
    <main class="w-full flex-grow p-6">
        <x-header icon="user-edit" title="{{__('edit user')}}"></x-header>

        <div class="flex flex-wrap justify-center">
            <div class="w-full lg:w-1/2 mt-6 pl-0 lg:pl-2">
                <p class="text-xl pb-6 text-gray-700 flex items-center">
                    <i class="fas fa-user ml-3"></i> {{__('user details')}}
                </p>
                <div class="leading-loose">
                    <form class="p-10 bg-white rounded shadow-xl" action="{{route('user.update', $user)}}" method="post">
                        @csrf
                        @method('put')
                        <div>
                            <x-text-input label="{{__('user name')}}"
                                          name="name" type="text" value="{{$user->name}}" required>
                                @error('name')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div>
                            <x-text-input label="{{__('Password')}}"
                                          name="password" helper="اترك هذه الخانة فارغة إذا لم ترد تغيير كلمة المرور">
                                @error('password')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>

                        <div class="mt-6">
                            <x-text-input label="{{__('user email')}}"
                                          name="email" value="{{$user->email}}" type="text" required>
                                @error('email')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div class="mt-6">
                            <x-text-input label="{{__('user mobile')}}"
                                          name="mobile" type="text" value="{{$user->mobile}}" helper="{{__('optional')}}">
                                @error('mobile')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div class="mt-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input
                                    id="customCheckLogin"
                                    type="checkbox" name="notify_by_email" {{$user->notify_by_email ? 'checked' : ''}}
                                    class="form-checkbox text-gray-800 ml-1 w-5 h-5 transition duration-300 ease-in-out"/>
                                <span class="ml-2 text-sm font-semibold text-gray-700">{{__('notify by email')}}</span>
                            </label>
                            @error('notify_by_email')
                            <p class="text-red-500 text-xs italic mt-1">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                        <div class="mt-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input
                                    id="customCheckLogin"
                                    type="checkbox" name="notify_by_mobile" {{$user->notify_by_mobile ? 'checked' : ''}}
                                    class="form-checkbox text-gray-800 ml-1 w-5 h-5 transition duration-300 ease-in-out"/>
                                <span class="ml-2 text-sm font-semibold text-gray-700">{{__('notify by mobile')}}</span>
                            </label>
                            @error('notify_by_mobile')
                            <p class="text-red-500 text-xs italic mt-1">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                        <div class="mt-6">
                            <label class="inline-flex items-center cursor-pointer">
                                <input
                                    id="customCheckLogin"
                                    type="checkbox" name="is_super_admin" {{$user->is_super_admin ? 'checked' : ''}}
                                    class="form-checkbox text-gray-800 ml-1 w-5 h-5 transition duration-300 ease-in-out"/>
                                <span class="ml-2 text-sm font-semibold text-gray-700">{{__('make super admin')}}</span>
                            </label>
                            @error('is_super_admin')
                            <p class="text-red-500 text-xs italic mt-1">
                                {{ $message }}
                            </p>
                            @enderror
                        </div>
                        <div class="mt-6">
                            <button class="btn btn-primary">{{__('edit')}}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

@endsection
