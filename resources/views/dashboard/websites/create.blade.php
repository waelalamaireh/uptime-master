@extends('layouts.app')
@section('title', __('New website'))

@section('content')
    @foreach ($errors->all() as $error)
        <x-alert theme="danger" title="{{__('create website')}}" message="{{ $error }}"></x-alert>
    @endforeach

    <main class="w-full flex-grow p-6">
        <x-header icon="globe" title="{{__('New website')}}"></x-header>

        <div class="flex flex-wrap justify-center">
            <div class="w-full lg:w-1/2 mt-6 pl-0 lg:pl-2">
                <p class="text-xl pb-6 flex items-center">
                    <i class="fas fa-globe ml-3"></i> {{__('website details')}}
                </p>
                <div class="leading-loose">
                    <form class="p-10 bg-white rounded shadow-xl" action="{{route('website.store')}}" method="post">
                        @csrf
                        <div>
                            <x-text-input label="{{__('website name')}}"
                                          name="name" type="text" required>
                                @error('name')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>

                        <div class="mt-6">
                            <x-text-input label="{{__('website url')}}"
                                          name="url" type="text" required helper="الصيغة: https://www.example.com">
                                @error('url')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div class="mt-3">
                            <label class="block uppercase tracking-wide text-gray-700 text-sm font-bold mb-2">
                                {{__('notes')}}
                            </label>
                            <textarea class="focus:outline-none p-2 m-1 w-full bg-gray-100 border border-gray-300 rounded" name="notes">{{old('notes')}}</textarea>
                            <p class="text-gray-600 text-sm italic">{{__('general notes and details about the website (optional)')}}</p>
                        </div>
                        <div class="mt-6">
                            <label for="users" class="block uppercase tracking-wide text-gray-700 text-sm font-bold mb-2">
                                {{__('notified users')}}
                            </label>

                            <select id="users" name="users_ids[]" multiple class="choices block appearance-none w-full bg-white border border-gray-400
                            hover:border-gray-500 px-4 py-2 pr-8 rounded shadow leading-tight focus:outline-none focus:shadow-outline">
                                <option disabled>{{__("choose users")}}</option>
                                @foreach (\App\Models\User::all() as $user)
                                    <option value="{{$user->id}}">{{$user->name}}</option>
                                @endforeach
                            </select>
                            <p class="text-gray-600 text-sm italic">{{__('users who receive notifications for this website')}}</p>
                        </div>
                        <div class="w-full m-4 inline-flex justify-between">
                            <div class="toggle flex items-center color">
                                <label class="inline-flex tracking-wide text-gray-700 text-sm font-bold mx-2 my-3">
                                    {{__('enable website check')}}
                                </label>
                                <input name="check_enabled" id="check_enabled" class="toggle-checkbox hidden" type="checkbox">
                                <label for="check_enabled" class="toggle-label inline-flex cursor-pointer w-12 h-6 rounded-full transition-color duration-150 ease-out"></label>
                            </div>

                            <div class="toggle flex items-center color">
                                <label class="inline-flex tracking-wide text-gray-700 text-sm font-bold mx-2 my-3">
                                    {{__('notify when fail')}}
                                </label>
                                <input name="notify_when_fail" id="notify_when_fail" class="toggle-checkbox hidden" type="checkbox">
                                <label for="notify_when_fail" class="toggle-label inline-flex cursor-pointer w-12 h-6 rounded-full transition-color duration-150 ease-out"></label>
                            </div>
                        </div>

                        <div class="mt-6">
                            <button class="btn btn-primary">{{__('add website')}}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

@endsection
