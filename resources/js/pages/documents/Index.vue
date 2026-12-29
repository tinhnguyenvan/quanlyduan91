<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import PageHeader from '@/components/board/PageHeader.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { chipClass, daysUntil, PAGE, PANEL, ROW, shortDate } from '@/lib/board';
import { index as documentsIndex } from '@/routes/documents';
import type { Board } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Tài liệu', href: documentsIndex() }],
    },
});

const props = defineProps<{
    board: Board;
}>();

const EXTENSION_COLOR: Record<string, string> = {
    pdf: 'bg-red-500',
    xlsx: 'bg-emerald-600',
    docx: 'bg-blue-600',
    jpg: 'bg-violet-500',
};

const search = ref('');
const project = ref('all');

const filters = computed(() => [
    { value: 'all', label: 'Tất cả' },
    ...props.board.projects.map((name) => ({ value: name, label: name })),
]);

/** Tệp mới tải lên đứng trước. */
const visible = computed(() => {
    const query = search.value.trim().toLowerCase();

    return props.board.documents
        .filter(
            (file) =>
                (project.value === 'all' || file.project === project.value) &&
                (query === '' || file.name.toLowerCase().includes(query)),
        )
        .sort((a, b) => daysUntil(b.uploadedAt) - daysUntil(a.uploadedAt));
});
</script>

<template>
    <Head title="Tài liệu" />

    <div :class="PAGE">
        <PageHeader
            title="Tài liệu"
            subtitle="Tệp đính kèm của các dự án."
            :is-sample="board.isSample"
        />

        <section :class="PANEL">
            <div class="mb-3 grid gap-2">
                <Label for="document-search">Tìm theo tên tệp</Label>
                <Input
                    id="document-search"
                    v-model="search"
                    type="search"
                    autocomplete="off"
                    placeholder="Ví dụ: hợp đồng"
                    class="max-md:h-11 max-md:text-base"
                />
            </div>

            <div
                class="-mx-4 mb-3 flex [scrollbar-width:none] gap-1.5 overflow-x-auto px-4 md:mx-0 md:flex-wrap md:px-0"
                role="group"
                aria-label="Lọc theo dự án"
            >
                <button
                    v-for="filter in filters"
                    :key="filter.value"
                    type="button"
                    :class="chipClass(project === filter.value)"
                    :aria-pressed="project === filter.value"
                    @click="project = filter.value"
                >
                    {{ filter.label }}
                </button>
            </div>

            <div v-if="visible.length > 0">
                <div v-for="file in visible" :key="file.id" :class="ROW">
                    <div class="min-w-0">
                        <p class="font-medium break-words">
                            <span
                                class="mr-1.5 inline-block rounded px-1.5 py-px align-[2px] text-[10px] font-bold tracking-wide text-white uppercase"
                                :class="
                                    EXTENSION_COLOR[file.extension] ??
                                    'bg-zinc-500'
                                "
                            >
                                {{ file.extension }}
                            </span>
                            {{ file.name }}
                        </p>
                        <p class="text-sm text-muted-foreground">
                            {{ file.project }} · {{ file.uploadedBy }} tải lên
                            ngày {{ shortDate(file.uploadedAt) }} ·
                            {{ file.size }}
                        </p>
                    </div>
                </div>
            </div>
            <p v-else class="text-muted-foreground">
                Không tìm thấy tệp nào khớp.
            </p>

            <p class="mt-3 text-sm text-muted-foreground">
                Hiện mới liệt kê tệp. Tải tệp lên và xem trước sẽ có ở bước lưu
                trữ tài liệu.
            </p>
        </section>
    </div>
</template>
