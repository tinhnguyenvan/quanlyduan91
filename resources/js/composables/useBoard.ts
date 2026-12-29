import { computed, ref } from 'vue';
import {
    daysUntil,
    isDueToday,
    isoFromToday,
    parseIsoDate,
    shortDate,
    taskKind,
} from '@/lib/board';
import type {
    Board,
    BoardNote,
    NewTaskInput,
    NewTransactionInput,
    Task,
    TaskKind,
    Transaction,
} from '@/types';

export type LoadGroup = 'department' | 'assignee';

const WEEKDAYS = ['CN', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'];
const OPEN_KINDS: TaskKind[] = ['late', 'doing', 'review', 'todo'];

/*
 * Ở bước dựng giao diện, công việc nằm trong bộ nhớ của trình duyệt: lấy từ
 * dữ liệu mẫu ở lần tải đầu, giữ nguyên khi chuyển trang, mất khi tải lại.
 * Khi có cơ sở dữ liệu, các hàm complete / reopen / add sẽ gọi về Laravel.
 */
const tasks = ref<Task[]>([]);
const transactions = ref<Transaction[]>([]);
const readNoteIds = ref<string[]>([]);
let loaded = false;

export function useBoard(board: Board) {
    if (!loaded) {
        tasks.value = board.tasks.map((task) => ({ ...task }));
        transactions.value = board.transactions.map((item) => ({ ...item }));
        loaded = true;
    }

    const open = computed(() => tasks.value.filter((t) => t.status !== 'done'));
    const done = computed(() => tasks.value.filter((t) => t.status === 'done'));
    const late = computed(() => open.value.filter((t) => daysUntil(t.due) < 0));
    const dueToday = computed(() => open.value.filter(isDueToday));
    const inReview = computed(() =>
        open.value.filter((t) => t.status === 'review'),
    );

    /** Việc quá hạn, hạn hôm nay hoặc chờ duyệt, việc gấp nhất đứng trước. */
    const attention = computed(() =>
        open.value
            .filter(
                (t) =>
                    daysUntil(t.due) < 0 ||
                    isDueToday(t) ||
                    t.status === 'review',
            )
            .sort((a, b) => daysUntil(a.due) - daysUntil(b.due)),
    );

    const mostOverdueDays = computed(() =>
        late.value.reduce((max, t) => Math.max(max, -daysUntil(t.due)), 0),
    );

    function countByKind(list: Task[], kind: TaskKind): number {
        return list.filter((t) => taskKind(t) === kind).length;
    }

    /** Số việc theo từng trạng thái, dùng cho biểu đồ vòng và bộ lọc. */
    const kindCounts = computed<Record<TaskKind, number>>(() => ({
        done: countByKind(tasks.value, 'done'),
        review: countByKind(tasks.value, 'review'),
        doing: countByKind(tasks.value, 'doing'),
        late: countByKind(tasks.value, 'late'),
        todo: countByKind(tasks.value, 'todo'),
    }));

    const percentDone = computed(() =>
        tasks.value.length === 0
            ? 0
            : Math.round((done.value.length / tasks.value.length) * 100),
    );

    /** Số việc xong mỗi ngày trong 7 ngày gần nhất, hôm nay nằm cuối. */
    const lastSevenDays = computed(() =>
        [6, 5, 4, 3, 2, 1, 0].map((daysAgo) => {
            const date = isoFromToday(-daysAgo);

            return {
                date,
                label: WEEKDAYS[parseIsoDate(date).getDay()],
                isToday: daysAgo === 0,
                count: done.value.filter((t) => t.doneAt === date).length,
            };
        }),
    );

    /** Khối lượng việc chưa xong theo phòng ban hoặc theo người. */
    function loads(group: LoadGroup) {
        const names = group === 'assignee' ? board.people : board.departments;

        const rows = names.map((name) => {
            const mine = open.value.filter((t) => t[group] === name);

            return {
                name,
                total: mine.length,
                late: countByKind(mine, 'late'),
                people: new Set(mine.map((t) => t.assignee)).size,
                department: mine[0]?.department ?? null,
                segments: OPEN_KINDS.map((kind) => ({
                    kind,
                    count: countByKind(mine, kind),
                })).filter((segment) => segment.count > 0),
            };
        });

        const max = Math.max(1, ...rows.map((row) => row.total));

        return rows.map((row) => ({
            ...row,
            widthPercent: Math.max(8, Math.round((row.total / max) * 100)),
        }));
    }

    function complete(id: number): void {
        const task = tasks.value.find((t) => t.id === id);

        if (task) {
            task.status = 'done';
            task.doneAt = isoFromToday(0);
        }
    }

    function reopen(id: number): void {
        const task = tasks.value.find((t) => t.id === id);

        if (task) {
            task.status = 'doing';
            task.doneAt = null;
        }
    }

    function add(input: NewTaskInput): void {
        const nextId = tasks.value.reduce((max, t) => Math.max(max, t.id), 0);

        tasks.value.push({
            ...input,
            id: nextId + 1,
            status: 'todo',
            doneAt: null,
        });
    }

    /** Thông báo suy ra từ công việc: trễ hạn, đến hạn, chờ duyệt, vừa xong. */
    const notifications = computed<BoardNote[]>(() => {
        const notes: (BoardNote & { order: number })[] = [];

        const push = (
            id: string,
            kind: TaskKind,
            order: number,
            title: string,
            detail: string,
        ): void => {
            notes.push({
                id,
                kind,
                order,
                title,
                detail,
                read: readNoteIds.value.includes(id),
            });
        };

        for (const task of tasks.value) {
            const detail = `${task.project} · ${task.assignee}`;
            const days = daysUntil(task.due);

            if (task.status === 'done') {
                if (task.doneAt !== null && daysUntil(task.doneAt) >= -2) {
                    push(
                        `done-${task.id}-${task.doneAt}`,
                        'done',
                        3,
                        `${task.assignee} đã hoàn thành: ${task.title}`,
                        `${task.project} · ${shortDate(task.doneAt)}`,
                    );
                }

                continue;
            }

            if (days < 0) {
                push(
                    `late-${task.id}-${task.due}`,
                    'late',
                    0,
                    `Quá hạn ${-days} ngày: ${task.title}`,
                    detail,
                );
            } else if (days === 0) {
                push(
                    `today-${task.id}-${task.due}`,
                    'doing',
                    1,
                    `Đến hạn hôm nay: ${task.title}`,
                    detail,
                );
            }

            if (task.status === 'review') {
                push(
                    `review-${task.id}`,
                    'review',
                    2,
                    `Chờ bạn duyệt: ${task.title}`,
                    detail,
                );
            }
        }

        return notes.sort((a, b) => a.order - b.order);
    });

    const unreadCount = computed(
        () => notifications.value.filter((note) => !note.read).length,
    );

    function markRead(id: string): void {
        if (!readNoteIds.value.includes(id)) {
            readNoteIds.value.push(id);
        }
    }

    function markAllRead(): void {
        for (const note of notifications.value) {
            markRead(note.id);
        }
    }

    const income = computed(() =>
        transactions.value
            .filter((item) => item.type === 'thu')
            .reduce((sum, item) => sum + item.amount, 0),
    );

    /** Tổng đã chi của một dự án, hoặc của tất cả nếu không truyền tên. */
    function spent(project?: string): number {
        return transactions.value
            .filter(
                (item) =>
                    item.type === 'chi' &&
                    (project === undefined || item.project === project),
            )
            .reduce((sum, item) => sum + item.amount, 0);
    }

    function addTransaction(input: NewTransactionInput): void {
        const nextId = transactions.value.reduce(
            (max, item) => Math.max(max, item.id),
            0,
        );

        transactions.value.push({ ...input, id: nextId + 1 });
    }

    return {
        tasks,
        transactions,
        notifications,
        unreadCount,
        income,
        spent,
        markRead,
        markAllRead,
        addTransaction,
        countByKind,
        open,
        done,
        late,
        dueToday,
        inReview,
        attention,
        mostOverdueDays,
        kindCounts,
        percentDone,
        lastSevenDays,
        loads,
        complete,
        reopen,
        add,
    };
}
