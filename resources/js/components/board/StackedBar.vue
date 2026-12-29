<script setup lang="ts">
import { computed } from 'vue';
import { KIND_FILL, KIND_LABEL, taskKind } from '@/lib/board';
import type { Task, TaskKind } from '@/types';

const props = defineProps<{
    tasks: Task[];
}>();

const ORDER: TaskKind[] = ['late', 'doing', 'review', 'todo'];

const segments = computed(() =>
    ORDER.map((kind) => ({
        kind,
        count: props.tasks.filter((task) => taskKind(task) === kind).length,
    })).filter((segment) => segment.count > 0),
);
</script>

<template>
    <div class="flex h-3 gap-0.5 overflow-hidden rounded-full bg-muted">
        <div
            v-for="segment in segments"
            :key="segment.kind"
            :class="KIND_FILL[segment.kind]"
            :style="{ flex: segment.count }"
            :title="`${KIND_LABEL[segment.kind]}: ${segment.count}`"
        />
    </div>
</template>
