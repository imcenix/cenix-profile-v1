---
title: "AWS lần đầu cho chạy Claude ngay trong trung tâm dữ liệu của khách hàng — ngân hàng và chính phủ hết cớ né AI đóng"
slug: aws-dua-claude-vao-trung-tam-du-lieu-rieng
category: ai
date: 2026-12-04
author: Cenix
excerpt: "Tại re:Invent, AWS và Anthropic công bố doanh nghiệp có thể chạy Claude on-premises qua AWS AI Factories. Khách lo điện và mặt bằng, Amazon lo phần còn lại."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/02/aws-is-making-anthropic-claude-available-on-premises-for-the-first-time/"
featured: false
---

Một trong những lý do lớn khiến ngân hàng, bảo hiểm hay cơ quan nhà nước ngại dùng model AI đóng là dữ liệu phải rời khỏi nhà. Tại sự kiện **AWS re:Invent**, AWS và Anthropic vừa gỡ đúng nút thắt đó: lần đầu tiên, doanh nghiệp có thể chạy **Claude** ngay trong trung tâm dữ liệu của chính mình.

Giải pháp đi qua **AWS AI Factories** và **Amazon Bedrock**. AI Factories là hệ thống hạ tầng AI do AWS quản lý toàn phần nhưng đặt tại data center của khách, dùng chip **Trainium** và/hoặc GPU **Nvidia**. Cách chia việc rất gọn: khách hàng lo điện và mặt bằng, Amazon cung cấp và vận hành phần còn lại.

## Bí quyết nằm ở Nitro v7

Hai bên cũng ra mắt **Claude Managed Agents for Amazon Bedrock**, cho phép doanh nghiệp chạy agent dựa trên Claude trong hạ tầng AWS của riêng họ. Nền tảng của mọi thứ là **Nitro v7**, công nghệ cô lập workload để prompt, output và file tải lên không thể bị nhà cung cấp model hay chính AWS truy cập. Amazon nói Nitro v7 là một lý do khiến Anthropic đồng ý cho Claude chạy on-premises lần đầu.

Cenix thấy nước đi này đáng chú ý vì xu hướng gần đây: doanh nghiệp ngày càng chuộng model open-weight để tự chạy trên phần cứng riêng. Đưa Claude vào AI Factories là cách để model đóng giành lại nhóm khách hàng lớn và chịu quản lý chặt nhất, những nơi mà trước giờ chuyện gửi dữ liệu lên cloud là cả một quy trình duyệt dài.

Nếu công ty anh em làm trong ngành tài chính hay y tế, chạy AI ngay tại chỗ có đủ để sếp gật đầu chưa? Comment cho Cenix nghe thực tế ở chỗ anh em nha.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/12/02/aws-is-making-anthropic-claude-available-on-premises-for-the-first-time/)*
