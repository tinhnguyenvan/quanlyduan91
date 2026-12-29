<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Plus } from '@lucide/vue';
import { computed, ref } from 'vue';
import NewTransactionDialog from '@/components/board/NewTransactionDialog.vue';
import PageHeader from '@/components/board/PageHeader.vue';
import { Button } from '@/components/ui/button';
import { useBoard } from '@/composables/useBoard';
import {
    daysUntil,
    formatDong,
    formatMillions,
    PAGE,
    PANEL,
    ROW,
    shortDate,
} from '@/lib/board';
import { index as financeIndex } from '@/routes/finance';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Thu chi', href: financeIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { transactions, income, spent, addTransaction } = useBoard(props.board);

const dialogOpen = ref(false);
const totalSpent = computed(() => spent());
const remaining = computed(() => income.value - totalSpent.value);
const expenseCount = computed(
    () => transactions.value.filter((item) => item.type === 'chi').length,
);

const tiles = computed(() => [
    {
        key: 'income',
        value: formatMillions(income.value),
        label: 'đã cấp',
        note: 'Tổng các khoản thu',
        text: 'text-emerald-600 dark:text-emerald-400',
        edge: 'md:border-l-emerald-500',
    },
    {
        key: 'spent',
        value: formatMillions(totalSpent.value),
        label: 'đã chi',
        note: `${expenseCount.value} khoản chi`,
        text: 'text-blue-600 dark:text-blue-400',
        edge: 'md:border-l-blue-500',
    },
    {
        key: 'remaining',
        value: formatMillions(remaining.value),
        label: 'còn lại',
        note: remaining.value < 0 ? 'Chi vượt số đã cấp' : 'Có thể chi tiếp',
        text:
            remaining.value < 0
                ? 'text-red-600 dark:text-red-400'
                : 'text-violet-600 dark:text-violet-400',
        edge:
            remaining.value < 0
                ? 'md:border-l-red-500'
                : 'md:border-l-violet-500',
    },
]);

const budgets = computed(() =>
    props.board.projects.map((name) => {
        const budget = props.board.budgets[name] ?? 0;
        const used = spent(name);
        const percent = budget === 0 ? 0 : Math.round((used / budget) * 100);

        return { name, budget, used, percent };
    }),
);

/** Giao dịch mới nhất đứng trước. */
const ordered = computed(() =>
    [...transactions.value].sort(
        (a, b) => daysUntil(b.date) - daysUntil(a.date) || b.id - a.id,
    ),
);
</script>

<template>
    <Head title="Thu chi" />

    <div :class="PAGE">
        <PageHeader
            title="Thu chi"
            subtitle="Ngân sách đã cấp, khoản đã chi và số còn lại."
            :is-sample="board.isSample"
        >
            <Button @click="dialogOpen = true">
                <Plus />
                Ghi khoản mới
            </Button>
        </PageHeader>

        <section
            class="grid grid-cols-3 gap-2.5 md:gap-4"
            aria-label="Tổng hợp thu chi"
        >
            <div
                v-for="tile in tiles"
                :key="tile.key"
                class="flex flex-col gap-1 rounded-2xl bg-card p-3 md:flex-row md:items-center md:gap-3 md:rounded-xl md:border md:border-l-4 md:p-4 dark:max-md:bg-zinc-900"
                :class="tile.edge"
            >
                <span
                    class="text-[17px] leading-tight font-bold tabular-nums md:text-2xl"
                    :class="tile.text"
                >
                    {{ tile.value }}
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
            </div>
        </section>

        <section :class="PANEL">
            <div class="mb-1 flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-semibold">Ngân sách theo dự án</h2>
                <span class="text-sm text-muted-foreground">
                    Đã chi so với ngân sách duyệt
                </span>
            </div>
            <div
                v-for="row in budgets"
                :key="row.name"
                class="grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-1.5 border-t py-3 first:border-t-0 last:pb-0 md:grid-cols-[14rem_minmax(0,1fr)_auto]"
            >
                <div>
                    <p class="font-medium">{{ row.name }}</p>
                    <p class="text-sm text-muted-foreground">
                        Ngân sách {{ formatMillions(row.budget) }} ₫
                    </p>
                </div>
                <div
                    class="col-span-2 row-start-2 h-2 overflow-hidden rounded-full bg-muted md:col-span-1 md:col-start-2 md:row-start-1"
                    role="img"
                    :aria-label="`Đã chi ${row.percent}%`"
                >
                    <div
                        class="h-full rounded-full"
                        :class="
                            row.percent >= 80
                                ? 'bg-amber-500'
                                : 'bg-emerald-500'
                        "
                        :style="{ width: `${Math.min(100, row.percent)}%` }"
                    />
                </div>
                <div
                    class="col-start-2 row-start-1 text-sm whitespace-nowrap text-muted-foreground tabular-nums md:col-start-3"
                >
                    {{ formatMillions(row.used) }} · {{ row.percent }}%
                </div>
            </div>
        </section>

        <section :class="PANEL">
            <h2 class="mb-3 font-semibold">Giao dịch</h2>
            <div v-for="item in ordered" :key="item.id" :class="ROW">
                <div class="min-w-0">
                    <p class="font-medium break-words">{{ item.note }}</p>
                    <p class="text-sm text-muted-foreground">
                        {{ item.project }} · {{ shortDate(item.date) }}
                    </p>
                </div>
                <span
                    class="shrink-0 font-semibold whitespace-nowrap tabular-nums"
                    :class="
                        item.type === 'thu'
                            ? 'text-emerald-600 dark:text-emerald-400'
                            : ''
                    "
                >
                    {{ item.type === 'thu' ? '+' : '−'
                    }}{{ formatDong(item.amount) }}
                </span>
            </div>
        </section>
    </div>

    <NewTransactionDialog
        v-model:open="dialogOpen"
        :projects="board.projects"
        @create="addTransaction"
    />
</template>
