<template>
    <div>
        <check-notification :result="result"/>
        <stats-header :fetching="fetching" :is-ticking="isTicking" :remaining-seconds="remainingSeconds"/>
        <div class="flex flex-col lg:flex-row mt-8">
            <div class="lg:w-10/12 mb-20 overflow-auto">
                <table class="text-sm w-full">
                    <dashboard-table-header :websites="websites"/>
                    <dashboard-table-body :check="check" :checking-websites="checkingWebsites" :websites="websites"/>
                </table>
            </div>
            <div class="lg:w-1/5">
                <quick-stats :last-day-percentage="lastDayPercentage" :last-down-event="lastDownEvent"
                             :last-hour-percentage="lastHourPercentage" :last-month-percentage="lastMonthPercentage"
                             :last-week-percentage="lastWeekPercentage" :last-year-percentage="lastYearPercentage"
                             :websites="websites"
                />
            </div>
        </div>
    </div>
</template>

<script>
import StatsHeader from "./StatsHeader.vue";
import QuickStats from "./QuickStats.vue";
import DashboardTableHeader from "./DashboardTableHeader.vue";
import CheckNotification from "./CheckNotification.vue";
import DashboardTableBody from "./DashboardTableBody.vue";

export default {
    name: "TheDashboard",
    components: {
        DashboardTableBody,
        CheckNotification,
        DashboardTableHeader,
        QuickStats,
        StatsHeader
    },
    data() {
        return {
            websites: [],

            lastHourPercentage: 0,
            lastDayPercentage: 0,
            lastWeekPercentage: 0,
            lastMonthPercentage: 0,
            lastYearPercentage: 0,
            lastDownEvent: [],

            remainingSeconds: 60,
            checkingWebsites: [],
            fetching: false,
            checking: false,
            isTicking: true,
            result: null
        };
    },

    methods: {
        async fetchStats() {
            const {data} = await axios.get('/dashboard/api/stats');

            if (!data.websites.length) return;

            this.websites = data.websites.map(website => this.fillMissingStatsIfNeeded(website));
            this.lastHourPercentage = data.lastHourPercentage ?? 0;
            this.lastDayPercentage = data.lastDayPercentage ?? 0;
            this.lastWeekPercentage = data.lastWeekPercentage ?? 0;
            this.lastMonthPercentage = data.lastMonthPercentage ?? 0;
            this.lastYearPercentage = data.lastYearPercentage ?? 0;
            this.lastDownEvent = data.lastDownEvent;
        },

        timer() {
            setInterval(async () => {
                if (this.remainingSeconds > 0 && this.isTicking) this.remainingSeconds--;
                if (this.remainingSeconds === 0) {
                    this.fetching = true;
                    await this.fetchStats();
                    this.fetching = false;
                    this.remainingSeconds = 60;
                }
            }, 1000);
        },

        fillMissingStatsIfNeeded(website) {
            const numberOfStats = website.lastWeekDailyStats.length;
            if (!numberOfStats) {
                website.lastWeekDailyStats = new Array(7).fill({percentage: 0.0});
            } else if (numberOfStats < 7) {
                // there is some stats but less than 7 days
                website.lastWeekDailyStats =
                    [...website.lastWeekDailyStats, ...new Array(7 - numberOfStats).fill({percentage: 0.0}, 0, 7)];
            }
            return website;
        },

        async check(website) {
            try {
                this.checkingWebsites.push(website);
                const {data} = await axios.get(`/dashboard/api/check/${website.id}`);
                this.result = data.result;
                const newWebsite = data.website;
                this.fillMissingStatsIfNeeded(newWebsite);
                this.updateWebsite(website, newWebsite);

                this.$notify({
                    group: 'notification',
                    duration: 120 * 1000,
                    title: 'نتيجة الفحص',
                    text: ` اسم الموقع: <b>${response.data.website.name}</b>
                        <br>
                        <hr class=" mx-auto w-1/2 bg-blue-300 border-blue-300 border-b my-3">
                    حالة الموقع: ${this.result.status === 'up' ? '<b> يعمل </b> ' : '<b> متوقف  </b>'}
                       <i class="fas text-xl
                       ${this.result.status === 'up' ?
                        'fa-check-circle text-green-500' :
                        'fa-times-circle text-red-500'}"></i>
                        <br>
                       <hr class=" mx-auto w-1/2 bg-blue-300 border-blue-300 border-b my-3">
                     نص الاستجابة: <b>${this.result.response_status} </b>
                    <br>
                    <hr class=" mx-auto w-1/2 bg-blue-300 border-blue-300 border-b my-3">
                    سرعة الاستجابة: <b>${this.result.response_time}s</b>
            `
                });

            } finally {
                this.checkingWebsites.pop();
            }
        },

        updateWebsite(oldWebsite, newWebsite) {
            Vue.set(this.websites, this.websites.indexOf(oldWebsite), newWebsite);
        },

    },

    async beforeMount() {
        const loader = this.$loading.show({loader: 'dots'});
        await this.fetchStats();
        this.timer();
        loader.hide();
    },

    onIdle() {
        this.isTicking = true;
    },
    onActive() {
        this.isTicking = false;
    },
};
</script>
