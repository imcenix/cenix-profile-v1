---
title: "AWS lần đầu cho chạy Claude ngay trong trung tâm dữ liệu của doanh nghiệp — Anthropic gật đầu nhờ một con chip cách ly"
slug: aws-dua-claude-vao-tan-trung-tam-du-lieu-doanh-nghiep
category: ai
date: 2026-12-03
author: Cenix
excerpt: "Ngân hàng, bệnh viện, cơ quan nhà nước giờ có thể đặt Claude ngay trong phòng máy của mình. Chìa khóa nằm ở Nitro v7, lớp phần cứng khiến cả Amazon lẫn Anthropic không nhìn được dữ liệu khách."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/02/aws-is-making-anthropic-claude-available-on-premises-for-the-first-time/"
featured: true
---

Anh em làm mảng doanh nghiệp chắc sẽ thấy tin này đáng chú ý nhất tuần. Tại sự kiện **AWS re:Invent**, AWS và Anthropic công bố lần đầu tiên khách hàng doanh nghiệp có thể chạy **Claude ngay trong trung tâm dữ liệu của chính họ** — tức on-premises, không cần đẩy dữ liệu lên cloud công cộng.

## Cách nó vận hành

Claude on-prem được phân phối qua hai dịch vụ: **AI Factories** và **Bedrock**. AI Factories hiểu nôm na là "private cloud" kiểu mới: AWS mang nguyên một hệ thống AI được quản lý trọn gói — chip **Trainium** và/hoặc GPU **Nvidia**, mạng, lưu trữ, cơ sở dữ liệu — đặt vào phòng máy của khách. Khách chỉ lo điện và mặt bằng, phần còn lại Amazon cung cấp và vận hành.

Đi kèm còn có **Claude Managed Agents for Amazon Bedrock**, cho phép doanh nghiệp chạy agent dựa trên Claude ngay trong hạ tầng AWS của riêng mình.

## Nitro v7 — lý do Anthropic chịu mở cửa

Cả hai hệ thống dựa trên **Nitro v7**, phiên bản phần cứng mới của Amazon. Nitro v7 cách ly workload sao cho prompt, output và file tải lên **không thể bị nhà cung cấp model hay AWS truy cập**. Nói cách khác, Amazon và Anthropic không thể dùng cái gọi là "context exhaust" — phần dữ liệu thừa sinh ra khi khách dùng AI — để train model hay làm sản phẩm cạnh tranh. Amazon cho biết đây chính là một trong những lý do Anthropic đồng ý cho Claude chạy on-prem.

Góc nhìn của Cenix: doanh nghiệp ngày càng nghiêng về model open-weight để tự chạy trên phần cứng của mình. Đưa Claude vào tận phòng máy của các tổ chức lớn, chịu nhiều quy định, là cách Anthropic giữ chân đúng nhóm khách sợ lộ dữ liệu nhất. Bài gốc chưa nêu giá hay mốc thời gian cụ thể.

Nếu công ty anh em được chọn giữa model đóng chạy tại chỗ và model open-weight tự host, anh em sẽ chọn bên nào? Comment cho Cenix biết nhé.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/12/02/aws-is-making-anthropic-claude-available-on-premises-for-the-first-time/)*
