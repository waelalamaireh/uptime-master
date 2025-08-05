<div class="my-6">
    <h2 class=" text-3xl pb-3 text-gray-600 inline-flex items-center mx-4">
        <i class="fas fa-{{$attributes->get('icon')}} ml-3"></i> {{$attributes->get('title')}}
    </h2>
    {{$slot}}
</div>

