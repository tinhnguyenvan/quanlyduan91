export type TaskStatus = 'todo' | 'doing' | 'review' | 'done';

/** Trạng thái hiển thị: việc chưa xong mà đã qua hạn được tính là "late". */
export type TaskKind = TaskStatus | 'late';

export type Task = {
    id: number;
    title: string;
    project: string;
    department: string;
    assignee: string;
    /** Hạn hoàn thành, dạng YYYY-MM-DD. */
    due: string;
    status: TaskStatus;
    /** Ngày hoàn thành, dạng YYYY-MM-DD. */
    doneAt: string | null;
};

export type Member = {
    name: string;
    role: string;
    department: string;
    email: string;
};

export type DocumentFile = {
    id: number;
    name: string;
    extension: string;
    project: string;
    uploadedBy: string;
    /** Ngày tải lên, dạng YYYY-MM-DD. */
    uploadedAt: string;
    size: string;
};

export type TransactionType = 'thu' | 'chi';

export type Transaction = {
    id: number;
    /** Ngày ghi nhận, dạng YYYY-MM-DD. */
    date: string;
    project: string;
    type: TransactionType;
    /** Số tiền, đơn vị đồng. */
    amount: number;
    note: string;
};

export type NewTransactionInput = Omit<Transaction, 'id'>;

export type BoardNote = {
    id: string;
    kind: TaskKind;
    title: string;
    detail: string;
    read: boolean;
};

export type Board = {
    isSample: boolean;
    projects: string[];
    departments: string[];
    people: string[];
    members: Member[];
    /** Người phụ trách theo tên phòng ban. */
    heads: Record<string, string>;
    /** Ngân sách duyệt theo tên dự án, đơn vị đồng. */
    budgets: Record<string, number>;
    documents: DocumentFile[];
    transactions: Transaction[];
    tasks: Task[];
};

export type NewTaskInput = Pick<
    Task,
    'title' | 'project' | 'department' | 'assignee' | 'due'
>;
