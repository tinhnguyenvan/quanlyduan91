<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    Bell,
    Building2,
    CalendarDays,
    FileText,
    FolderKanban,
    LayoutGrid,
    ListChecks,
    Users,
    Wallet,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as calendarIndex } from '@/routes/calendar';
import { index as departmentsIndex } from '@/routes/departments';
import { index as documentsIndex } from '@/routes/documents';
import { index as financeIndex } from '@/routes/finance';
import { index as notificationsIndex } from '@/routes/notifications';
import { index as peopleIndex } from '@/routes/people';
import { index as projectsIndex } from '@/routes/projects';
import { index as tasksIndex } from '@/routes/tasks';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    { title: 'Tổng quan', href: dashboard(), icon: LayoutGrid },
    { title: 'Công việc', href: tasksIndex(), icon: ListChecks },
    { title: 'Dự án', href: projectsIndex(), icon: FolderKanban },
    { title: 'Lịch biểu', href: calendarIndex(), icon: CalendarDays },
    { title: 'Thông báo', href: notificationsIndex(), icon: Bell },
];

const manageNavItems: NavItem[] = [
    { title: 'Tài liệu', href: documentsIndex(), icon: FileText },
    { title: 'Thu chi', href: financeIndex(), icon: Wallet },
    { title: 'Phòng ban', href: departmentsIndex(), icon: Building2 },
    { title: 'Nhân sự', href: peopleIndex(), icon: Users },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
            <NavMain label="Quản lý" :items="manageNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
