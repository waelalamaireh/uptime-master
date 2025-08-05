@extends('layouts.app')
@section('title', $website->name)

@section('content')
    <main class="w-full flex-grow p-6">
        <x-header icon="globe" title="{{$website->name}}">
        </x-header>
        @if ($website->notes)
            <div>{{__('notes')}}</div>
            <span class="bg-gray-100 border-gray-300 border m-2 p-2 inline-block w-1/2">{{$website->notes}}</span>
        @endif

        <div class="flex flex-col lg:flex-row bg-white overflow-auto my-6 justify-between">
            <div class="w-2/3 px-2 py-4 border-collapse">
                <div class="h-full">
                    <table class="w-full h-full">
                        <tbody>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0 border-t-4">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('website status')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                @if($website->status === 'not yet checked')
                                    <i class="fas fa-question-circle text-gray-500 text-xl"></i>
                                @elseif($website->status === 'up')
                                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                                @else
                                    <i class="fas fa-times-circle text-red-500 text-xl"></i>
                                @endif
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('is checked enabled')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                @if($website->check_enabled)
                                    <i class="fas fa-power-off text-2xl text-green-500"></i>
                                @else
                                    <i class="fas fa-power-off text-2xl text-gray-500"></i>
                                @endif
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('last failure reason')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                {{$website->failure_reason ?? __('did not fail yet')}}
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('status last change date')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                {{$website->status_last_change_date ?? __('did not change yet')}}
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('last check date')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                {{$website->last_check_date ?? __('did not check yet')}}
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0 border-t-4">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('cert status')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                @if($website->cert_status === 'not yet checked')
                                    <i class="fas fa-question-circle text-gray-500 text-xl"></i>
                                @elseif($website->cert_status === 'valid')
                                    <i class="fas fa-check-circle text-green-500 text-xl"></i>
                                @else
                                    <i class="fas fa-times-circle text-red-500 text-xl"></i>
                                @endif
                            </td>
                        </tr>

                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('cert check failure reason')}}</span>
                            </td>

                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                {{$website->cert_check_failure_reason ?? __('did not check yet')}}
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('cert expiration date')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                {{$website->cert_expiration_date ?? '-----------------'}}
                                @if ($website->cert_expiration_date)
                                    ({{optional($website->cert_expiration_date)->diffForHumans()}})
                                @endif
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('cert last check date')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                {{$website->cert_last_check_date ?? __('did not check yet')}}
                            </td>
                        </tr>
                        <tr class="bg-white lg:hover:bg-gray-100 flex lg:table-row flex-row lg:flex-row flex-wrap lg:flex-no-wrap mb-10 lg:mb-0">
                            <td class="w-full lg:w-auto p-3 text-gray-800 text-center border border-b text-center block lg:table-cell relative lg:static">
                                <span class="rounded p-2 text-sm font-bold">{{__('cert issuer')}}</span>
                            </td>
                            <td class="w-full lg:w-auto p-3 text-gray-700 text-center border border-b text-center block lg:table-cell relative lg:static">
                                {{$website->cert_issuer}}
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="w-1/4 py-4 h-full">
                <table class="overflow-auto shadow border-t bg-white w-full">
                    <tbody>
                    <tr class="bg-white text-gray-500 font-bold px-5 py-2 shadow border-b border-gray-300">
                        <td class="p-5">
                            آخر الفحوصات
                        </td>
                        <td></td>
                        <td></td>
                    </tr>

                    @foreach ($lastHourChecks->take(5) as $check)
                        <tr class="relative transform scale-100 p-3 border-b-2 border-blue-100 cursor-default">
                            <td class="p-5 whitespace-no-wrap">
                                <div class="text-gray-500">{{$check->created_at->diffForHumans()}}</div>
                                <div>{{$check->created_at}}</div>
                            </td>
                            <td class="p-5 whitespace-no-wrap">
                                <span class="text-gray-900">
                                    @if ($check->status === \App\Models\Website::UP)
                                        <i class="fas fa-check-circle text-green-500"></i>
                                    @else

                                        <i class="fas fa-times-circle text-red-500"></i>
                                    @endif
                                </span>
                            </td>
                            <td class="p-5 whitespace-no-wrap font-bold">
                                <div>{{$check->response_status}}</div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="flex bg-white overflow-auto text-center">
            <div class="inline-block min-w-full shadow rounded-lg overflow-hidden">
                <table class="min-w-full leading-normal">
                    <thead>
                    <tr>
                        <th class="p-3 font-bold uppercase bg-gray-100 text-gray-600 bg-opacity-75 border-l border-gray-300 table-cell">
                            نوع الحدث
                        </th>
                        <th class="p-3 font-bold uppercase bg-gray-100 text-gray-600 bg-opacity-75 border-l border-gray-300 table-cell">
                            تاريخ الحدث
                        </th>
                        <th class="p-3 font-bold uppercase bg-gray-100 text-gray-600 bg-opacity-75 border-l border-gray-300 table-cell">
                            مدة الحدث
                        </th>
                        <th class="p-3 font-bold uppercase bg-gray-100 text-gray-600 bg-opacity-75 border-l border-gray-300 table-cell">
                            رسالة الحدث
                        </th>
                    </tr>
                    </thead>
                    <tbody>

                    @foreach ($lastEvents as $event)
                        <tr>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white text-3xl">
                                <span class="text-gray-900">
                                    @if ($event->type === \App\Models\WebsiteEvent::SUCCESS)
                                        <i class="fas fa-check-circle text-green-500"></i>
                                    @else
                                        <i class="fas fa-times-circle text-red-500"></i>
                                    @endif
                                </span>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white">
                                <div class="text-gray-500">{{$event->created_at}}</div>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white">
                                <div class="font-bold">{{$event->duration ?? 'حتى الآن'}}</div>
                            </td>
                            <td class="px-5 py-5 border-b border-gray-200 bg-white">
                                <div>{{$event->status}}</div>
                            </td>
                        </tr>
                    @endforeach

                    </tbody>
                </table>
            </div>

        </div>

        <div x-data="{ tab: 'hourly' }"
             class="bg-white border-t border-b sm:border-l sm:border-r sm:rounded shadow my-6">
            <div class="border-b px-6">
                <div class="bg-white">
                    <nav class="flex flex-col sm:flex-row">
                        <button
                            @click="tab = 'hourly'"
                            :class="{ 'tab-btn-active': tab === 'hourly' }"
                            class="tab-btn">
                            آخر ساعة
                        </button>
                        <button
                            @click="tab = 'daily'"
                            :class="{ 'tab-btn-active': tab === 'daily' }"
                            class="tab-btn">
                            يومي
                        </button>
                        <button
                            @click="tab = 'weekly'"
                            :class="{ 'tab-btn-active': tab === 'weekly' }"
                            class="tab-btn">
                            أسبوعي
                        </button>
                        <button
                            @click="tab = 'monthly'"
                            :class="{ 'tab-btn-active': tab === 'monthly' }"
                            class="tab-btn">
                            شهري
                        </button>
                        <button
                            @click="tab = 'yearly'"
                            :class="{ 'tab-btn-active': tab === 'yearly' }"
                            class="tab-btn">
                            سنوي
                        </button>
                    </nav>
                </div>
            </div>

            @if ($lastHourStats)
                <div class="hidden lg:flex" x-show="tab === 'hourly'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-3xl align-top">%</span>
                                <span class="text-5xl">{{$lastHourStats->percentage}}</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                نسبة صحة الموقع
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2" style="direction: ltr">
                                <span class="text-5xl">{{$lastHourStats->response_time}}</span>
                                <span class="text-3xl">s</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                معدل الاستجابة
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-green-300 bg-opacity-25 text-green-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastHourStats->total_up}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات النجاح
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-red-300 bg-opacity-25 text-red-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastHourStats->total_down}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات الفشل
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="hidden lg:flex" x-show="tab === 'daily'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r text-lg-center">
                            <span class="text-gray-800">لا توجد بيانات حاليًا</span>
                        </div>
                    </div>
                </div>
            @endif

            @if ($lastDayStats)
                <div class="hidden lg:flex" x-show="tab === 'daily'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-3xl align-top">%</span>
                                <span class="text-5xl">{{$lastDayStats->percentage}}</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                نسبة صحة الموقع
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2" style="direction: ltr">
                                <span class="text-5xl">{{$lastDayStats->response_time}}</span>
                                <span class="text-3xl">s</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                معدل الاستجابة
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-green-300 bg-opacity-25 text-green-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastDayStats->total_up}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات النجاح
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-red-300 bg-opacity-25 text-red-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastDayStats->total_down}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات الفشل
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="hidden lg:flex" x-show="tab === 'daily'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r text-lg-center">
                            <span class="text-gray-800">لا توجد بيانات حاليًا</span>
                        </div>
                    </div>
                </div>
            @endif

            @if ($lastWeekStats)
                <div class="hidden lg:flex" x-show="tab === 'weekly'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-3xl align-top">%</span>
                                <span class="text-5xl">{{$lastWeekStats->percentage}}</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                نسبة صحة الموقع
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2" style="direction: ltr">
                                <span class="text-5xl">{{$lastWeekStats->response_time}}</span>
                                <span class="text-3xl">s</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                معدل الاستجابة
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-green-300 bg-opacity-25 text-green-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastWeekStats->total_up}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات النجاح
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-red-300 bg-opacity-25 text-red-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastWeekStats->total_down}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات الفشل
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <div class="hidden lg:flex" x-show="tab === 'weekly'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r text-lg-center">
                            <span class="text-gray-800">لا توجد بيانات حاليًا</span>
                        </div>
                    </div>
                </div>
            @endif

            @if ($lastMonthStats)
                <div class="hidden lg:flex" x-show="tab === 'monthly'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-3xl align-top">%</span>
                                <span class="text-5xl">{{$lastMonthStats->percentage}}</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                نسبة صحة الموقع
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2" style="direction: ltr">
                                <span class="text-5xl">{{$lastMonthStats->response_time}}</span>
                                <span class="text-3xl">s</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                معدل الاستجابة
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-green-300 bg-opacity-25 text-green-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastMonthStats->total_up}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات النجاح
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-red-300 bg-opacity-25 text-red-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastMonthStats->total_down}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات الفشل
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <div class="hidden lg:flex" x-show="tab === 'monthly'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r text-lg-center">
                            <span class="text-gray-800">لا توجد بيانات حاليًا</span>
                        </div>
                    </div>
                </div>
            @endif

            @if ($lastYearStats)
                <div class="hidden lg:flex" x-show="tab === 'yearly'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-3xl align-top">%</span>
                                <span class="text-5xl">{{$lastYearStats->percentage}}</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                نسبة صحة الموقع
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2" style="direction: ltr">
                                <span class="text-5xl">{{$lastYearStats->response_time}}</span>
                                <span class="text-3xl">s</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                معدل الاستجابة
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-green-300 bg-opacity-25 text-green-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastYearStats->total_up}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات النجاح
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 text-center py-8 bg-red-300 bg-opacity-25 text-red-700">
                        <div class="border-r">
                            <div class="text-grey-300er mb-2">
                                <span class="text-5xl">{{$lastYearStats->total_down}}</span>
                                <span class="text-3xl">مرة</span>
                            </div>
                            <div class="text-sm uppercase text-grey tracking-wide">
                                عدد مرات الفشل
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="hidden lg:flex" x-show="tab === 'yearly'">
                    <div class="w-1/3 text-center py-8">
                        <div class="border-r text-lg-center">
                            <span class="text-gray-800">لا توجد بيانات حاليًا</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <canvas id="last-hour-chart"></canvas>
    </main>

    @push('scripts')
        <script>
            new Chart(document.getElementById('last-hour-chart').getContext('2d'), {
                type: 'line',
                data: {
                    labels: [
                        @foreach($lastHourChecks as $lastCheck)
                        moment("{{$lastCheck->created_at->format('h:i:s')}}", 'HH:mm:ss'),
                        @endforeach
                    ],
                    datasets: [{
                        label: [
                            @foreach($lastHourChecks as $lastCheck)
                                "{{$lastCheck->created_at->format('h:i')}}",
                            @endforeach
                        ],
                        data: [
                            @foreach($lastHourChecks as $lastCheck)
                            {{$lastCheck->response_time}},
                            @endforeach
                        ],

                        borderWidth: 1,
                        borderColor: "#3F83F8",
                        backgroundColor: "#1A56DB55",
                        pointBackgroundColor: "#3F83F8",
                        pointBorderColor: "#3F83F8",
                        pointHoverBackgroundColor: "#3F83F866",
                        pointHoverBorderColor: "#3F83F866",
                    }]
                },
                options: {
                    elements: {
                        line: {
                            tension: 0
                        }
                    },
                    legend: {
                        display: false
                    },
                    tooltips: {
                        callbacks: {
                            label: tooltipItem => tooltipItem.yLabel
                        },
                    },
                    scales: {
                        xAxes: [{
                            scaleLabel: {
                                display: true,
                                labelString: 'آخر 60 دقيقة',
                                fontSize: 40,
                            },
                            type: 'time',
                            time: {
                                unit: 'minute',
                                displayFormats: {
                                    hour: 'HH:mm'
                                }
                            },
                        }],
                        yAxes: [{
                            scaleLabel: {
                                display: true,
                                labelString: 'وقت الاستجابة',
                                fontSize: 40,
                            },
                            ticks: {
                                suggestedMin: 1,
                                suggestedMax: 20
                            }
                        }]
                    },
                }
            });
        </script>
    @endpush
@endsection
