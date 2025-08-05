@props([
'type' => [
'success' =>'bg-green-200 text-green-900 border-green-500',
'danger' => 'bg-red-200 text-red-900 border-red-500' ,
'info' => 'bg-blue-200 text-blue-900 border-blue-500',
'warning' => 'bg-yellow-200 text-yellow-900 border-yellow-500',
]
])

<div x-data="{ shown: true }" x-show="shown"
     x-transition:enter="transition transform duration-200"
     x-transition:enter-start="opacity-0 scale-95"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition transform duration-200"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-95"
    {{$attributes->merge(['class' => 'text-white px-6 shadow-md py-4 border-0 relative mb-4 border-b-2 ' . $type[$attributes->get('theme')]]) }}>
  <span class="text-xl inline-block mr-5 align-middle">
  </span>
    <span class="inline-block align-middle mr-8">{{$attributes->get('message')}}</span>
    <button @click="shown = false" class="absolute bg-transparent transition duration-300 text-2xl font-bold text-gray-600 hover:text-black
    leading-none right-0 top-0 mt-4 mr-6 outline-none focus:outline-none">
        <span>×</span>
    </button>
</div>

