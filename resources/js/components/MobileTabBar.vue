<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    CalendarDays,
    CircleEllipsis,
    FolderKanban,
    LayoutGrid,
    ListChecks,
} from '@lucide/vue';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { dashboard } from '@/routes';
import { index as calendarIndex } from '@/routes/calendar';
import { index as moreIndex } from '@/routes/more';
import { index as projectsIndex } from '@/routes/projects';
import { index as tasksIndex } from '@/routes/tasks';
import type { NavItem } from '@/types';

const tabs: NavItem[] = [
    { title: 'Tổng quan', href: dashboard(), icon: LayoutGrid },
    { title: 'Công việc', href: tasksIndex(), icon: ListChecks },
    { title: 'Dự án', href: projectsIndex(), icon: FolderKanban },
    { title: 'Lịch', href: calendarIndex(), icon: CalendarDays },
];
const more: NavItem = {
    title: 'Thêm',
    href: moreIndex(),
    icon: CircleEllipsis,
};

const { isCurrentUrl } = useCurrentUrl();

/** Trang không thuộc bốn tab đầu thì thuộc về tab "Thêm". */
function isActive(item: NavItem): boolean {
    if (item !== more) {
        return isCurrentUrl(item.href);
    }

    return !tabs.some((tab) => isCurrentUrl(tab.href));
}
</script>

<template>
    <nav
        aria-label="Chuyển trang"
        class="fixed inset-x-0 bottom-0 z-20 grid grid-cols-5 border-t bg-background/85 pt-1.5 pb-[calc(0.375rem+env(safe-area-inset-bottom))] backdrop-blur-xl md:hidden"
    >
        <Link
            v-for="item in [...tabs, more]"
            :key="item.title"
            :href="item.href"
            class="flex flex-col items-center gap-0.5 text-[10px] font-medium whitespace-nowrap"
            :class="isActive(item) ? 'text-primary' : 'text-muted-foreground'"
            :aria-current="isActive(item) ? 'page' : undefined"
        >
            <component :is="item.icon" class="size-6" />
            {{ item.title }}
        </Link>
    </nav>
</template>
