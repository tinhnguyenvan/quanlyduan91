import type { Task, TaskKind } from '@/types';

const DAY_MS = 86_400_000;

export const KIND_LABEL: Record<TaskKind, string> = {
    late: 'Quá hạn',
    doing: 'Đang làm',
    review: 'Chờ duyệt',
    todo: 'Chờ làm',
    done: 'Hoàn thành',
};

/** Màu chữ theo trạng thái. */
export const KIND_TEXT: Record<TaskKind, string> = {
    late: 'text-red-600 dark:text-red-400',
    doing: 'text-blue-600 dark:text-blue-400',
    review: 'text-violet-600 dark:text-violet-400',
    todo: 'text-muted-foreground',
    done: 'text-emerald-600 dark:text-emerald-400',
};

/** Màu nền đặc (chấm chú giải, thanh xếp chồng). */
export const KIND_FILL: Record<TaskKind, string> = {
    late: 'bg-red-500',
    doing: 'bg-blue-500',
    review: 'bg-violet-500',
    todo: 'bg-zinc-400 dark:bg-zinc-600',
    done: 'bg-emerald-500',
};

/** Màu nét vẽ SVG (biểu đồ vòng). */
export const KIND_STROKE: Record<TaskKind, string> = {
    late: 'stroke-red-500',
    doing: 'stroke-blue-500',
    review: 'stroke-violet-500',
    todo: 'stroke-zinc-400 dark:stroke-zinc-600',
    done: 'stroke-emerald-500',
};

export function startOfToday(): Date {
    const date = new Date();
    date.setHours(0, 0, 0, 0);

    return date;
}

export function toIsoDate(date: Date): string {
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${date.getFullYear()}-${month}-${day}`;
}

export function isoFromToday(offsetDays: number): string {
    const date = startOfToday();
    date.setDate(date.getDate() + offsetDays);

    return toIsoDate(date);
}

export function parseIsoDate(value: string): Date {
    const [year, month, day] = value.split('-').map(Number);

    return new Date(year, month - 1, day);
}

/** Số ngày từ hôm nay tới ngày đã cho; số âm nghĩa là đã qua. */
export function daysUntil(value: string): number {
    return Math.round(
        (parseIsoDate(value).getTime() - startOfToday().getTime()) / DAY_MS,
    );
}

export function shortDate(value: string): string {
    const date = parseIsoDate(value);

    return `${date.getDate()}/${date.getMonth() + 1}`;
}

export function taskKind(task: Task): TaskKind {
    if (task.status === 'done') {
        return 'done';
    }

    return daysUntil(task.due) < 0 ? 'late' : task.status;
}

export function isDueToday(task: Task): boolean {
    return task.status !== 'done' && daysUntil(task.due) === 0;
}

export function dueText(task: Task): string {
    if (task.status === 'done') {
        return `Xong ngày ${shortDate(task.doneAt ?? task.due)}`;
    }

    const days = daysUntil(task.due);

    if (days < 0) {
        return `Quá hạn ${-days} ngày`;
    }

    if (days === 0) {
        return 'Hạn hôm nay';
    }

    if (days === 1) {
        return 'Hạn ngày mai';
    }

    return `Còn ${days} ngày (${shortDate(task.due)})`;
}

/** Khung thẻ: thẻ trắng bo tròn trên nền xám ở điện thoại, thẻ có viền ở máy tính. */
export const PANEL =
    'rounded-2xl bg-card p-4 md:rounded-xl md:border md:p-5 dark:max-md:bg-zinc-900';

/** Khung trang: nền xám kiểu danh sách nhóm ở điện thoại, chừa chỗ cho thanh tab. */
export const PAGE =
    'flex flex-1 flex-col gap-4 p-4 pb-24 max-md:bg-[#f2f2f7] md:gap-5 md:p-6 dark:max-md:bg-black';

/** Màu viền trái của việc trong ô lịch. */
export const KIND_BORDER: Record<TaskKind, string> = {
    late: 'border-red-500',
    doing: 'border-blue-500',
    review: 'border-violet-500',
    todo: 'border-zinc-400 dark:border-zinc-600',
    done: 'border-emerald-500',
};

/** Một dòng trong danh sách: nội dung bên trái, số liệu hoặc nút bên phải. */
export const ROW =
    'flex items-center justify-between gap-3 border-t py-3 first:border-t-0 first:pt-0 last:pb-0';

/** Nút lọc dạng viên thuốc. */
export function chipClass(active: boolean): string {
    return active
        ? 'shrink-0 rounded-full bg-primary/10 px-3 py-1 text-sm font-semibold text-primary'
        : 'shrink-0 rounded-full bg-muted px-3 py-1 text-sm font-medium text-muted-foreground';
}

export function formatMillions(amount: number): string {
    const millions = (amount / 1_000_000).toLocaleString('vi-VN', {
        maximumFractionDigits: 1,
    });

    return `${millions} triệu`;
}

export function formatDong(amount: number): string {
    return `${Math.round(amount).toLocaleString('vi-VN')} ₫`;
}

/** Hai chữ cái đầu của từ đầu và từ cuối trong tên. */
export function initials(name: string): string {
    const words = name.trim().split(/\s+/);
    const first = words[0]?.charAt(0) ?? '';
    const last = words.length > 1 ? words[words.length - 1].charAt(0) : '';

    return (first + last).toUpperCase();
}

/** Sắc màu ổn định theo tên, dùng cho ảnh đại diện chữ cái. */
export function nameHue(name: string): number {
    let sum = 0;

    for (const char of name) {
        sum += char.codePointAt(0) ?? 0;
    }

    return (sum * 37) % 360;
}
