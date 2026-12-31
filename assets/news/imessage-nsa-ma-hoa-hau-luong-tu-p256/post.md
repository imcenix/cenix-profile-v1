---
title: "NSA kêu gọi bỏ nhanh thuật toán P-256 mà iMessage đang dùng — nhưng chưa có dấu hiệu tin nhắn của anh em bị đọc trộm"
slug: imessage-nsa-ma-hoa-hau-luong-tu-p256
category: cong-nghe
date: 2026-12-31
author: Cenix
excerpt: "NSA cùng bốn cơ quan Mỹ điểm tên các thuật toán mật mã cần loại bỏ sớm, viện dẫn tiến bộ của AI. P-256 có trong danh sách, và iMessage dùng nó ở hai chỗ."
cover: cover.jpg
source_name: "9to5Mac"
source_url: "https://9to5mac.com/2026/12/30/imessage-security-nsa-ai-warning/"
featured: false
---

**NSA** cùng bốn cơ quan khác của Mỹ vừa công bố danh sách các thuật toán mật mã mà doanh nghiệp nên loại bỏ nhanh hơn, với lý do là những tiến bộ gần đây của AI. **9to5Mac** xem iMessage của Apple đang đứng ở đâu trong bức tranh này.

## Danh sách bị điểm tên

Các cơ quan yêu cầu hành động **ngay lập tức** với thuật toán chữ ký số **DSA**, các nhóm Diffie-Hellman đã lỗi thời, và mật mã đường cong elliptic dạng ghép cặp. Họ cũng giục chuyển nhanh khỏi một số đường cong elliptic, trong đó có **P-256** và **Ed25519**.

Đầu tháng này, Apple cùng bảy công ty công nghệ khác đã ủng hộ việc tăng tốc chuyển sang **mật mã hậu lượng tử** (post-quantum, loại mã hoá được thiết kế để chống cả máy tính lượng tử). Trước đó chính phủ Mỹ nói các phát hiện của các phòng lab AI không phải “mối đe doạ tức thời và trên diện rộng”. Lần này, các cơ quan nói: “Đánh giá của chúng tôi không thay đổi.”

## iMessage dùng P-256 ở đâu

Apple đã đưa mã hoá hậu lượng tử vào iMessage từ **iOS 17.4** năm 2024, gọi là **PQ3**. P-256 vẫn xuất hiện ở hai chỗ:

- **Tạo và làm mới khoá tin nhắn**: iMessage kết hợp P-256 với mật mã hậu lượng tử, nên khoá không chỉ dựa vào P-256.
- **Ký từng tin nhắn**: mỗi tin được ký bằng ECDSA với khoá P-256 nằm trong **Secure Enclave**, giúp máy người nhận xác minh tin đến từ đúng thiết bị gắn với số điện thoại hoặc email người gửi.

Apple từng giải thích: kẻ xấu có thể lưu tin nhắn mã hoá bây giờ để giải mã sau, nhưng muốn giả mạo người gửi thì phải làm ngay trong lúc hội thoại diễn ra. **NIST** cũng đã khuyến nghị chuyển khỏi P-256, và sau ngày **31/12/2027** sẽ không còn chấp thuận ECDSA chỉ dùng P-256 cho chữ ký mới.

Điều quan trọng nhất: thông báo lần này **không đưa ra bằng chứng** nào cho thấy iMessage bị xâm nhập hay tin nhắn cũ được bảo vệ bằng PQ3 bị giải mã.

Cenix thấy phần đáng lo không nằm ở mã hoá tin nhắn, vốn đã có lớp hậu lượng tử, mà ở chữ ký. Apple còn đúng một năm trước mốc của NIST, nên nhiều khả năng sẽ phải nâng cấp phần này trong năm 2027. Anh em có quan tâm tin nhắn của mình được mã hoá thế nào không? Kể Cenix nghe ở dưới nha.

*Nguồn tham khảo: [9to5Mac](https://9to5mac.com/2026/12/30/imessage-security-nsa-ai-warning/)*
