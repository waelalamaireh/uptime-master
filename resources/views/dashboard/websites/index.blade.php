@extends('layouts.app')
@section('title', __('show websites'))


@section('content')
    @if (session('status'))
        <x-alert theme="success" message="{{ session('status') }}"></x-alert>
    @endif
    <main class="w-full flex-grow p-6">
        <x-header icon="globe" title="{{__('websites')}}"></x-header>
        @if ($websites->isEmpty())
            <x-alert theme="danger" message="{{__('no websites')}}"></x-alert>
        @else
            <div class="bg-white overflow-auto">
                <table class="border-collapse w-full">
                    <thead>
                    <tr>
                        <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell">{{__('website name')}}</th>
                        <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell">{{__('website status')}}</th>
                        <th class="p-2 font-bold uppercase bg-gray-100 text-gray-600 border border-gray-300 hidden lg:table-cell"></th>
                    </tr>
                    </thead>

                    <tbody>
                    @foreach($websites as $website)
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-6 lg:mb-0">
                            <td class="w-full lg:w-auto p-2 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="lg:hidden absolute top-0 right-0 bg-blue-200 px-2 py-1 text-xs font-bold uppercase">{{__('website name')}}</span>
                                <a class="no-underline hover:underline text-blue-500 text-lg" href="{{$website->url}}">{{$website->name}}</a>
                            </td>
                            <td class="w-full lg:w-auto p-2 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="lg:hidden absolute top-0 right-0 bg-blue-200 px-2 py-1 text-xs font-bold uppercase">{{__('website status')}}</span>
                                @if($website->status === 'not yet checked')
                                    <span class="font-bold">{{__('not checked')}}</span>
                                    <i class="fas fa-question-circle text-gray-500"></i>
                                @elseif($website->status === 'up')
                                    <span class="font-bold">{{__('up')}}</span>
                                    <i class="fas fa-check-circle text-green-500"></i>
                                @else
                                    <span class="font-bold">{{__('down')}}</span>
                                    <i class="fas fa-times-circle text-red-500"></i>
                                @endif
                            </td>
                            <td class="w-full lg:w-auto p-2 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <a class="btn btn-primary" href="{{ route('website.show', $website) }}">{{__('details')}}</a>
                                <a class="btn btn-warning" href="{{ route('website.edit', $website) }}">{{__('edit')}}</a>
                                <form class="inline" action="{{ route('website.destroy', $website) }}" method="post">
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
        @endif
        <div class="p-2 mt-3">
            {{ $websites->links() }}
        </div>
    </main>
@endsection
