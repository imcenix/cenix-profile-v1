---
title: "Perplexity chặn được một hacker AI tự hành nhắm vào tài khoản model — và lần ra luôn máy chủ điều khiển bị để lộ"
slug: perplexity-chan-hacker-ai-tu-hanh-danh-cap-token
category: cong-nghe
date: 2026-12-04
author: Cenix
excerpt: "Đầu tháng 11, một chiến dịch tấn công dùng AI đã gom thông tin đăng nhập rồi dội hàng loạt yêu cầu leo thang quyền để chiếm tài khoản Amazon Bedrock của Perplexity. Ít nhất hai công ty khác cũng bị nhắm."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/02/perplexity-caught-an-autonomous-ai-hacker-trying-to-steal-tokens/"
featured: false
---

Kỷ nguyên AI tấn công AI đã tới thật, và Perplexity vừa công bố một bản báo cáo sự cố cho thấy điều đó rõ hơn bao giờ hết.

Theo báo cáo, trong **tuần đầu tháng 11**, Perplexity đã chống lại một cuộc tấn công do AI điều khiển. Kẻ tấn công dành vài ngày gom thông tin đăng nhập, sau đó dội hàng loạt yêu cầu **leo thang đặc quyền** vào máy chủ của công ty, mục tiêu là chiếm quyền tài khoản **Amazon Bedrock** của Perplexity.

## Lần ra đầu mối nhờ một sơ hở

Điểm may mắn: Perplexity tìm được một **máy chủ điều khiển (command-and-control) bị lộ công khai**, từ đó có cái nhìn chi tiết về toàn bộ chiến dịch. Cuộc tấn công sử dụng một harness mã nguồn mở tên **Cairn**, được mô tả là tương tự Artex, công cụ hack bằng AI từng gây chú ý trước đó.

Perplexity không phải nạn nhân duy nhất. Ít nhất **hai công ty khác** bị tấn công theo cách tương tự, được báo cáo gọi ẩn danh là "Company A" và "Company B". Trong mọi trường hợp, mục tiêu đều là chiếm các tài khoản có quyền truy cập model frontier. Rất may Perplexity đã phòng thủ thành công.

Cenix thấy đây là lời nhắc nghiêm túc cho bất kỳ ai đang làm sản phẩm AI: quyền truy cập model và token giờ là tài sản đáng giá, đủ để kẻ xấu dựng cả chiến dịch tự động để đánh cắp. Rà lại quyền hạn, xoay vòng khóa API và giám sát bất thường không còn là việc để sau.

Công ty anh em đã có quy trình bảo vệ API key và tài khoản cloud chưa, hay vẫn đang để key nằm trong file .env của ai đó? Chia sẻ kinh nghiệm bên dưới nha.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/12/02/perplexity-caught-an-autonomous-ai-hacker-trying-to-steal-tokens/)*
