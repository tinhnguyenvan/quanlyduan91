<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ChevronRight } from '@lucide/vue';
import { computed } from 'vue';
import PageHeader from '@/components/board/PageHeader.vue';
import { useBoard } from '@/composables/useBoard';
import { formatMillions, PAGE, PANEL } from '@/lib/board';
import { index as departmentsIndex } from '@/routes/departments';
import { index as documentsIndex } from '@/routes/documents';
import { index as financeIndex } from '@/routes/finance';
import { index as moreIndex } from '@/routes/more';
import { index as notificationsIndex } from '@/routes/notifications';
import { index as peopleIndex } from '@/routes/people';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Thêm', href: moreIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { unreadCount, income, spent } = useBoard(props.board);

const items = computed(() => [
    {
        title: 'Thông báo',
        href: notificationsIndex(),
        note:
            unreadCount.value > 0
                ? `${unreadCount.value} chưa đọc`
                : 'Đã đọc hết',
    },
    {
        title: 'Tài liệu',
        href: documentsIndex(),
        note: `${props.board.documents.length} tệp`,
    },
    {
        title: 'Thu chi',
        href: financeIndex(),
        note: `Còn ${formatMillions(income.value - spent())}`,
    },
    {
        title: 'Phòng ban',
        href: departmentsIndex(),
        note: `${props.board.departments.length} phòng`,
    },
    {
        title: 'Nhân sự',
        href: peopleIndex(),
        note: `${props.board.members.length} người`,
    },
]);
</script>

<template>
    <Head title="Thêm" />

    <div :class="PAGE">
        <PageHeader title="Thêm" subtitle="Các mục quản lý khác." />

        <nav :class="PANEL" aria-label="Các mục quản lý">
            <Link
                v-for="item in items"
                :key="item.title"
                :href="item.href"
                class="flex items-center justify-between gap-3 border-t py-3.5 font-medium first:border-t-0 first:pt-0 last:pb-0"
            >
                {{ item.title }}
                <span
                    class="flex items-center gap-1 text-sm font-normal text-muted-foreground"
                >
                    {{ item.note }}
                    <ChevronRight class="size-4" />
                </span>
            </Link>
        </nav>
    </div>
</template>
