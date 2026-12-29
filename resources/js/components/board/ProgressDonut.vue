<script setup lang="ts">
import { computed } from 'vue';
import { KIND_FILL, KIND_LABEL, KIND_STROKE } from '@/lib/board';
import type { TaskKind } from '@/types';

const props = defineProps<{
    counts: Record<TaskKind, number>;
    percent: number;
}>();

const ORDER: TaskKind[] = ['done', 'review', 'doing', 'late', 'todo'];
const RADIUS = 40;
const CIRCUMFERENCE = 2 * Math.PI * RADIUS;
const GAP = 1.5;

const total = computed(() =>
    Math.max(
        1,
        ORDER.reduce((sum, kind) => sum + props.counts[kind], 0),
    ),
);

const segments = computed(() => {
    let offset = 0;

    return ORDER.filter((kind) => props.counts[kind] > 0).map((kind) => {
        const length = (props.counts[kind] / total.value) * CIRCUMFERENCE;
        const segment = {
            kind,
            dasharray: `${Math.max(length - GAP, 0.5).toFixed(2)} ${CIRCUMFERENCE.toFixed(2)}`,
            dashoffset: (-offset).toFixed(2),
        };

        offset += length;

        return segment;
    });
});
</script>

<template>
    <div class="flex flex-wrap items-center gap-5">
        <svg
            viewBox="0 0 100 100"
            class="size-28 shrink-0"
            role="img"
            :aria-label="`Đã hoàn thành ${percent}% số việc`"
        >
            <g transform="rotate(-90 50 50)" fill="none" stroke-width="11">
                <circle cx="50" cy="50" :r="RADIUS" class="stroke-muted" />
                <circle
                    v-for="segment in segments"
                    :key="segment.kind"
                    cx="50"
                    cy="50"
                    :r="RADIUS"
                    :class="KIND_STROKE[segment.kind]"
                    :stroke-dasharray="segment.dasharray"
                    :stroke-dashoffset="segment.dashoffset"
                />
            </g>
            <text
                x="50"
                y="51"
                text-anchor="middle"
                class="fill-foreground text-[20px] font-bold"
            >
                {{ percent }}%
            </text>
            <text
                x="50"
                y="64"
                text-anchor="middle"
                class="fill-muted-foreground text-[8px]"
            >
                đã xong
            </text>
        </svg>
        <ul class="flex min-w-36 flex-1 flex-col gap-1.5 text-sm">
            <li
                v-for="kind in ORDER"
                :key="kind"
                class="flex items-center gap-2"
            >
                <span class="size-2.5 rounded-xs" :class="KIND_FILL[kind]" />
                {{ KIND_LABEL[kind] }}
                <span class="ml-auto font-semibold tabular-nums">
                    {{ counts[kind] }}
                </span>
            </li>
        </ul>
    </div>
</template>
