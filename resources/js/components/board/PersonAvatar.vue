<script setup lang="ts">
import { computed } from 'vue';
import { initials, nameHue } from '@/lib/board';

const props = defineProps<{
    name: string;
}>();

const hue = computed(() => nameHue(props.name));
</script>

<template>
    <span
        class="inline-grid size-8 shrink-0 place-items-center rounded-full text-xs font-semibold"
        :style="{
            backgroundColor: `hsl(${hue} 45% 88%)`,
            color: `hsl(${hue} 55% 24%)`,
        }"
        :title="name"
    >
        {{ initials(name) }}
    </span>
</template>
