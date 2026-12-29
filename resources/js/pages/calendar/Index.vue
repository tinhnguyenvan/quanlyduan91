<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PageHeader from '@/components/board/PageHeader.vue';
import TaskRow from '@/components/board/TaskRow.vue';
import { Button } from '@/components/ui/button';
import { useBoard } from '@/composables/useBoard';
import {
    isoFromToday,
    KIND_BORDER,
    KIND_FILL,
    PAGE,
    PANEL,
    shortDate,
    startOfToday,
    taskKind,
    toIsoDate,
} from '@/lib/board';
import { index as calendarIndex } from '@/routes/calendar';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Lịch biểu', href: calendarIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { tasks, complete, reopen } = useBoard(props.board);

const WEEKDAYS = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];
const todayIso = isoFromToday(0);
const monthOffset = ref(0);
const selected = ref(todayIso);

const firstDay = computed(() => {
    const date = startOfToday();
    date.setDate(1);
    date.setMonth(date.getMonth() + monthOffset.value);

    return date;
});

const monthTitle = computed(
    () =>
        `Tháng ${firstDay.value.getMonth() + 1} năm ${firstDay.value.getFullYear()}`,
);

/** Số ô trống trước ngày 1, tuần bắt đầu từ thứ Hai. */
const leadingBlanks = computed(() => (firstDay.value.getDay() + 6) % 7);

const days = computed(() => {
    const year = firstDay.value.getFullYear();
    const month = firstDay.value.getMonth();
    const count = new Date(year, month + 1, 0).getDate();

    return Array.from({ length: count }, (_, index) => {
        const iso = toIsoDate(new Date(year, month, index + 1));

        return {
            iso,
            number: index + 1,
            tasks: tasks.value.filter((task) => task.due === iso),
        };
    });
});

const selectedTasks = computed(() =>
    tasks.value.filter((task) => task.due === selected.value),
);

function goToToday(): void {
    monthOffset.value = 0;
    selected.value = todayIso;
}
</script>

<template>
    <Head title="Lịch biểu" />

    <div :class="PAGE">
        <PageHeader
            title="Lịch biểu"
            subtitle="Hạn hoàn thành của các việc theo ngày trong tháng."
            :is-sample="board.isSample"
        />

        <section :class="PANEL">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-semibold">{{ monthTitle }}</h2>
                <div class="flex gap-1.5 max-md:w-full">
                    <Button
                        variant="outline"
                        size="sm"
                        class="max-md:flex-1"
                        @click="monthOffset -= 1"
                    >
                        Tháng trước
                    </Button>
                    <Button
                        variant="outline"
                        size="sm"
                        class="max-md:flex-1"
                        @click="goToToday"
                    >
                        Hôm nay
                    </Button>
                    <Button
                        variant="outline"
                        size="sm"
                        class="max-md:flex-1"
                        @click="monthOffset += 1"
                    >
                        Tháng sau
                    </Button>
                </div>
            </div>

            <div
                class="mb-1.5 grid grid-cols-7 gap-1.5 text-center text-xs text-muted-foreground"
                aria-hidden="true"
            >
                <span v-for="weekday in WEEKDAYS" :key="weekday">
                    {{ weekday }}
                </span>
            </div>

            <div class="grid grid-cols-7 gap-1.5">
                <span v-for="blank in leadingBlanks" :key="`blank-${blank}`" />
                <button
                    v-for="day in days"
                    :key="day.iso"
                    type="button"
                    class="flex min-h-12 min-w-0 flex-col items-center gap-1 rounded-lg py-1 text-left md:min-h-24 md:items-stretch md:border md:p-1.5"
                    :class="
                        day.iso === selected
                            ? 'bg-primary/10 md:border-primary md:bg-transparent md:ring-1 md:ring-primary'
                            : ''
                    "
                    :aria-pressed="day.iso === selected"
                    :aria-label="`Ngày ${day.number}, ${day.tasks.length} việc`"
                    @click="selected = day.iso"
                >
                    <span
                        class="rounded-full px-2 py-0.5 text-[15px] font-medium tabular-nums md:self-start md:text-xs md:font-semibold"
                        :class="
                            day.iso === todayIso
                                ? 'bg-primary text-primary-foreground'
                                : ''
                        "
                    >
                        {{ day.number }}
                    </span>
                    <span class="hidden min-w-0 flex-col gap-0.5 md:flex">
                        <span
                            v-for="task in day.tasks.slice(0, 2)"
                            :key="task.id"
                            class="truncate border-l-[3px] pl-1.5 text-[11px] text-muted-foreground"
                            :class="KIND_BORDER[taskKind(task)]"
                        >
                            {{ task.title }}
                        </span>
                        <span
                            v-if="day.tasks.length > 2"
                            class="pl-2 text-[11px] text-muted-foreground"
                        >
                            +{{ day.tasks.length - 2 }} việc
                        </span>
                    </span>
                    <span class="flex gap-0.5 md:hidden">
                        <span
                            v-for="task in day.tasks.slice(0, 4)"
                            :key="task.id"
                            class="size-1.5 rounded-full"
                            :class="KIND_FILL[taskKind(task)]"
                        />
                    </span>
                </button>
            </div>
        </section>

        <section :class="PANEL">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="font-semibold">
                    Việc đến hạn ngày {{ shortDate(selected) }}
                </h2>
                <span class="text-sm text-muted-foreground tabular-nums">
                    {{ selectedTasks.length }} việc
                </span>
            </div>
            <div v-if="selectedTasks.length > 0">
                <TaskRow
                    v-for="task in selectedTasks"
                    :key="task.id"
                    :task="task"
                    @complete="complete"
                    @reopen="reopen"
                />
            </div>
            <p v-else class="text-muted-foreground">
                Không có việc nào đến hạn ngày này.
            </p>
        </section>
    </div>
</template>
