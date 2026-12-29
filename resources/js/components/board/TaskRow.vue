<script setup lang="ts">
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import {
    dueText,
    isDueToday,
    KIND_LABEL,
    KIND_TEXT,
    taskKind,
} from '@/lib/board';
import type { Task } from '@/types';

const props = defineProps<{
    task: Task;
}>();

const emit = defineEmits<{
    complete: [id: number];
    reopen: [id: number];
}>();

const kind = computed(() => taskKind(props.task));
const dueToday = computed(() => isDueToday(props.task));

/** Việc quá hạn, hạn hôm nay hoặc đã xong thì nhãn nói thẳng mốc thời gian. */
const showsDate = computed(
    () => kind.value === 'late' || kind.value === 'done' || dueToday.value,
);

const pillText = computed(() =>
    showsDate.value ? dueText(props.task) : KIND_LABEL[kind.value],
);

const pillClass = computed(() => {
    if (kind.value === 'late') {
        return `${KIND_TEXT.late} md:bg-red-50 dark:md:bg-red-950/40`;
    }

    if (dueToday.value) {
        return 'text-amber-700 md:bg-amber-50 dark:text-amber-400 dark:md:bg-amber-950/40';
    }

    if (kind.value === 'review') {
        return `${KIND_TEXT.review} md:bg-violet-50 dark:md:bg-violet-950/40`;
    }

    return `${KIND_TEXT[kind.value]} md:bg-muted`;
});

const meta = computed(() => {
    const parts = [
        props.task.project,
        props.task.department,
        props.task.assignee,
    ];

    if (!showsDate.value) {
        parts.push(dueText(props.task));
    }

    return parts.join(' · ');
});

const actionLabel = computed(() => {
    if (kind.value === 'done') {
        return 'Mở lại';
    }

    return props.task.status === 'review' ? 'Duyệt' : 'Xong';
});

function act(): void {
    if (kind.value === 'done') {
        emit('reopen', props.task.id);
    } else {
        emit('complete', props.task.id);
    }
}
</script>

<template>
    <div
        class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-3 gap-y-0.5 border-t py-3 first:border-t-0 first:pt-0 last:pb-0 md:flex"
    >
        <div class="min-w-0 md:flex-1">
            <p
                class="font-medium break-words"
                :class="{
                    'text-muted-foreground line-through': kind === 'done',
                }"
            >
                {{ task.title }}
            </p>
            <p class="text-sm text-muted-foreground">{{ meta }}</p>
        </div>
        <span
            class="col-start-1 row-start-2 justify-self-start text-sm font-medium whitespace-nowrap md:rounded-full md:px-2.5 md:py-0.5 md:text-xs md:font-semibold"
            :class="pillClass"
        >
            {{ pillText }}
        </span>
        <Button
            variant="outline"
            size="sm"
            class="col-start-2 row-span-2 row-start-1 rounded-full max-md:border-0 max-md:bg-primary/10 max-md:font-semibold max-md:text-primary max-md:shadow-none"
            @click="act"
        >
            {{ actionLabel }}
        </Button>
    </div>
</template>
