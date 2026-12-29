<script setup lang="ts">
defineProps<{
    title: string;
    subtitle?: string;
    isSample?: boolean;
}>();
</script>

<template>
    <header class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1
                class="text-3xl font-bold tracking-tight md:text-2xl md:font-semibold"
            >
                {{ title }}
            </h1>
            <p v-if="subtitle" class="mt-1 text-muted-foreground">
                {{ subtitle }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span
                v-if="isSample"
                class="rounded-full border border-dashed px-2.5 py-0.5 text-xs text-muted-foreground"
            >
                Dữ liệu mẫu
            </span>
            <slot />
        </div>
    </header>
</template>
