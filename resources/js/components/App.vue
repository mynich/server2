<template>
    <div v-if="notification" class="notification">
        <h3>Новая новость!</h3>

        <p>{{ notification.title }}</p>

        <a :href="notification.url">
            Читать новость
        </a>

        <button @click="notification = null">
            Закрыть
        </button>
    </div>
</template>

<script>
export default {
    data() {
        return {
            notification: null,
        };
    },

    mounted() {
        window.Echo.channel('articles')
            .listen('.article.created', (event) => {
                this.notification = event;
            });
    },

    beforeUnmount() {
        window.Echo.leave('articles');
    },
};
</script>

<style scoped>
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 9999;
    background: white;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 10px;
    box-shadow: 0 4px 15px #0002;
}
</style>