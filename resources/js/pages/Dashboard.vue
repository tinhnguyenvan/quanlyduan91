<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import { computed, ref } from 'vue';
import NewTaskDialog from '@/components/board/NewTaskDialog.vue';
import ProgressDonut from '@/components/board/ProgressDonut.vue';
import TaskRow from '@/components/board/TaskRow.vue';
import { Button } from '@/components/ui/button';
import { useBoard } from '@/composables/useBoard';
import type { LoadGroup } from '@/composables/useBoard';
import { KIND_FILL, KIND_LABEL, PAGE, PANEL } from '@/lib/board';
import { dashboard } from '@/routes';
import { index as tasksIndex } from '@/routes/tasks';
import type { Board, TaskKind } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Tổng quan',
                href: dashboard(),
            },
        ],
    },
});

const props = defineProps<{
    board: Board;
}>();

const {
    tasks,
    open,
    done,
    late,
    dueToday,
    inReview,
    attention,
    mostOverdueDays,
    kindCounts,
    percentDone,
    lastSevenDays,
    loads,
    complete,
    reopen,
    add,
} = useBoard(props.board);

const dialogOpen = ref(false);
const group = ref<LoadGroup>('department');
const loadRows = computed(() => loads(group.value));

const OPEN_KINDS: TaskKind[] = ['late', 'doing', 'review', 'todo'];
const GROUPS: { value: LoadGroup; label: string }[] = [
    { value: 'department', label: 'Phòng ban' },
    { value: 'assignee', label: 'Nhân sự' },
];

const greeting = computed(() => {
    const hour = new Date().getHours();

    if (hour < 11) {
        return 'Chào buổi sáng';
    }

    if (hour < 14) {
        return 'Chào buổi trưa';
    }

    return hour < 18 ? 'Chào buổi chiều' : 'Chào buổi tối';
});

const dateLine = new Date().toLocaleDateString('vi-VN', {
    weekday: 'long',
    day: 'numeric',
    month: 'long',
});

const summaryLine = computed(() =>
    attention.value.length > 0
        ? `Hôm nay có ${attention.value.length} việc cần bạn xem.`
        : 'Hôm nay không có việc nào cần xử lý gấp.',
);

const tasksUrl = tasksIndex().url;

const tiles = computed(() => [
    {
        key: 'late',
        count: late.value.length,
        label: 'việc quá hạn',
        note:
            late.value.length > 0
                ? `Trễ nhất ${mostOverdueDays.value} ngày`
                : 'Không có việc trễ hạn',
        href: `${tasksUrl}?filter=late`,
        text: 'text-red-600 dark:text-red-400',
        edge: 'md:border-l-red-500',
    },
    {
        key: 'today',
        count: dueToday.value.length,
        label: 'việc hạn hôm nay',
        note:
            dueToday.value.length > 0
                ? 'Cần xong trước cuối ngày'
                : 'Không có việc đến hạn',
        href: tasksUrl,
        text: 'text-amber-700 dark:text-amber-400',
        edge: 'md:border-l-amber-500',
    },
    {
        key: 'review',
        count: inReview.value.length,
        label: 'việc chờ duyệt',
        note:
            inReview.value.length > 0
                ? 'Bấm để xem và duyệt'
                : 'Không có gì chờ duyệt',
        href: `${tasksUrl}?filter=review`,
        text: 'text-violet-600 dark:text-violet-400',
        edge: 'md:border-l-violet-500',
    },
]);

const weekMax = computed(() =>
    Math.max(1, ...lastSevenDays.value.map((day) => day.count)),
);
const weekTotal = computed(() =>
    lastSevenDays.value.reduce((sum, day) => sum + day.count, 0),
);
</script>

