# Quản lý dự án 91

Phần mềm quản lý dự án chạy trên trình duyệt: theo dõi công việc, tiến độ, lịch hạn, thu chi, phòng ban và nhân sự ở một nơi. Dùng được trên máy tính và điện thoại.

![Trang Tổng quan](docs/images/02-tong-quan.png)

> **Lưu ý về bản hiện tại.** Phần mềm đang ở bước dựng giao diện nên hiển thị **dữ liệu mẫu** (trên mỗi trang có nhãn "Dữ liệu mẫu"). Bạn bấm thử được mọi chức năng, nhưng thay đổi chỉ lưu tạm trong trình duyệt và **mất khi tải lại trang**. Tài khoản đăng nhập thì được lưu thật. Dữ liệu công việc sẽ được lưu thật ở bước tiếp theo.

## Mục lục

- [Phần 1. Cài đặt và mở phần mềm](#phần-1-cài-đặt-và-mở-phần-mềm) – dành cho người chưa biết gì về lập trình
- [Phần 2. Hướng dẫn sử dụng](#phần-2-hướng-dẫn-sử-dụng) – từng màn hình, có hình minh họa
- [Phần 3. Câu hỏi thường gặp](#phần-3-câu-hỏi-thường-gặp)
- [Phần 4. Dành cho lập trình viên](#phần-4-dành-cho-lập-trình-viên)

---

## Phần 1. Cài đặt và mở phần mềm

Bạn chỉ cần cài **một** chương trình là Docker Desktop. Mọi thứ còn lại (máy chủ, cơ sở dữ liệu) Docker tự lo.

### Bước 1. Cài Docker Desktop

1. Mở trang https://www.docker.com/products/docker-desktop/
2. Tải bản đúng với máy của bạn (Windows, Mac chip Apple, hoặc Mac chip Intel) rồi cài như phần mềm thông thường.
3. Mở Docker Desktop và chờ đến khi góc dưới bên trái hiện chữ **Engine running**.

### Bước 2. Tải phần mềm về máy

- Nếu bạn nhận được tệp nén `.zip`: bấm chuột phải, chọn **Giải nén** (Extract), nhớ vị trí thư mục vừa giải nén.
- Nếu bạn dùng Git: `git clone https://github.com/tinhnguyenvan/quanlyduan91.git`

### Bước 3. Mở cửa sổ dòng lệnh tại thư mục phần mềm

- **Windows:** mở thư mục phần mềm, bấm vào thanh địa chỉ, gõ `cmd` rồi nhấn Enter.
- **Mac:** mở ứng dụng **Terminal**, gõ `cd ` (có dấu cách phía sau), kéo thư mục phần mềm thả vào cửa sổ Terminal rồi nhấn Enter.

### Bước 4. Khởi động

Gõ đúng một dòng lệnh sau rồi nhấn Enter:

```bash
docker compose up -d --build
```

Lần đầu máy phải tải nhiều thứ nên mất khoảng **5 đến 10 phút**, tùy tốc độ mạng. Để xem đã xong chưa, gõ:

```bash
docker compose logs -f app
```

Khi thấy dòng `Ứng dụng chạy tại http://localhost:8000` là đã sẵn sàng. Nhấn `Ctrl + C` để thoát màn hình theo dõi (phần mềm vẫn chạy).

### Bước 5. Mở phần mềm

Mở trình duyệt (Chrome, Edge, Safari...) và vào địa chỉ:

**http://localhost:8000**

### Tắt và mở lại

| Việc cần làm                               | Lệnh                   |
| ------------------------------------------ | ---------------------- |
| Tắt phần mềm                               | `docker compose down`  |
| Mở lại (những lần sau chỉ mất dưới 1 phút) | `docker compose up -d` |
| Xem phần mềm có đang chạy không            | `docker compose ps`    |

Tắt phần mềm **không** làm mất tài khoản đã tạo.

---

## Phần 2. Hướng dẫn sử dụng

### 2.1. Tạo tài khoản và đăng nhập

Lần đầu vào, phần mềm đưa bạn tới trang đăng nhập. Bấm **Sign up** để tạo tài khoản.

![Trang đăng ký](docs/images/01-dang-ky.png)

Điền bốn ô rồi bấm **Create account**:

| Ô                | Điền gì                          |
| ---------------- | -------------------------------- |
| Name             | Họ tên của bạn                   |
| Email address    | Địa chỉ email, dùng để đăng nhập |
| Password         | Mật khẩu                         |
| Confirm password | Gõ lại đúng mật khẩu đó          |

Những lần sau, bạn chỉ cần nhập email và mật khẩu ở trang **Log in**. (Các trang tài khoản hiện còn tiếng Anh, sẽ được dịch sau.)

### 2.2. Làm quen với màn hình

- **Cột bên trái** là menu. Bấm vào tên mục để chuyển trang.
- **Góc dưới bên trái** là tên bạn. Bấm vào để đổi thông tin tài khoản hoặc đăng xuất.
- **Nút có dấu +** ở góc trên bên phải dùng để thêm mới (việc mới, khoản thu chi mới).

### 2.3. Tổng quan – nhìn nhanh tình hình trong ngày

![Trang Tổng quan](docs/images/02-tong-quan.png)

| Khu vực                | Ý nghĩa                                                                                          |
| ---------------------- | ------------------------------------------------------------------------------------------------ |
| Ba ô số trên cùng      | Số việc **quá hạn**, **đến hạn hôm nay** và **chờ duyệt**. Bấm vào ô để xem danh sách tương ứng. |
| Việc cần chú ý         | Những việc cần xử lý trước, việc gấp nhất nằm trên cùng.                                         |
| Tiến độ chung          | Vòng tròn cho biết bao nhiêu phần trăm việc đã xong.                                             |
| Việc xong trong 7 ngày | Mỗi cột là số việc hoàn thành trong một ngày.                                                    |
| Việc đang chạy         | Khối lượng việc chưa xong của từng phòng ban. Bấm **Nhân sự** để xem theo từng người.            |

**Ý nghĩa màu sắc** (dùng thống nhất ở mọi trang):

| Màu        | Trạng thái      |
| ---------- | --------------- |
| Đỏ         | Quá hạn         |
| Cam        | Đến hạn hôm nay |
| Xanh dương | Đang làm        |
| Tím        | Chờ duyệt       |
| Xám        | Chờ làm         |
| Xanh lá    | Hoàn thành      |

### 2.4. Tạo một việc mới

1. Bấm nút **+ Việc mới** ở góc trên bên phải.
2. Điền tên việc, chọn dự án, phòng ban, người làm và hạn hoàn thành.
3. Bấm **Tạo việc**.

![Hộp tạo việc mới](docs/images/03-tao-viec.png)

Việc mới bắt đầu ở trạng thái **Chờ làm**.

### 2.5. Công việc – xem và xử lý từng việc

![Trang Công việc](docs/images/04-cong-viec.png)

- Bấm các nút tròn phía trên (**Tất cả, Quá hạn, Đang làm, Chờ duyệt, Chờ làm, Hoàn thành**) để lọc danh sách.
- Mỗi việc có một nút bên phải:

| Nút        | Khi nào hiện               | Bấm vào thì                               |
| ---------- | -------------------------- | ----------------------------------------- |
| **Xong**   | Việc đang làm hoặc chờ làm | Việc chuyển sang Hoàn thành               |
| **Duyệt**  | Việc đang chờ duyệt        | Việc được duyệt và chuyển sang Hoàn thành |
| **Mở lại** | Việc đã hoàn thành         | Việc quay về Đang làm                     |

### 2.6. Dự án – tiến độ từng dự án

![Trang Dự án](docs/images/05-du-an.png)

Mỗi thẻ là một dự án, cho biết: phần trăm hoàn thành, số việc đã xong, hạn cuối, số tiền đã chi so với ngân sách và những người tham gia. Nhãn đỏ báo dự án đang có việc trễ hạn.

### 2.7. Lịch biểu – hạn của các việc theo ngày

![Trang Lịch biểu](docs/images/06-lich-bieu.png)

- Mỗi ô là một ngày, bên trong là các việc đến hạn ngày đó.
- Ngày hôm nay được tô màu ở con số.
- **Bấm vào một ngày** để xem danh sách việc của ngày đó ở khung phía dưới.
- Dùng **Tháng trước**, **Tháng sau** để chuyển tháng; **Hôm nay** để quay về ngày hiện tại.

### 2.8. Thông báo

![Trang Thông báo](docs/images/07-thong-bao.png)

Phần mềm tự báo khi có việc quá hạn, đến hạn hôm nay, chờ bạn duyệt hoặc vừa được hoàn thành. Bấm **Đã đọc** ở từng dòng, hoặc **Đánh dấu tất cả đã đọc** ở góc trên.

### 2.9. Tài liệu

![Trang Tài liệu](docs/images/08-tai-lieu.png)

- Gõ vào ô **Tìm theo tên tệp** để tìm nhanh.
- Bấm tên dự án để chỉ xem tài liệu của dự án đó.

Bản hiện tại mới liệt kê tệp, chưa tải lên hay mở xem được.

### 2.10. Thu chi – ngân sách và các khoản tiền

![Trang Thu chi](docs/images/09-thu-chi.png)

| Khu vực              | Ý nghĩa                                                                                                     |
| -------------------- | ----------------------------------------------------------------------------------------------------------- |
| Ba ô số trên cùng    | Tổng tiền **đã cấp**, **đã chi** và **còn lại**.                                                            |
| Ngân sách theo dự án | Thanh màu cho biết dự án đã chi bao nhiêu phần trăm ngân sách. Thanh chuyển màu cam khi chi từ 80% trở lên. |
| Giao dịch            | Từng khoản thu (dấu +, màu xanh) và khoản chi (dấu −).                                                      |

**Ghi một khoản mới:** bấm **+ Ghi khoản mới**, chọn loại (khoản chi hoặc khoản thu), ngày, dự án, nhập số tiền và nội dung, rồi bấm **Ghi lại**.

![Hộp ghi khoản thu chi](docs/images/09b-ghi-khoan.png)

### 2.11. Phòng ban

![Trang Phòng ban](docs/images/10-phong-ban.png)

Mỗi thẻ là một phòng: người phụ trách, các thành viên, thanh màu thể hiện việc đang mở theo trạng thái, và số việc đã xong.

### 2.12. Nhân sự

![Trang Nhân sự](docs/images/11-nhan-su.png)

Danh sách từng người kèm vai trò, phòng ban, email và số việc đang mở. Nhãn đỏ báo người đó đang có việc quá hạn.

### 2.13. Dùng trên điện thoại

Mở trình duyệt trên điện thoại và vào cùng địa chỉ. Giao diện tự chuyển sang kiểu ứng dụng di động:

![Giao diện điện thoại](docs/images/12-dien-thoai.png)

- **Thanh dưới đáy** có 5 nút: Tổng quan, Công việc, Dự án, Lịch, Thêm.
- Nút **Thêm** dẫn tới Thông báo, Tài liệu, Thu chi, Phòng ban, Nhân sự.
- Trên lịch, mỗi chấm màu dưới con số là một việc đến hạn ngày đó.

Để điện thoại vào được, điện thoại và máy tính phải cùng mạng Wi-Fi, và bạn thay `localhost` bằng địa chỉ IP của máy tính, ví dụ `http://192.168.1.10:8000`.

---

## Phần 3. Câu hỏi thường gặp

**Tôi vừa tạo việc, tải lại trang thì mất?**
Đúng với bản hiện tại: công việc và thu chi đang là dữ liệu mẫu, chỉ lưu tạm. Xem lưu ý ở đầu tài liệu.

**Trình duyệt báo không vào được trang?**
Phần mềm có thể chưa khởi động xong. Gõ `docker compose logs -f app` và chờ dòng `Ứng dụng chạy tại http://localhost:8000`.

**Báo lỗi cổng 8000 đã có chương trình khác dùng?**
Mở tệp `.env` trong thư mục phần mềm, thêm dòng `APP_PORT=8080`, rồi chạy lại `docker compose up -d`. Khi đó địa chỉ là http://localhost:8080.

**Tôi muốn xóa sạch để cài lại từ đầu?**
Gõ `docker compose down -v`. Lệnh này **xóa cả tài khoản và dữ liệu đã lưu**, hãy chắc chắn trước khi dùng.

**Lệnh `docker` báo không tìm thấy?**
Docker Desktop chưa được cài hoặc chưa mở. Mở Docker Desktop, chờ chữ **Engine running** rồi thử lại.

---

## Phần 4. Dành cho lập trình viên

### Công nghệ

Laravel 13, Inertia 3, Vue 3 (Composition API, TypeScript), Tailwind CSS 4, shadcn-vue, PostgreSQL 17, Redis 7. Khung dựng từ [Laravel Vue Starter Kit](https://laravel.com/docs/starter-kits#vue).

### Chạy trực tiếp trên máy (có tải lại nóng)

Yêu cầu: PHP 8.3 trở lên có extension `pdo_pgsql`, Composer, Node.js 22 trở lên, Docker.

```bash
cp .env.example .env
docker compose up -d postgres redis   # chỉ chạy dịch vụ nền
composer setup                        # cài gói, tạo APP_KEY, migrate, build
composer run dev                      # máy chủ Laravel + hàng đợi + Vite
```

### Docker Compose

| Dịch vụ    | Vai trò                                                                                         | Cổng |
| ---------- | ----------------------------------------------------------------------------------------------- | ---- |
| `app`      | PHP 8.4 + Composer + Node 22; tự cài gói, migrate, build giao diện rồi chạy `php artisan serve` | 8000 |
| `postgres` | PostgreSQL 17                                                                                   | 5432 |
| `redis`    | Redis 7 (chưa dùng tới, dành cho hàng đợi ở bước sau)                                           | 6379 |

Mã nguồn được gắn vào container; `vendor` và `node_modules` nằm trong volume riêng để không lẫn với bản cài trên máy. Sau khi sửa mã:

```bash
docker compose restart app                 # build lại giao diện và khởi động lại
docker compose exec app composer install   # khi đổi composer.json
docker compose exec app npm install        # khi đổi package.json
docker compose exec app php artisan test   # chạy test
```

### Lệnh kiểm tra

```bash
php artisan test        # test PHP
npm run check           # định dạng và lint Vue/TS
npm run types:check     # kiểm tra kiểu TypeScript
composer lint           # định dạng PHP bằng Pint
```

### Cấu trúc phần đã thêm vào khung

| Đường dẫn                                  | Vai trò                                                                                                                      |
| ------------------------------------------ | ---------------------------------------------------------------------------------------------------------------------------- |
| `routes/web.php`                           | Route của 10 trang                                                                                                           |
| `app/Http/Controllers/*Controller.php`     | Mỗi trang một controller                                                                                                     |
| `app/Support/SampleBoard.php`              | Dữ liệu mẫu (sẽ thay bằng Eloquent)                                                                                          |
| `resources/js/pages/`                      | `Dashboard.vue` và `tasks`, `projects`, `calendar`, `notifications`, `documents`, `finance`, `departments`, `people`, `more` |
| `resources/js/components/board/`           | Thành phần dùng chung: dòng công việc, biểu đồ vòng, thanh xếp chồng, ảnh đại diện, các hộp nhập liệu                        |
| `resources/js/components/MobileTabBar.vue` | Thanh tab dưới đáy trên điện thoại                                                                                           |
| `resources/js/composables/useBoard.ts`     | Trạng thái và số liệu của bảng công việc                                                                                     |
| `resources/js/lib/board.ts`                | Hàm ngày tháng, định dạng tiền, nhãn và màu trạng thái                                                                       |
| `docker/`, `compose.yaml`                  | Image ứng dụng và các dịch vụ                                                                                                |
| `docs/images/`                             | Hình minh họa của tài liệu này                                                                                               |

### Lộ trình

1. ~~Khung Laravel + Inertia + Vue, giao diện đủ các trang với dữ liệu mẫu~~
2. Lõi dữ liệu: dự án, công việc, phòng ban, nhân sự, thu chi, phân quyền
3. Lưu trữ tài liệu, nhắc hạn theo lịch, bot Telegram
4. Trợ lý AI (Laravel AI SDK), bot Zalo

## Giấy phép

Phần mềm phát hành theo giấy phép [MIT](LICENSE): bạn được tự do dùng, sửa và phân phối lại, miễn là giữ nguyên thông báo bản quyền.
