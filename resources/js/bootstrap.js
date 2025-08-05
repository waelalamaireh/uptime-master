window.moment = require('moment');
window.Choices = require('choices.js');
window.Chart = require('chart.js');
window.axios = require('axios');
require('alpinejs');

document.querySelectorAll('.choices')
    .forEach(el => new Choices(el, {
            loadingText: 'تحميل...',
            noResultsText: 'لا توجد نتائج',
            itemSelectText: 'اضغط للاختيار',
            noChoicesText: 'لا يوجد خيارات',
        })
    );


window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */
