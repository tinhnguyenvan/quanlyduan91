<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Dữ liệu mẫu cho bước dựng giao diện.
 *
 * Bước tiếp theo sẽ thay lớp này bằng truy vấn Eloquent (dự án, công việc,
 * phòng ban, nhân sự) và giữ nguyên cấu trúc mảng trả về cho trang Vue.
 */
class SampleBoard
{
    /** Múi giờ dùng để tính "hôm nay" khi sinh hạn của việc mẫu. */
    private const TIMEZONE = 'Asia/Ho_Chi_Minh';

    private const PROJECTS = [
        'Khai trương chi nhánh Thủ Đức',
        'Nâng cấp phần mềm kho',
    ];

    private const DEPARTMENTS = ['Kỹ thuật', 'Kinh doanh', 'Kế toán', 'Vận hành'];

    private const PEOPLE = ['Minh Anh', 'Quốc Bảo', 'Thu Hà', 'Đức Long', 'Ngọc Trâm'];

    /** [tên, vai trò, phòng ban, email] */
    private const MEMBERS = [
        ['Minh Anh', 'Kỹ sư hệ thống', 'Kỹ thuật', 'minhanh@example.com'],
        ['Quốc Bảo', 'Kỹ thuật viên', 'Kỹ thuật', 'quocbao@example.com'],
        ['Thu Hà', 'Trưởng phòng Kinh doanh', 'Kinh doanh', 'thuha@example.com'],
        ['Đức Long', 'Trưởng phòng Vận hành', 'Vận hành', 'duclong@example.com'],
        ['Ngọc Trâm', 'Kế toán trưởng', 'Kế toán', 'ngoctram@example.com'],
    ];

    /** Người phụ trách từng phòng ban. */
    private const HEADS = [
        'Kỹ thuật' => 'Minh Anh',
        'Kinh doanh' => 'Thu Hà',
        'Kế toán' => 'Ngọc Trâm',
        'Vận hành' => 'Đức Long',
    ];

    /** Ngân sách duyệt của từng dự án, theo thứ tự trong PROJECTS (đồng). */
    private const BUDGETS = [850_000_000, 320_000_000];

    /** [tên tệp, dự án, người tải lên, ngày tải (so với hôm nay), dung lượng] */
    private const DOCUMENTS = [
        ['Hợp đồng thuê mặt bằng.pdf', 0, 'Thu Hà', -12, '1,2 MB'],
        ['Dự toán nội thất v3.xlsx', 0, 'Ngọc Trâm', -3, '86 KB'],
        ['Bản vẽ bố trí quầy kệ.pdf', 0, 'Đức Long', -8, '4,7 MB'],
        ['Sơ đồ mạng và camera.pdf', 0, 'Quốc Bảo', -2, '940 KB'],
        ['Ảnh khảo sát mặt tiền.jpg', 0, 'Thu Hà', -14, '3,1 MB'],
        ['Biên bản khảo sát quy trình nhập kho.docx', 1, 'Đức Long', -3, '52 KB'],
        ['Danh mục hàng tồn kho.xlsx', 1, 'Minh Anh', -5, '2,4 MB'],
        ['Kế hoạch tập huấn thủ kho.docx', 1, 'Đức Long', -1, '38 KB'],
    ];

    /** [ngày (so với hôm nay), dự án, loại thu/chi, số tiền (đồng), nội dung] */
    private const TRANSACTIONS = [
        [-20, 0, 'thu', 500_000_000, 'Cấp ngân sách đợt 1'],
        [-15, 1, 'thu', 200_000_000, 'Cấp ngân sách đợt 1'],
        [-12, 0, 'chi', 180_000_000, 'Đặt cọc thuê mặt bằng 3 tháng'],
        [-9, 1, 'chi', 120_000_000, 'Bản quyền phần mềm kho năm đầu'],
        [-6, 0, 'chi', 95_000_000, 'Tạm ứng thi công nội thất'],
        [-3, 1, 'chi', 36_000_000, 'Máy in tem mã vạch (4 máy)'],
        [-2, 0, 'chi', 42_500_000, 'Thiết bị mạng và camera'],
        [-1, 0, 'chi', 18_000_000, 'Biển hiệu mặt tiền'],
    ];

    /**
     * @return array{
     *     isSample: bool,
     *     projects: list<string>,
     *     departments: list<string>,
     *     people: list<string>,
     *     members: list<array{name: string, role: string, department: string, email: string}>,
     *     heads: array<string, string>,
     *     budgets: array<string, int>,
     *     documents: list<array{id: int, name: string, extension: string, project: string, uploadedBy: string, uploadedAt: string, size: string}>,
     *     transactions: list<array{id: int, date: string, project: string, type: string, amount: int, note: string}>,
     *     tasks: list<array{id: int, title: string, project: string, department: string, assignee: string, due: string, status: string, doneAt: string|null}>
     * }
     */
    public static function get(): array
    {
        $today = CarbonImmutable::today(self::TIMEZONE);

        // [tên việc, dự án, phòng ban, người làm, hạn (số ngày so với hôm nay), trạng thái, ngày xong]
        $rows = [
            ['Chốt mặt bằng và ký hợp đồng thuê', 0, 'Kinh doanh', 'Thu Hà', -4, 'doing', null],
            ['Lắp đặt hệ thống mạng và camera', 0, 'Kỹ thuật', 'Quốc Bảo', 0, 'doing', null],
            ['Duyệt dự toán nội thất', 0, 'Kế toán', 'Ngọc Trâm', 2, 'review', null],
            ['Tuyển 6 nhân viên bán hàng', 0, 'Vận hành', 'Đức Long', 6, 'todo', null],
            ['Đặt biển hiệu mặt tiền', 0, 'Kinh doanh', 'Thu Hà', -1, 'done', -1],
            ['Lập kế hoạch khuyến mãi khai trương', 0, 'Kinh doanh', 'Thu Hà', 1, 'done', 0],
            ['Khảo sát quy trình nhập kho hiện tại', 1, 'Vận hành', 'Đức Long', -3, 'done', -3],
            ['Sao lưu dữ liệu tồn kho cũ', 1, 'Kỹ thuật', 'Minh Anh', -5, 'done', -5],
            ['Chuyển dữ liệu tồn kho sang hệ thống mới', 1, 'Kỹ thuật', 'Minh Anh', 3, 'doing', null],
            ['Kiểm thử in tem mã vạch', 1, 'Kỹ thuật', 'Quốc Bảo', 5, 'todo', null],
            ['Đối chiếu công nợ nhà cung cấp', 1, 'Kế toán', 'Ngọc Trâm', 1, 'review', null],
            ['Tập huấn thủ kho dùng phần mềm mới', 1, 'Vận hành', 'Đức Long', 9, 'todo', null],
        ];

        $tasks = [];

        foreach ($rows as $index => [$title, $project, $department, $assignee, $due, $status, $doneAt]) {
            $tasks[] = [
                'id' => $index + 1,
                'title' => $title,
                'project' => self::PROJECTS[$project],
                'department' => $department,
                'assignee' => $assignee,
                'due' => $today->addDays($due)->toDateString(),
                'status' => $status,
                'doneAt' => $doneAt === null ? null : $today->addDays($doneAt)->toDateString(),
            ];
        }

        $members = [];

        foreach (self::MEMBERS as [$name, $role, $department, $email]) {
            $members[] = compact('name', 'role', 'department', 'email');
        }

        $documents = [];

        foreach (self::DOCUMENTS as $index => [$name, $project, $uploadedBy, $day, $size]) {
            $documents[] = [
                'id' => $index + 1,
                'name' => $name,
                'extension' => pathinfo($name, PATHINFO_EXTENSION),
                'project' => self::PROJECTS[$project],
                'uploadedBy' => $uploadedBy,
                'uploadedAt' => $today->addDays($day)->toDateString(),
                'size' => $size,
            ];
        }

        $transactions = [];

        foreach (self::TRANSACTIONS as $index => [$day, $project, $type, $amount, $note]) {
            $transactions[] = [
                'id' => $index + 1,
                'date' => $today->addDays($day)->toDateString(),
                'project' => self::PROJECTS[$project],
                'type' => $type,
                'amount' => $amount,
                'note' => $note,
            ];
        }

        return [
            'isSample' => true,
            'projects' => self::PROJECTS,
            'departments' => self::DEPARTMENTS,
            'people' => self::PEOPLE,
            'members' => $members,
            'heads' => self::HEADS,
            'budgets' => array_combine(self::PROJECTS, self::BUDGETS),
            'documents' => $documents,
            'transactions' => $transactions,
            'tasks' => $tasks,
        ];
    }
}
