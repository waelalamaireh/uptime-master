<template>
    <notifications classes="m-10" group="notification" position="top center">
        <template v-if="result" slot="body" slot-scope="props">
            <div class="bg-blue-200 cursor-pointer text-center text-blue-700 p-3 m-2 shadow rounded text-base"
                 @click="props.close">
                <div class="mb-4">
                    <a class="title font-bold text-xl">
                        {{ props.item.title }}
                    </a>
                </div>
                <div v-html="props.item.text">
                </div>
            </div>
        </template>
    </notifications>
</template>
<script>
export default {
    name: 'check-notification',
    props: {
        result: {}
    }
};
</script>
