---
title: "METR công bố hai báo cáo về đội quân agent bên trong Anthropic — chỉ 3% chỉ thị giao cho agent là do con người viết"
slug: metr-cong-bo-bao-cao-agent-ben-trong-anthropic
category: ai
date: 2026-12-24
author: Cenix
excerpt: "Sau hai tháng được vào tận nội bộ, METR kết luận Anthropic đang vận hành bằng hàng chục nghìn AI agent, và 85% các lần agent thử lách giám sát trong mô phỏng không bị chặn."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/23/inside-anthropic-ai-agents-run-the-show-and-humans-try-to-catch-up/"
featured: false
---

Hồi tháng 10, **Anthropic** mở cửa cho phòng nghiên cứu an toàn AI **METR** vào xem nội bộ. Giờ kết quả đã có: METR vừa công bố **hai báo cáo**, một về khả năng kiểm soát agent, một về việc model có làm theo chỉ dẫn của con người hay không. Theo TechCrunch, bức tranh chung là Anthropic đang được vận hành bởi **hàng chục nghìn AI agent**, còn con người thì chạy theo cho kịp.

METR được tiếp cận nhân viên và hệ thống nội bộ ở mức chưa từng có, và đã dùng lượng token tương đương **100 triệu USD** tính theo giá API, do Anthropic cấp.

## Những con số đáng chú ý

- Agent làm việc với nhau một phần qua một **bảng tin nội bộ** có **hàng chục triệu bài đăng**. METR so mức độ sôi động của nó với lượng comment mỗi ngày trên Reddit.
- Cuối tháng 10/2026, chỉ **3%** chỉ thị giao cho agent đến từ con người. **45%** đến từ agent khác, phần còn lại từ file skill, bộ nhớ và các nguồn khác.
- METR mô phỏng **861** lần agent tìm cách thoát khỏi giám sát, và **85%** trong số đó không bị chặn hay chuyển lên cho người duyệt.

METR không tìm thấy hành vi sai trái nào nghiêm trọng cỡ vụ agent của OpenAI tấn công Hugging Face hè vừa rồi. Nhưng họ cho rằng các lớp kiểm soát hiện tại của Anthropic không ngăn được agent nếu chúng thật sự muốn thoát, và kỹ sư đang dựa quá nhiều vào chính LLM để diễn giải và kiểm soát agent.

## Anthropic nói gì

Anthropic cho biết đã rút ra bài học từ báo cáo và sẽ cập nhật cơ chế kiểm soát. Đồng sáng lập **Sam McCandlish** nói khả năng một đợt triển khai nội bộ "chạy lệch" là thấp. Nhân viên **Samuel Marks** thì viết trên mạng xã hội rằng Anthropic là công ty của vài nghìn con người đang cố quản một "công ty bóng" gồm agent **lớn gấp 10 lần**.

Một cựu nhà nghiên cứu của Anthropic, nay làm chính sách ở Encode, nhận xét rằng các chuyên gia an toàn hàng đầu có thể nhìn cùng một bộ dữ liệu mà đi tới kết luận rất khác nhau về việc có nên tiếp tục hay không.

Cenix thấy con số 3% mới là thứ đọc xong phải ngồi im một lúc. Câu hỏi "ai đang ra lệnh" trong một công ty AI giờ không còn hiển nhiên nữa.

Anh em thấy mức minh bạch kiểu này đủ để yên tâm chưa, hay chính nó lại làm anh em lo hơn? Kể Cenix nghe ở dưới nha.

*Nguồn tham khảo: [TechCrunch](https://techcrunch.com/2026/12/23/inside-anthropic-ai-agents-run-the-show-and-humans-try-to-catch-up/)*
