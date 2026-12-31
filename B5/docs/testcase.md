# Test case cá nhân - Quản lý sự kiện

## TC01: Thêm sự kiện hợp lệ

Dữ liệu:
- Tên: Hội thảo công nghệ
- Ngày tổ chức: 20/01/2027
- Thời gian: 08:00 - 11:00
- Hạn đăng ký: 19/01/2027
- Số chỗ: 50
- Địa điểm: Hội trường A

Kết quả mong đợi: Thêm thành công và dữ liệu được lưu vào MySQL.

## TC02: Thêm sự kiện với tên rỗng

Dữ liệu: Tên để trống, các trường còn lại hợp lệ.

Kết quả mong đợi: Báo lỗi, không lưu dữ liệu.

## TC03: Nhập thời gian không hợp lệ

Dữ liệu: 11:00 - 08:00.

Kết quả mong đợi: Báo lỗi thời gian, không lưu dữ liệu.

## TC04: Sửa sự kiện

Thao tác: Đổi tên sự kiện thành Ngày hội lập trình.

Kết quả mong đợi: Tên mới được lưu và vẫn hiển thị sau khi tải lại trang.

## TC05: Tìm kiếm sự kiện không tồn tại

Dữ liệu: Sukienkhongtontai123.

Kết quả mong đợi: Không hiển thị sự kiện phù hợp.

## Kết quả kiểm thử thực tế

| Test case | Kết quả |
|---|---|
| TC01 - Thêm sự kiện hợp lệ | Đạt |
| TC02 - Thêm sự kiện với tên rỗng | Đạt |
| TC03 - Thời gian không hợp lệ | Đạt |
| TC04 - Sửa sự kiện | Đạt |
| TC05 - Tìm kiếm không tồn tại | Đạt |