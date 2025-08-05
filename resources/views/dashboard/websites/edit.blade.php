@extends('layouts.app')
@section('title', __('edit website'))


@section('content')
    @foreach ($errors->all() as $error)
        <x-alert theme="success" title="{{__('edit website')}}" message="{{ $error }}"></x-alert>
    @endforeach

    <main class="w-full flex-grow p-6">
        <x-header icon="globe" title="{{__('edit website')}}"></x-header>

        <div class="flex flex-wrap justify-center">
            <div class="w-full lg:w-1/2 mt-6 pl-0 lg:pl-2">
                <p class="text-xl pb-6 flex items-center">
                    <i class="fas fa-globe ml-3"></i> {{__('website details')}}
                </p>
                <div class="leading-loose">
                    <form class="p-10 bg-white rounded shadow-xl" action="{{route('website.update', $website->id)}}" method="post">
                        @csrf
                        @method('put')
                        <div class="w-full px-3">
                            <x-text-input label="{{__('website name')}}"
                                          name="name" type="text" required value="{{$website->name}}">
                                @error('name')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div class="w-full px-3">
                            <x-text-input label="{{__('website url')}}"
                                          name="url" type="text" required
                                          value="{{$website->url}}" helper="الصيغة: https://example.com">
                                @error('url')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div class="w-full px-3">
                            <label class="block uppercase tracking-wide text-gray-700 text-sm font-bold mb-2">
                                {{__('notes')}}
                            </label>
                            <textarea class="focus:outline-none p-2 m-1 w-full bg-gray-100 border border-gray-300" name="notes">{{$website->notes}}</textarea>
                            <p class="text-gray-600 text-sm italic">{{__('general notes and details about the website (optional)')}}</p>
                        </div>
                        <div class="w-full px-3">
                            <div class="w-full my-6">
                                <label for="users" class="block uppercase tracking-wide text-gray-700 text-sm font-bold mb-2">
                                    {{__('notified users')}}
                                </label>

                                <select
                                    id="users" multiple name="users_ids[]"
                                    class="choices block appearance-none w-full bg-white border border-gray-400 hover:border-gray-500
                            px-4 py-2 pr-8 rounded shadow leading-tight focus:outline-none focus:shadow-outline"
                                    placeholder="{{__("choose users")}}">
                                    @foreach (\App\Models\User::all() as $user)
                                        <option value="{{$user->id}}" {{$websiteUsers->contains($user) ? 'selected' : ''}}>{{$user->name}}</option>
                                    @endforeach
                                </select>
                                <p class="text-gray-600 text-sm italic">{{__('users who receive notifications for this website')}}</p>
                            </div>
                        </div>
                        <hr class="my-6">
                        <div class="w-full px-3 inline-flex justify-between">
                            <div class="toggle flex items-center color">
                                <label class="inline-flex tracking-wide text-gray-700 text-sm font-bold mx-2 my-3">
                                    {{__('enable website check')}}
                                </label>
                                <input name="check_enabled" id="check_enabled" {{$website->check_enabled ? 'checked': ''}} class="toggle-checkbox hidden" type="checkbox">
                                <label for="check_enabled" class="toggle-label inline-flex cursor-pointer w-12 h-6 rounded-full transition-color duration-150 ease-out"></label>
                            </div>
                            <div class="toggle flex items-center color">
                                <label class="inline-flex tracking-wide text-gray-700 text-sm font-bold mx-2 my-3">
                                    {{__('enable cert website check')}}
                                </label>
                                <input name="cert_check_enabled" id="cert_check_enabled" {{$website->cert_check_enabled ? 'checked': ''}} class="toggle-checkbox hidden" type="checkbox">
                                <label for="cert_check_enabled" class="toggle-label inline-flex cursor-pointer w-12 h-6 rounded-full transition-color duration-150 ease-out"></label>
                            </div>
                            <div class="toggle flex items-center color">
                                <label class="inline-flex tracking-wide text-gray-700 text-sm font-bold mx-2 my-3">
                                    {{__('notify when fail')}}
                                </label>
                                <input name="notify_when_fail" id="notify_when_fail" {{$website->notify_when_fail ? 'checked': ''}} class="toggle-checkbox hidden" type="checkbox">
                                <label for="notify_when_fail" class="toggle-label inline-flex cursor-pointer w-12 h-6 rounded-full transition-color duration-150 ease-out"></label>
                            </div>
                        </div>
                        <hr class="my-6">
                        <div class="w-full px-3">
                            <x-text-input label="{{__('number of failures before notify')}}"
                                          name="number_of_failures_before_notify"
                                          pattern="[0-9]*" placeholder="مثال: 5"
                                          value="{{$website->number_of_failures_before_notify}}">
                                @error('url')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div class="w-full px-3">
                            <x-text-input label="{{__('number of failures before resending notification again')}}"
                                          name="resend_notification_after_tries"
                                          value="{{$website->resend_notification_after_tries}}"
                                          pattern="[0-9]*" placeholder="مثال: 5"
                                          helper="إذا تم إرسال تنبيه حدوث فشل. كم مرة ينبغي أن يفشل الفحص قبل إرسال رسالة أخرى؟ اختر 0 إذا أردت إرسال رسالة تنبيه لكل فشل">
                                @error('url')
                                {{ $message }}
                                @enderror
                            </x-text-input>
                        </div>
                        <div class="m-6">
                            <form action="{{route('website.update', $website->id)}}" method="post">
                                @csrf
                                @method('put')
                                <button type="submit" class="btn btn-primary">
                                    {{__('save')}}
                                </button>

                            </form>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </main>
@endsection
