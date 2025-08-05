<template>
    <section class="text-gray-700 body-font">
        <div class="container mx-auto flex flex-wrap">
            <div class="w-full px-2 mb-3">
                <div class="border-2 h-full rounded border-gray-200 p-4 sm:flex-row flex-col">
                    <div class="w-16 h-16 sm:ml-4 sm:mb-0 mb-8 inline-flex items-center justify-center
                                 rounded-full bg-blue-100 text-blue-500 flex-shrink-0">
                        <i class="fas fa-percent text-2xl"></i>
                    </div>
                    <h2 class="inline text-gray-800 text-base title-font font-bold mb-3">إحصائيات آخر الفترات</h2>
                    <div class="flex-grow my-6">
                        <ul>
                            <li class="text-base font-bold">
                                <strong :style="percentageColor(lastHourPercentage)">
                                    {{ `${parseFloat(lastHourPercentage).toFixed(2)} %` }}
                                </strong>
                                -
                                <span class="text-gray-500">آخر ساعة</span>
                            </li>
                            <hr class="my-3">
                            <li>
                                <strong :style="percentageColor(lastDayPercentage)">
                                    {{ `${parseFloat(lastDayPercentage).toFixed(2)} %` }}
                                </strong>
                                -
                                <span class="text-sm text-gray-500">آخر يوم</span>
                            </li>
                            <hr class="my-3">
                            <li>
                                <strong :style="percentageColor(lastWeekPercentage)">
                                    {{ `${parseFloat(lastWeekPercentage).toFixed(2)} %` }}
                                </strong>
                                -
                                <span class="text-sm text-gray-500">آخر أسبوع</span>
                            </li>
                            <hr class="my-3">
                            <li>
                                <strong :style="percentageColor(lastMonthPercentage)">
                                    {{ `${parseFloat(lastMonthPercentage).toFixed(2)} %` }}
                                </strong>
                                -
                                <span class="text-sm text-gray-500">آخر شهر</span>
                            </li>
                            <hr class="my-3">
                            <li>
                                <strong :style="percentageColor(lastYearPercentage)">
                                    {{ `${parseFloat(lastYearPercentage).toFixed(2)} %` }}
                                </strong>
                                -
                                <span class="text-sm text-gray-500">آخر سنة</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="w-full px-2 mb-3">
                <div class="border-2 h-full rounded border-gray-200 p-4">
                    <div
                        class="w-16 h-16 sm:ml-4 sm:mb-0 mb-8 inline-flex items-center justify-center rounded-full bg-blue-100 text-blue-500 flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-2xl"></i>
                    </div>
                    <h2 class="inline text-gray-800 text-base title-font font-bold mb-3">آخر توقف</h2>

                    <div v-if="lastDownEvent && Object.keys(lastDownEvent).length !== 0" class="flex-grow my-6">
                        <ul>
                            <li>
                                <span class="text-sm text-gray-500 mx-2">اسم الموقع</span>
                                <strong class="text-gray-600 text-sm">{{ lastDownEvent.website.name }}</strong>
                            </li>
                            <hr class="my-3">
                            <li>
                                <span class="text-sm text-gray-500 mx-2">نوع الاستجابة</span>
                                <strong class="text-gray-600 text-sm">{{ lastDownEvent.status }}</strong>
                            </li>
                            <hr class="my-3">
                            <li>
                                <span class="text-sm text-gray-500 mx-2">تاريخ حدوث الحدث</span>
                                <strong class="text-gray-600 text-sm">{{ lastDownEvent.formatted_start_date }}</strong>
                            </li>
                            <hr class="my-3">
                            <li>
                                <span class="text-sm text-gray-500 mx-2">مدة الحدث</span>
                                <strong class="text-gray-600 text-sm">{{ lastDownEvent.duration }}</strong>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
            <div class="w-full px-2 mb-3">
                <div class="border-2 h-full rounded border-gray-200 p-4 sm:flex-row flex-col">
                    <div
                        class="w-16 h-16 sm:ml-4 sm:mb-0 mb-8 inline-flex items-center justify-center
                                rounded-full bg-blue-100 text-blue-500 flex-shrink-0">
                        <i class="fas fa-chart-bar text-2xl"></i>
                    </div>
                    <h2 class="inline text-gray-800 text-base title-font font-bold mb-3">إحصائيات سريعة</h2>
                    <div class="flex-grow my-6">
                        <ul>
                            <li>
                                <strong class="text-green-200 rounded bg-green-500 p-2">
                                    {{ upWebsitesCount }}
                                </strong>
                                <span class="text-sm text-gray-500 px-2"> عدد المواقع السليمة </span>
                            </li>
                            <hr class="my-6">
                            <li>
                                <strong class="text-red-200 rounded bg-red-500 p-2">
                                    {{ downWebsitesCount }}
                                </strong>
                                <span class="text-sm text-gray-500 px-2"> عدد المواقع المتوقفة </span>
                            </li>
                            <hr class="my-6 border bg-gray-800">
                            <li>
                                <strong class="text-red-200 rounded bg-green-500 p-2">
                                    {{ validCertWebsitesCount }}
                                </strong>
                                <span class="text-sm text-gray-500 px-2"> عدد المواقع مع شهادات سليمة </span>
                            </li>
                            <hr class="my-6">
                            <li>
                                <strong class="text-red-200 rounded bg-red-500 p-2">
                                    {{ invalidCertWebsitesCount }}
                                </strong>
                                <span class="text-sm text-gray-500 px-2"> عدد المواقع مع شهادات منتهية </span>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
<script>
export default {
    name: 'quick-stats',
    props: {
        lastDownEvent: {},
        lastHourPercentage: {},
        lastDayPercentage: {},
        lastWeekPercentage: {},
        lastMonthPercentage: {},
        lastYearPercentage: {},
        websites: {}
    },

    data() {
        return {
            percentageColor(percentage) {
                return {
                    color: `hsla(${Math.round(parseInt(percentage))}, 95%, 42%, 0.9)`
                };
            }
        };
    },
    computed: {
        upWebsitesCount() {
            return this.websites.filter(website => website.status === 'up').length;
        },
        downWebsitesCount() {
            return this.websites.filter(website => website.status === 'down').length;
        },

        validCertWebsitesCount() {
            return this.websites.filter(website => website.cert_status === 'up').length;
        },
        invalidCertWebsitesCount() {
            return this.websites.filter(website => website.cert_status === 'down').length;
        },
        websiteCount() {
            return this.websites.length;
        }
    }
};
</script>
