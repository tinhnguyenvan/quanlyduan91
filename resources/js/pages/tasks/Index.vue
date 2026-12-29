<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import { computed, onMounted, ref } from 'vue';
import NewTaskDialog from '@/components/board/NewTaskDialog.vue';
import TaskRow from '@/components/board/TaskRow.vue';
import { Button } from '@/components/ui/button';
import { useBoard } from '@/composables/useBoard';
import { daysUntil, KIND_LABEL, PAGE, PANEL, taskKind } from '@/lib/board';
import { index as tasksIndex } from '@/routes/tasks';
import type { Board, TaskKind } from '@/types';

type Filter = 'all' | TaskKind;

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Công việc',
                href: tasksIndex(),
            },
        ],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { tasks, kindCounts, complete, reopen, add } = useBoard(props.board);

const FILTERS: Filter[] = ['all', 'late', 'doing', 'review', 'todo', 'done'];
const filter = ref<Filter>('all');
const dialogOpen = ref(false);

onMounted(() => {
    const wanted = new URLSearchParams(window.location.search).get('filter');
    const match = FILTERS.find((value) => value === wanted);

    if (match) {
        filter.value = match;
    }
});

function label(value: Filter): string {
    return value === 'all' ? 'Tất cả' : KIND_LABEL[value];
}

function count(value: Filter): number {
    return value === 'all' ? tasks.value.length : kindCounts.value[value];
}

/** Việc chưa xong đứng trước, trong đó việc gần hạn nhất lên đầu. */
const visible = computed(() =>
    tasks.value
        .filter(
            (task) => filter.value === 'all' || taskKind(task) === filter.value,
        )
        .sort(
            (a, b) =>
                Number(a.status === 'done') - Number(b.status === 'done') ||
                daysUntil(a.due) - daysUntil(b.due),
        ),
);
</script>

<template>
    <Head title="Công việc" />

    <div :class="PAGE">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <h1
                class="text-3xl font-bold tracking-tight md:text-2xl md:font-semibold"
            >
                Công việc
            </h1>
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

        <section :class="PANEL">
            <div
                class="-mx-4 mb-3 flex [scrollbar-width:none] gap-1.5 overflow-x-auto px-4 md:mx-0 md:flex-wrap md:px-0"
                role="group"
                aria-label="Lọc theo trạng thái"
            >
                <button
                    v-for="value in FILTERS"
                    :key="value"
                    type="button"
                    class="shrink-0 rounded-full px-3 py-1 text-sm font-medium"
                    :class="
                        filter === value
                            ? 'bg-primary/10 font-semibold text-primary'
                            : 'bg-muted text-muted-foreground'
                    "
                    :aria-pressed="filter === value"
                    @click="filter = value"
                >
                    {{ label(value) }}
                    <span class="tabular-nums">{{ count(value) }}</span>
                </button>
            </div>

            <div v-if="visible.length > 0">
                <TaskRow
                    v-for="task in visible"
                    :key="task.id"
                    :task="task"
                    @complete="complete"
                    @reopen="reopen"
                />
            </div>
            <p v-else class="text-muted-foreground">
                Không có việc nào ở trạng thái này.
            </p>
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
