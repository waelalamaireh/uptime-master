<div class="w-full my-6">
    <label class="block uppercase tracking-wide text-gray-700 text-sm font-bold mb-2">
        {{$attributes->get('label')}}
    </label>

    <input {{$attributes->merge([
                'class' => 'appearance-none block w-full bg-gray-100 text-gray-700 border border-gray-300 rounded py-3 px-4
                leading-tight focus:outline-none focus:bg-white focus:border-gray-400 focus:shadow-outline transition duration-200 ease-in-out'
            ]) }} type="text">

    @if ($attributes->get('helper'))
        <p class="text-gray-600 text-sm italic">{{$attributes->get('helper')}}</p>
    @endif

    <p class="text-red-500 text-sm italic mt-1">
        {{ $slot }}
    </p>

</div>
