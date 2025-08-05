<template>
    <div class="my-6">
        <div :class="{ 'cursor-wait bg-gray-300 text-gray-600': fetching }"
             class="p-3 rounded font-bold bg-blue-300 text-blue-600">
            <i v-show="!fetching" class="fas fa-info-circle ml-2"></i>
            <svg v-show="fetching" class="animate-spin inline mx-1 h-5 w-5 text-white"
                 fill="none" viewBox="0 0 24 24"
                 xmlns="http://www.w3.org/2000/svg">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                      fill="currentColor"></path>
            </svg>

            <span class="inline-block w-9/12" v-text="fetching ? 'جاري التحديث...' : 'البيانات محدثة'"></span>
            <span v-show="!fetching" class="inline-block mr-auto font-normal h-full px-2 text-blue-600">
                    <span>التحديث بعد: </span>
                    <span id="timer" class="font-bold">{{ `${remainingSeconds} ثانية` }}</span>
                <span v-if="!isTicking">(متوقف حاليًا)</span>
                </span>
        </div>
    </div>
</template>
<script>
export default {
    name: 'stats-header',
    props: {
        fetching: {},
        remainingSeconds: {},
        isTicking: Boolean
    }
};
</script>
