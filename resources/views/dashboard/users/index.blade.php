@extends('layouts.app')
@section('title', __('users'))

@section('content')
    @if (session('status'))
        <x-alert theme="success" title="{{__('status')}}" message="{{ session('status') }}"></x-alert>
    @endif
    <main class="w-full flex-grow p-6">
        <x-header icon="globe" title="{{__('users')}}">
            <a href="{{route('user.create')}}" class="btn btn-primary">{{__('create user')}}</a>
        </x-header>
        <div class="bg-white overflow-auto">
            <table class="border-collapse w-full">
                <thead>
                <tr>
                    <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell">{{__('user name')}}</th>
                    <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell">{{__('super admin')}}</th>
                    <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell">{{__('user email')}}</th>
                    <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell">{{__('user mobile')}}</th>
                    <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell"></th>
                </tr>
                </thead>

                <tbody>
                @foreach($users as $user)
                    <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                        <td class="w-full lg:w-auto p-2 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                            <span class="lg:hidden absolute top-0 left-0 bg-blue-200 px-2 py-1 text-xs font-bold uppercase">{{__('user name')}}</span>
                            <span class="text-lg">{{$user->name}}</span>
                        </td>
                        <td class="w-full lg:w-auto p-2 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                            <span class="lg:hidden absolute top-0 left-0 bg-blue-200 px-2 py-1 text-xs font-bold uppercase">{{__('super admin')}}</span>
                            @if($user->is_super_admin)
                                <i class="fas fa-check-circle text-green-500"></i>
                            @else
                                <i class="fas fa-times-circle text-red-500"></i>
                            @endif
                        </td>
                        <td class="w-full lg:w-auto p-2 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                            <span class="lg:hidden absolute top-0 left-0 bg-blue-200 px-2 py-1 text-xs font-bold uppercase">{{__('user email')}}</span>
                            <span class="text-lg">{{$user->email}}</span>
                        </td>
                        <td class="w-full lg:w-auto p-2 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                            <span class="lg:hidden absolute top-0 left-0 bg-blue-200 px-2 py-1 text-xs font-bold uppercase">{{__('user email')}}</span>
                            <span class="text-lg">{{$user->mobile ?? '---------------'}}</span>
                        </td>
                        <td class="w-full lg:w-auto p-2 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                            <a class="btn btn-warning" href="{{ route('user.edit', $user) }}">{{__('edit')}}</a>
                            <form class="inline" action="{{ route('user.destroy', $user) }}" method="post">
                                @csrf
                                @method('delete')
                                <button onclick="if (!confirm('هل أنت متأكد من الحذف؟')) return false" class="btn btn-danger">{{__('delete')}}</button>
                            </form>
                        </td>

                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>
        <div class="p-2 mt-3">
            {{ $users->links() }}
        </div>
    </main>
@endsection
