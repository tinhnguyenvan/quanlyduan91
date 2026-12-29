<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import PageHeader from '@/components/board/PageHeader.vue';
import PersonAvatar from '@/components/board/PersonAvatar.vue';
import { useBoard } from '@/composables/useBoard';
import { PAGE, PANEL, ROW } from '@/lib/board';
import { index as peopleIndex } from '@/routes/people';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Nhân sự', href: peopleIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { open, countByKind } = useBoard(props.board);

const rows = computed(() =>
    props.board.members.map((member) => {
        const mine = open.value.filter((task) => task.assignee === member.name);

        return {
            ...member,
            open: mine.length,
            late: countByKind(mine, 'late'),
        };
    }),
);
</script>

<template>
    <Head title="Nhân sự" />

    <div :class="PAGE">
        <PageHeader
            title="Nhân sự"
            subtitle="Vai trò và khối lượng việc của từng người."
            :is-sample="board.isSample"
        />

        <section :class="PANEL">
            <div class="mb-3 flex items-center justify-between gap-3">
                <h2 class="font-semibold">Danh sách</h2>
                <span class="text-sm text-muted-foreground tabular-nums">
                    {{ rows.length }} người
                </span>
            </div>
            <div v-for="person in rows" :key="person.name" :class="ROW">
                <div class="flex min-w-0 items-center gap-3">
                    <PersonAvatar :name="person.name" />
                    <div class="min-w-0">
                        <p class="font-medium">{{ person.name }}</p>
                        <p class="text-sm break-words text-muted-foreground">
                            {{ person.role }} · {{ person.department }}
                            <span class="max-md:hidden">
                                · {{ person.email }}</span
                            >
                        </p>
                    </div>
                </div>
                <span
                    v-if="person.late > 0"
                    class="shrink-0 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap text-red-600 dark:bg-red-950/40 dark:text-red-400"
                >
                    {{ person.open }} việc · {{ person.late }} quá hạn
                </span>
                <span
                    v-else
                    class="shrink-0 text-sm whitespace-nowrap text-muted-foreground tabular-nums"
                >
                    {{
                        person.open > 0
                            ? `${person.open} việc đang mở`
                            : 'Chưa có việc'
                    }}
                </span>
            </div>
        </section>
    </div>
</template>
