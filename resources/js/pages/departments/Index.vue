<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/components/board/PageHeader.vue';
import PersonAvatar from '@/components/board/PersonAvatar.vue';
import StackedBar from '@/components/board/StackedBar.vue';
import { useBoard } from '@/composables/useBoard';
import { PAGE, PANEL } from '@/lib/board';
import { index as departmentsIndex } from '@/routes/departments';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Phòng ban', href: departmentsIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { open, done, countByKind } = useBoard(props.board);

const cards = computed(() =>
    props.board.departments.map((name) => {
        const mine = open.value.filter((task) => task.department === name);

        return {
            name,
            head: props.board.heads[name] ?? 'Chưa phân công',
            members: props.board.members.filter(
                (member) => member.department === name,
            ),
            open: mine,
            late: countByKind(mine, 'late'),
            done: done.value.filter((task) => task.department === name).length,
        };
    }),
);
</script>

<template>
    <Head title="Phòng ban" />

    <div :class="PAGE">
        <PageHeader
            title="Phòng ban"
            subtitle="Người phụ trách, thành viên và khối lượng việc của từng phòng."
            :is-sample="board.isSample"
        />

        <div class="grid gap-4 md:grid-cols-2 md:gap-5 xl:grid-cols-3">
            <section v-for="card in cards" :key="card.name" :class="PANEL">
                <div class="mb-2 flex items-center justify-between gap-2">
                    <h2 class="font-semibold">{{ card.name }}</h2>
                    <span
                        v-if="card.late > 0"
                        class="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-600 dark:bg-red-950/40 dark:text-red-400"
                    >
                        {{ card.late }} quá hạn
                    </span>
                </div>
                <p class="text-sm text-muted-foreground">
                    Phụ trách
                    <span class="font-semibold text-foreground">{{
                        card.head
                    }}</span>
                    · {{ card.members.length }} thành viên
                </p>
                <div class="mt-3 flex flex-wrap gap-1.5">
                    <PersonAvatar
                        v-for="member in card.members"
                        :key="member.name"
                        :name="member.name"
                    />
                </div>
                <StackedBar :tasks="card.open" class="mt-4" />
                <p class="mt-2 text-sm text-muted-foreground tabular-nums">
                    <span class="font-semibold text-foreground">{{
                        card.open.length
                    }}</span>
                    việc đang mở ·
                    <span class="font-semibold text-foreground">{{
                        card.done
                    }}</span>
                    việc đã xong
                </p>
            </section>
        </div>
    </div>
</template>
