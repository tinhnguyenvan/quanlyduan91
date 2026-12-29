<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import PageHeader from '@/components/board/PageHeader.vue';
import { Button } from '@/components/ui/button';
import { useBoard } from '@/composables/useBoard';
import { KIND_FILL, PAGE, PANEL, ROW } from '@/lib/board';
import { index as notificationsIndex } from '@/routes/notifications';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Thông báo', href: notificationsIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const { notifications, unreadCount, markRead, markAllRead } = useBoard(
    props.board,
);
</script>

<template>
    <Head title="Thông báo" />

    <div :class="PAGE">
        <PageHeader
            title="Thông báo"
            subtitle="Việc trễ hạn, đến hạn, chờ duyệt và vừa hoàn thành."
            :is-sample="board.isSample"
        >
            <Button
                variant="outline"
                size="sm"
                :disabled="unreadCount === 0"
                @click="markAllRead"
            >
                Đánh dấu tất cả đã đọc
            </Button>
        </PageHeader>

        <section :class="PANEL">
            <div v-if="notifications.length > 0">
                <div v-for="note in notifications" :key="note.id" :class="ROW">
                    <div class="flex min-w-0 items-start gap-2.5">
                        <span
                            class="mt-2 size-2 shrink-0 rounded-full"
                            :class="
                                note.read ? 'bg-border' : KIND_FILL[note.kind]
                            "
                        />
                        <div class="min-w-0">
                            <p
                                class="break-words"
                                :class="
                                    note.read
                                        ? 'text-muted-foreground'
                                        : 'font-medium'
                                "
                            >
                                {{ note.title }}
                            </p>
                            <p class="text-sm text-muted-foreground">
                                {{ note.detail }}
                            </p>
                        </div>
                    </div>
                    <span
                        v-if="note.read"
                        class="shrink-0 text-sm text-muted-foreground"
                    >
                        Đã đọc
                    </span>
                    <Button
                        v-else
                        variant="outline"
                        size="sm"
                        class="shrink-0 rounded-full max-md:border-0 max-md:bg-primary/10 max-md:font-semibold max-md:text-primary max-md:shadow-none"
                        @click="markRead(note.id)"
                    >
                        Đã đọc
                    </Button>
                </div>
            </div>
            <p v-else class="text-muted-foreground">Chưa có thông báo nào.</p>
        </section>
    </div>
</template>
