# Quy tắc rà soát trước khi phát hành

Agent [`release-reviewer`](../.claude/agents/release-reviewer.md) đọc tệp này mỗi lần rà soát. Muốn agent chú ý thêm hoặc bỏ qua điều gì thì sửa ở đây, không cần sửa agent. Cách chạy: xem [Release a new version](release.md).

## Mức độ

| Mức | Khi nào | Xử lý |
| --- | --- | --- |
| **Nặng** | Mất hoặc sai dữ liệu đã lưu; lỗ hổng bảo mật; trang web hoặc trang quản trị bị lỗi trắng; không lưu được trang; web cũ vỡ giao diện hoặc mất chức năng sau khi cập nhật; không cập nhật được lên bản mới | Sửa xong và rà lại phần sửa mới phát hành |
| **Vừa** | Một chức năng chạy sai nhưng có cách khác để làm, không mất dữ liệu; trang chậm đi rõ rệt | Người phát hành quyết định |
| **Nhẹ** | Hiển thị lệch nhỏ, trường hợp hiếm, changelog hoặc tài liệu ghi chưa đúng | Để bản sau được |

Chỉ lỗi đã chứng minh được mới chặn phát hành. Nghi vấn thì ghi riêng.

## Thứ tự ưu tiên

### 1. Dữ liệu

- Trang, bài viết, cài đặt đã lưu bằng bản cũ phải mở, hiển thị và lưu lại được, không đổi giá trị nếu người dùng không sửa.
- Đổi tên hoặc cấu trúc một tùy chọn thì giá trị cũ phải được đọc đúng. Giá trị mặc định mới không được làm đổi giao diện trang cũ.
- Giá trị rỗng, `0`, `'0'`, số thập phân, dấu nháy, dấu `\`, tiếng Việt có dấu và emoji phải còn nguyên sau khi lưu.
- Lưu thất bại thì phải báo cho người dùng, không được báo thành công.

### 2. Bảo mật

- Mọi thao tác AJAX hoặc lưu dữ liệu phải kiểm tra nonce và quyền của người dùng.
- Dữ liệu in ra HTML, thuộc tính, URL, CSS, JavaScript phải được escape đúng ngữ cảnh.
- Người không có quyền `unfiltered_html` không được lưu mã script qua tùy chọn hoặc shortcode.
- Chú ý truy vấn SQL ghép chuỗi, đường dẫn tệp lấy từ người dùng, `unserialize`, và yêu cầu mạng tới địa chỉ người dùng nhập.

### 3. Tương thích

- Theme cũ có thể ghi đè view, option type, shortcode trong `framework-customizations` và dùng hàm, class, hook, handle của script/style, class CSS của Unyson. Đổi hoặc bỏ những thứ này là làm hỏng web cũ.
- Shortcode hoặc option type mới không được trùng tên với thứ theme cũ hay plugin khác có thể đã đăng ký.
- Phải chạy được với phiên bản PHP và WordPress thấp nhất ghi trong `readme.txt`, và với các phiên bản mới nhất trong `.github/workflows/tests.yml`.
- Phải chạy được cả khi cài làm plugin lẫn khi nhúng trong theme (`docs/embed-in-theme.md`), và trên multisite.

### 4. Tốc độ

- Truy vấn cơ sở dữ liệu hoặc yêu cầu mạng lặp trong vòng lặp, hoặc chạy ở mọi lượt xem trang.
- CSS, JavaScript nạp ở trang không cần tới.

### 5. Bản phát hành

- Số phiên bản khớp ở `unyson.php`, `framework/manifest.php`, `readme.txt`.
- CSS và JavaScript được cache theo số phiên bản khi nạp tệp. Có nơi dùng số của plugin, có nơi dùng số riêng trong `manifest.php` của extension (ví dụ page-builder). Đổi tệp mà số đó không tăng thì trình duyệt vẫn dùng bản cũ.
- Changelog nói đúng những gì code làm.
- Tệp mới mà plugin cần khi chạy phải nằm trong gói zip (danh sách ở `.github/build-release.php`).
- Sửa lỗi hoặc thêm chức năng ở mục 1 và 2 mà không có test thì ghi là **Nhẹ**.

## Đã quyết định, không báo lại

Thêm vào đây khi quyết định giữ nguyên một điều agent đã báo.

- Tùy chọn `numeric`: dấu `,` luôn là phần nghìn (tự thêm khi gõ), dấu `.` luôn là thập phân. Dán sai quy định như `1,5` hay `1.250,5` thì không nhận, không tự sửa. Khi gõ thì chỉ bỏ qua dấu phẩy và hiện lời nhắc, nên gõ `1,5` thành `15`. Giá trị cũ đã lưu kiểu khác vẫn đọc được: `1,250` là 1250, còn `1.250` ở trường số lẻ là 1.25. Cách viết này mơ hồ nên giữ như cũ.
- `media-gallery` gọi oEmbed lần lượt cho từng link không phải YouTube khi chưa có cache. Để cải tiến sau.
