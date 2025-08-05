<template>
    <thead class="bg-gray-200 bg-opacity-50 border-t-2 border-gray-200">
    <tr>
        <th class="p-2 font-bold text-gray-500 my-1 table-cell">اسم الموقع</th>
        <th class="p-2 font-bold text-gray-500 my-1 table-cell">آخر 24 ساعة</th>
        <th class="p-2 font-bold text-gray-500 my-1 table-cell">آخر 7 أيام</th>
        <template v-if="websites.length">
            <th v-for="stats in datePeriodFromStats" :key="stats.id"
                class="p-2 font-bold text-gray-500 my-1 table-cell">
                {{ stats.formatted_created_at }}
            </th>
        </template>
        <th class="p-2 font-bold text-gray-500 my-1 table-cell"></th>
    </tr>
    </thead>
</template>
<script>
export default {
    name: 'dashboard-table-header',
    props: {
        websites: {}
    },

    computed: {
        datePeriodFromStats() {
            return this.websites.find(website => website.lastWeekDailyStats.length === 7).lastWeekDailyStats ??
                this.websites.find(website => website.lastWeekDailyStats.length).lastWeekDailyStats ??
                new Array(7).fill({formatted_created_at: 'لا يوجد بيانات'});
        }
    }
};
</script>
