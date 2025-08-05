<template>
    <tbody class="bg-gray-100 bg-opacity-25">
    <tr v-for="website in websites" :key="website.id"
        class="max-h-10 lg:hover:bg-gray-100 lg:table-row  border-b last:border-b-0 flex-no-wrap mb-0">
        <td class="w-1/5 mx-w-1/4 p-2 text-gray-800 my-2 text-center table-cell">
            <a :href="`dashboard/website/${website.id}`" class="no-underline hover:underline text-blue-500 text-lg">
                {{ website.name }}</a>
            <i :class="websiteStatusClass(website)" class="fas text-base mx-1"></i>
            <svg :class="websiteCertStatusClass(website)" class="h-6 w-6 mx-1 inline" viewBox="0 0 24 24">
                <path d="M4,3C2.89,3 2,3.89 2,5V15A2,2 0 0,0 4,
                17H12V22L15,19L18,22V17H20A2,2 0 0,0 22,15V8L22,6V5A2,2 0 0,0 20,3H16V3H4M12,5L15,
                7L18,5V8.5L21,10L18,11.5V15L15,13L12,15V11.5L9,10L12,8.5V5M4,5H9V7H4V5M4,9H7V11H4V9M4,13H9V15H4V13Z"/>
            </svg>
        </td>
        <td :style="textPercentageColor(getTodayAvgPercent(website))"
            class="w-1/12 p-1 text-xl text-gray-100 my-2 text-center lg:table-cell">
            {{ `${getTodayAvgPercent(website)}%` }}
        </td>
        <td :style="textPercentageColor(getWeeklyAvgPercent(website))"
            class="w-1/12 p-1 text-xl text-gray-100 my-2 text-center table-cell">
            {{ `${getWeeklyAvgPercent(website)}%` }}
        </td>

        <td v-for="stats in website.lastWeekDailyStats" :key="stats.id"
            :style="percentageColor(stats.percentage)"
            class="w-1/12 p-1 font-bold text-base text-gray-100 border border-white text-center table-cell percentage">
            {{ `${stats.percentage}%` }}
        </td>
        <td class="w-1/12 text-center">
            <button :class="{'pointer-events-none opacity-75': checkingWebsites.includes(website)}"
                    class="btn btn-primary p-2 overflow-hidden" @click="check(website)">
                <svg v-if="checkingWebsites.includes(website)" class="animate-spin h-4 w-8 text-white" fill="none"
                     viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                          fill="currentColor"></path>
                </svg>
                <span v-else>فحص</span>
            </button>
        </td>
    </tr>
    </tbody>

</template>
<script>
export default {
    name: 'DashboardTableBody',
    props: {
        websites: {},
        checkingWebsites: {},
        check: Function,
    },

    data() {
        return {
            websiteStatusClass(website) {
                return {
                    'fa-check-circle text-green-500 opacity-75': website.status === 'up',
                    'fa-times-circle text-red-500 opacity-75': website.status === 'down',
                    'fa-question-circle text-gray-500 opacity-75': !['up', 'down'].includes(website.status), // not up or down..
                };
            },
            websiteCertStatusClass(website) {
                return {
                    'fill-current text-green-500 opacity-75': website.cert_status === 'valid',
                    'fill-current text-red-500 opacity-75': website.cert_status === 'invalid', // not valid or invalid..
                    'fill-current text-gray-500 opacity-75': !['valid', 'invalid'].includes(website.cert_status),
                };
            },
            percentageColor(percentage) {
                return {
                    backgroundColor: `hsla(${Math.round(parseInt(percentage))}, 95%, 39%, 0.75)`,
                };
            },
            textPercentageColor(percentage) {
                return {
                    color: `hsla(${Math.round(parseInt(percentage))}, 95%, 40%, 0.75)`,
                };
            }
        };

    },
    methods: {
        getWeeklyAvgPercent(website) {
            if (website.lastWeekDailyStats.length === 24)
                return this.getAvgPercent(website.lastWeekDailyStats);
            else return 0;
        },

        getTodayAvgPercent(website) {
            const last24HoursStats = website.hourly_statistics.slice(1).slice(-24);
            if (last24HoursStats.length === 24)
                return this.getAvgPercent(last24HoursStats);
            else return 0;
        },

        getAvgPercent(stats) {
            if (stats.length === 0) return 0;
            const sumOfPercent = () => stats.map(stats => parseFloat(stats.percentage)).reduce((a, b) => a + b);

            return (sumOfPercent() / stats.length).toFixed(2);
        }
    },
};
</script>
