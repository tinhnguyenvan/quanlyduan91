<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/components/board/PageHeader.vue';
import PersonAvatar from '@/components/board/PersonAvatar.vue';
import { Button } from '@/components/ui/button';
import { useBoard } from '@/composables/useBoard';
import { formatMillions, PAGE, PANEL, shortDate } from '@/lib/board';
import { index as projectsIndex } from '@/routes/projects';
import { index as tasksIndex } from '@/routes/tasks';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dự án', href: projectsIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { tasks, countByKind, spent } = useBoard(props.board);

const cards = computed(() =>
    props.board.projects.map((name) => {
        const all = tasks.value.filter((task) => task.project === name);
        const done = countByKind(all, 'done');
        const lastDue = all
            .map((task) => task.due)
            .sort()
            .pop();

        return {
            name,
            total: all.length,
            done,
            late: countByKind(all, 'late'),
            percent:
                all.length === 0 ? 0 : Math.round((done / all.length) * 100),
            lastDue: lastDue ? shortDate(lastDue) : null,
            people: [...new Set(all.map((task) => task.assignee))],
            spent: spent(name),
            budget: props.board.budgets[name] ?? 0,
        };
    }),
);
</script>

<template>
    <Head title="Dự án" />

    <div :class="PAGE">
        <PageHeader
            title="Dự án"
            subtitle="Tiến độ, hạn cuối, ngân sách và người tham gia của từng dự án."
            :is-sample="board.isSample"
        />

        <div class="grid gap-4 md:gap-5 lg:grid-cols-2">
            <section v-for="card in cards" :key="card.name" :class="PANEL">
                <div
                    class="mb-3 flex flex-wrap items-center justify-between gap-2"
                >
                    <h2 class="font-semibold">{{ card.name }}</h2>
                    <span
                        v-if="card.late > 0"
                        class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600 dark:bg-red-950/40 dark:text-red-400"
                    >
                        {{ card.late }} việc trễ hạn
                    </span>
                    <span
                        v-else
                        class="rounded-full bg-muted px-2.5 py-0.5 text-xs font-semibold text-emerald-600 dark:text-emerald-400"
                    >
                        Đúng tiến độ
                    </span>
                </div>

                <div
                    class="h-2 overflow-hidden rounded-full bg-muted"
                    role="img"
                    :aria-label="`Hoàn thành ${card.percent}%`"
                >
                    <div
                        class="h-full rounded-full bg-emerald-500"
                        :style="{ width: `${card.percent}%` }"
                    />
                </div>

                <dl
                    class="mt-3 flex flex-wrap gap-x-5 gap-y-1 text-sm text-muted-foreground"
                >
                    <div>
                        <dd
                            class="inline font-semibold text-foreground tabular-nums"
                        >
                            {{ card.percent }}%
                        </dd>
                        <dt class="inline">hoàn thành</dt>
                    </div>
                    <div>
                        <dd
                            class="inline font-semibold text-foreground tabular-nums"
                        >
                            {{ card.done }}/{{ card.total }}
                        </dd>
                        <dt class="inline">việc xong</dt>
                    </div>
                    <div v-if="card.lastDue">
                        <dt class="inline">Hạn cuối</dt>
                        <dd
                            class="inline font-semibold text-foreground tabular-nums"
                        >
                            {{ card.lastDue }}
                        </dd>
                    </div>
                </dl>
                <p class="mt-1 text-sm text-muted-foreground">
                    Đã chi
                    <span class="font-semibold text-foreground tabular-nums">
                        {{ formatMillions(card.spent) }}
                    </span>
                    trên ngân sách {{ formatMillions(card.budget) }} ₫
                </p>

                <div
                    class="mt-3 flex flex-wrap items-center justify-between gap-3"
                >
                    <div class="flex flex-wrap gap-1.5">
                        <PersonAvatar
                            v-for="person in card.people"
                            :key="person"
                            :name="person"
                        />
                    </div>
                    <Button as-child variant="outline" size="sm">
                        <Link :href="tasksIndex()">Xem công việc</Link>
                    </Button>
                </div>
            </section>
        </div>
    </div>
</template>