<template>
    <Head title="Tổng quan" />

    <div :class="PAGE">
        <header class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1
                    class="text-3xl font-bold tracking-tight md:text-2xl md:font-semibold"
                >
                    {{ greeting }}
                </h1>
                <p class="mt-1 text-muted-foreground">
                    <span class="first-letter:uppercase">{{ dateLine }}</span>.
                    {{ summaryLine }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <span
                    v-if="board.isSample"
                    class="rounded-full border border-dashed px-2.5 py-0.5 text-xs text-muted-foreground"
                >
                    Dữ liệu mẫu
                </span>
                <Button @click="dialogOpen = true">
                    <Plus />
                    Việc mới
                </Button>
            </div>
        </header>

        <section
            class="grid grid-cols-3 gap-2.5 md:gap-4"
            aria-label="Cần xử lý"
        >
            <Link
                v-for="tile in tiles"
                :key="tile.key"
                :href="tile.href"
                class="flex flex-col gap-1 rounded-2xl bg-card p-3 md:flex-row md:items-center md:gap-3 md:rounded-xl md:border md:border-l-4 md:p-4 dark:max-md:bg-zinc-900"
                :class="tile.count > 0 ? tile.edge : ''"
            >
                <span
                    class="text-3xl leading-none font-bold tabular-nums"
                    :class="
                        tile.count > 0 ? tile.text : 'text-muted-foreground'
                    "
                >
                    {{ tile.count }}
                </span>
                <span>
                    <span
                        class="block text-[13px] leading-tight font-medium max-md:text-muted-foreground md:text-sm md:font-semibold"
                    >
                        {{ tile.label }}
                    </span>
                    <span class="hidden text-sm text-muted-foreground md:block">
                        {{ tile.note }}
                    </span>
                </span>
            </Link>
        </section>

        <div class="grid items-start gap-4 md:gap-5 lg:grid-cols-[1.6fr_1fr]">
            <section :class="PANEL">
                <div class="mb-3 flex items-center justify-between gap-3">
                    <h2 class="font-semibold">Việc cần chú ý</h2>
                    <Link
                        :href="tasksUrl"
                        class="text-sm font-medium text-primary"
                    >
                        Xem tất cả công việc
                    </Link>
                </div>
                <div v-if="attention.length > 0">
                    <TaskRow
                        v-for="task in attention"
                        :key="task.id"
                        :task="task"
                        @complete="complete"
                        @reopen="reopen"
                    />
                </div>
                <p v-else class="text-muted-foreground">
                    Mọi việc đang đúng hạn.
                </p>
            </section>

            <div class="flex min-w-0 flex-col gap-4 md:gap-5">
                <section :class="PANEL">
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <h2 class="font-semibold">Tiến độ chung</h2>
                        <span
                            class="text-sm text-muted-foreground tabular-nums"
                        >
                            {{ done.length }}/{{ tasks.length }} việc
                        </span>
                    </div>
                    <ProgressDonut
                        :counts="kindCounts"
                        :percent="percentDone"
                    />
                </section>

                <section :class="PANEL">
                    <div class="mb-3 flex items-center justify-between gap-3">
                        <h2 class="font-semibold">Việc xong trong 7 ngày</h2>
                        <span
                            class="text-sm text-muted-foreground tabular-nums"
                        >
                            {{ weekTotal }} việc
                        </span>
                    </div>
                    <div class="grid h-28 grid-cols-7 items-end gap-2 border-b">
                        <div
                            v-for="day in lastSevenDays"
                            :key="day.date"
                            class="flex h-full flex-col items-center justify-end gap-0.5 text-xs text-muted-foreground tabular-nums"
                        >
                            {{ day.count }}
                            <div
                                class="min-h-0.5 w-full max-w-7 rounded-t bg-emerald-500"
                                :class="{ 'opacity-50': !day.isToday }"
                                :style="{
                                    height: `${Math.round((day.count / weekMax) * 80)}%`,
                                }"
                            />
                        </div>
                    </div>
                    <div
                        class="mt-1.5 grid grid-cols-7 gap-2 text-center text-xs text-muted-foreground"
                    >
                        <span
                            v-for="day in lastSevenDays"
                            :key="day.date"
                            :class="{
                                'font-semibold text-foreground': day.isToday,
                            }"
                        >
                            {{ day.label }}
                        </span>
                    </div>
                </section>
            </div>
        </div>

        <section :class="PANEL">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold">Việc đang chạy</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ open.length }} việc chưa xong<template
                            v-if="late.length > 0"
                        >
                            · {{ late.length }} quá hạn</template
                        >
                    </p>
                </div>
                <div
                    class="flex rounded-lg bg-muted p-0.5 max-md:w-full"
                    role="group"
                    aria-label="Nhóm theo"
                >
                    <button
                        v-for="option in GROUPS"
                        :key="option.value"
                        type="button"
                        class="flex-1 rounded-md px-3 py-1 text-sm font-medium whitespace-nowrap"
                        :class="
                            group === option.value
                                ? 'bg-background font-semibold shadow-sm'
                                : 'text-muted-foreground'
                        "
                        :aria-pressed="group === option.value"
                        @click="group = option.value"
                    >
                        {{ option.label }}
                    </button>
                </div>
            </div>

            <div
                class="mb-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted-foreground"
            >
                <span
                    v-for="kind in OPEN_KINDS"
                    :key="kind"
                    class="inline-flex items-center gap-1.5"
                >
                    <span
                        class="size-2.5 rounded-xs"
                        :class="KIND_FILL[kind]"
                    />
                    {{ KIND_LABEL[kind] }}
                </span>
            </div>

            <div
                v-for="row in loadRows"
                :key="row.name"
                class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-1.5 border-t py-3 first:border-t-0 last:pb-0 md:grid-cols-[11rem_minmax(0,1fr)_auto]"
            >
                <div>
                    <p class="font-medium">{{ row.name }}</p>
                    <p class="text-sm text-muted-foreground">
                        <template v-if="group === 'department'">
                            {{ row.people }} người đang làm
                        </template>
                        <template v-else>
                            {{ row.department ?? 'Chưa có việc' }}
                        </template>
                    </p>
                </div>
                <div
                    class="col-span-2 row-start-2 md:col-span-1 md:col-start-2 md:row-start-1"
                >
                    <div
                        v-if="row.total > 0"
                        class="flex h-3 gap-0.5 overflow-hidden rounded-full"
                        :style="{ width: `${row.widthPercent}%` }"
                    >
                        <div
                            v-for="segment in row.segments"
                            :key="segment.kind"
                            :class="KIND_FILL[segment.kind]"
                            :style="{ flex: segment.count }"
                            :title="`${KIND_LABEL[segment.kind]}: ${segment.count}`"
                        />
                    </div>
                </div>
                <div
                    class="col-start-2 row-start-1 flex items-center gap-2 text-sm whitespace-nowrap text-muted-foreground tabular-nums md:col-start-3"
                >
                    {{ row.total }} việc
                    <span
                        v-if="row.late > 0"
                        class="rounded-full bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-600 dark:bg-red-950/40 dark:text-red-400"
                    >
                        {{ row.late }} quá hạn
                    </span>
                </div>
            </div>
        </section>
    </div>

    <NewTaskDialog
        v-model:open="dialogOpen"
        :projects="board.projects"
        :departments="board.departments"
        :people="board.people"
        @create="add"
    />
</template>
