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
import type { NewTransactionInput, TransactionType } from '@/types';

const open = defineModel<boolean>('open', { default: false });

const props = defineProps<{
    projects: string[];
}>();

const emit = defineEmits<{
    create: [transaction: NewTransactionInput];
}>();

const form = reactive<{
    type: TransactionType;
    date: string;
    project: string;
    amount: string;
    note: string;
}>({
    type: 'chi',
    date: '',
    project: '',
    amount: '',
    note: '',
});
const error = ref('');

const selectClass =
    'h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 max-md:h-11 max-md:text-base';

watch(open, (isOpen) => {
    if (!isOpen) {
        return;
    }

    form.type = 'chi';
    form.date = isoFromToday(0);
    form.project = props.projects[0] ?? '';
    form.amount = '';
    form.note = '';
    error.value = '';
});

function submit(): void {
    const amount = Number(form.amount);
    const note = form.note.trim();

    if (!(amount > 0)) {
        error.value = 'Nhập số tiền lớn hơn 0.';

        return;
    }

    if (note === '') {
        error.value = 'Nhập nội dung khoản thu chi.';

        return;
    }

    if (form.date === '') {
        error.value = 'Chọn ngày.';

        return;
    }

    emit('create', {
        type: form.type,
        date: form.date,
        project: form.project,
        amount,
        note,
    });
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
                    <DialogTitle>Ghi khoản thu chi</DialogTitle>
                    <DialogDescription>
                        Khoản chi được trừ vào ngân sách của dự án đã chọn.
                    </DialogDescription>
                </DialogHeader>

                <div class="grid grid-cols-2 gap-3">
                    <div class="grid gap-2">
                        <Label for="money-type">Loại</Label>
                        <select
                            id="money-type"
                            v-model="form.type"
                            :class="selectClass"
                        >
                            <option value="chi">Khoản chi</option>
                            <option value="thu">Khoản thu</option>
                        </select>
                    </div>
                    <div class="grid gap-2">
                        <Label for="money-date">Ngày</Label>
                        <Input
                            id="money-date"
                            v-model="form.date"
                            type="date"
                            class="max-md:h-11 max-md:text-base"
                        />
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="money-project">Dự án</Label>
                    <select
                        id="money-project"
                        v-model="form.project"
                        :class="selectClass"
                    >
                        <option v-for="name in projects" :key="name">
                            {{ name }}
                        </option>
                    </select>
                </div>

                <div class="grid gap-2">
                    <Label for="money-amount">Số tiền (₫)</Label>
                    <Input
                        id="money-amount"
                        v-model="form.amount"
                        type="number"
                        min="0"
                        step="1000"
                        inputmode="numeric"
                        placeholder="Ví dụ: 12500000"
                        class="max-md:h-11 max-md:text-base"
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="money-note">Nội dung</Label>
                    <Input
                        id="money-note"
                        v-model="form.note"
                        maxlength="120"
                        autocomplete="off"
                        placeholder="Ví dụ: Mua kệ trưng bày"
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
                    <Button type="submit">Ghi lại</Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>
