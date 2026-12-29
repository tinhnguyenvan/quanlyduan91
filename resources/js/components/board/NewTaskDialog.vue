<script setup lang="ts">
import { reactive, ref, watch } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { isoFromToday } from '@/lib/board';
import type { NewTaskInput } from '@/types';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{
    projects: string[];
    departments: string[];
    people: string[];
}>();

const emit = defineEmits<{
    create: [task: NewTaskInput];
}>();

const form = reactive<NewTaskInput>({
    title: '',
    project: '',
    department: '',
    assignee: '',
    due: '',
});
const error = ref('');

const selectClass =
    'h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 max-md:h-11 max-md:text-base';

watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.title = '';
    form.project = props.projects[0] ?? '';
    form.department = props.departments[0] ?? '';
    form.assignee = props.people[0] ?? '';
    form.due = isoFromToday(3);
    error.value = '';
});

function submit(): void {
    const title = form.title.trim();

    if (title === '') {
        error.value = 'Nhập tên công việc trước khi tạo.';

        return;
    }

    if (form.due === '') {
        error.value = 'Chọn hạn hoàn thành.';

        return;
    }

    emit('create', { ...form, title });
    open.value = false;
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            class="max-md:top-auto max-md:bottom-0 max-md:max-w-full max-md:translate-y-0 max-md:rounded-t-2xl max-md:rounded-b-none sm:max-w-md"
        >
            <form class="grid gap-4" novalidate @submit.prevent="submit">
                <DialogHeader>
                    <DialogTitle>Tạo việc mới</DialogTitle>
                    <DialogDescription>
                        Việc mới bắt đầu ở trạng thái chờ làm.
                    </DialogDescription>
                </DialogHeader>

                <div class="grid gap-2">
                    <Label for="task-title">Tên công việc</Label>
                    <Input
                        id="task-title"
                        v-model="form.title"
                        maxlength="120"
                        autocomplete="off"
                        placeholder="Ví dụ: Nghiệm thu hệ thống điện"
                        class="max-md:h-11 max-md:text-base"
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="task-project">Dự án</Label>
                    <select
                        id="task-project"
                        v-model="form.project"
                        :class="selectClass"
                    >
                        <option v-for="name in projects" :key="name">
                            {{ name }}
                        </option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="grid gap-2">
                        <Label for="task-department">Phòng ban</Label>
                        <select
                            id="task-department"
                            v-model="form.department"
                            :class="selectClass"
                        >
                            <option v-for="name in departments" :key="name">
                                {{ name }}
                            </option>
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <Label for="task-assignee">Người làm</Label>
                        <select
                            id="task-assignee"
                            v-model="form.assignee"
                            :class="selectClass"
                        >
                            <option v-for="name in people" :key="name">
                                {{ name }}
                            </option>
                        </select>
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="task-due">Hạn hoàn thành</Label>
                    <Input
                        id="task-due"
                        v-model="form.due"
                        type="date"
                        class="max-md:h-11 max-md:text-base"
                    />
                </div>

                <p
                    v-if="error"
                    role="alert"
                    class="text-sm text-red-600 dark:text-red-400"
                >
                    {{ error }}
                </p>

                <DialogFooter class="gap-2">
                    <Button
                        type="button"
                        variant="secondary"
                        @click="open = false"
                    >
                        Hủy
                    </Button>
                    <Button type="submit">Tạo việc</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
