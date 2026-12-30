---
title: "Google xác nhận bị đánh cắp code của hai model Gemini 4 đúng dịp Giáng sinh — cửa vào là lỗ hổng gắn với thông tin đăng nhập của một nhân viên"
slug: google-bi-danh-cap-code-gemini-4-hydrogen-carbon
category: ai
date: 2026-12-30
author: Cenix
excerpt: "Trong hai ngày 24 và 25/12, kẻ tấn công đã lọt vào một môi trường thử nghiệm trên cloud của Google và sao chép code của Gemini 4 Hydrogen và Gemini 4 Carbon. Google nói dữ liệu khách hàng không bị đụng tới."
cover: cover.jpg
source_name: "Google"
source_url: "https://blog.google/innovation-and-ai/technology/safety-security/unauthorized-exfiltration-testing-environment/"
featured: true
---

Một tin không vui cho ngành AI cuối năm. **Google** vừa xác nhận trong hai ngày **24 và 25/12/2026**, một kẻ tấn công đã xâm nhập vào một môi trường thử nghiệm độc lập trên cloud, nơi chạy các model Gemini, và sao chép code của hai model đang được dùng rộng rãi: **Gemini 4 Hydrogen** và **Gemini 4 Carbon**. Đây là sự cố bảo mật thật, nên Cenix chỉ thuật lại đúng những gì đã được công bố.

## Những gì Google đã nói

Bài viết trên blog của Google do **Heather Adkins** (Phó chủ tịch Kỹ thuật Bảo mật) và **Chris Betz** (CISO của Google Cloud) đứng tên cho biết:

- Kẻ tấn công lợi dụng **một lỗ hổng liên quan tới thông tin đăng nhập của một nhân viên**. Đội bảo mật đã chặn quyền truy cập.
- Google khẳng định không có dấu hiệu model bị chỉnh sửa, không có người trong nội bộ tiếp tay, và không có truy cập trái phép vào dữ liệu khách hàng, người dùng hay dữ liệu huấn luyện.
- Chưa thấy dấu hiệu kẻ tấn công chạm tới các model khác, kể cả các model thế hệ mới chưa ra mắt.
- Google đang làm việc với cơ quan thực thi pháp luật để truy tìm thủ phạm.

Theo **CBS News**, **Alphabet** cũng đã báo cáo vụ việc trong hồ sơ gửi cơ quan quản lý. TNW lưu ý Google chưa nói rõ phần bị lấy có bao gồm **weights**, tức bộ trọng số làm nên năng lực của model, hay không. Khác biệt này quan trọng: có code là một chuyện, có weights thì gần như có cả model.

## Bối cảnh: AI trở thành mục tiêu

Google viết rằng họ đã thấy **nhiều nỗ lực** truy cập, **distill** (chưng cất, tức dùng output của model lớn để luyện model khác) hoặc đánh cắp code model AI, nhắm vào cả Google lẫn các công ty AI khác. CBS dẫn báo cáo của CrowdStrike: số vụ xâm nhập có AI hỗ trợ tăng **hơn 9.000%** từ tháng 7 tới tháng 11. Hiện chưa rõ vụ của Google có dùng AI hay không.

Cenix thấy điểm đáng suy nghĩ nhất là cửa vào. Tường lửa có dày cỡ nào thì một tài khoản nhân viên bị lợi dụng vẫn đủ để mở cửa. Với các công ty AI, model giờ là tài sản đắt nhất, và bảo vệ nó cũng phải nghiêm như bảo vệ két sắt.

Anh em nghĩ các hãng AI nên siết bảo mật theo hướng nào? Comment cho Cenix nha.

*Nguồn tham khảo: [Google](https://blog.google/innovation-and-ai/technology/safety-security/unauthorized-exfiltration-testing-environment/), [CBS News](https://www.cbsnews.com/news/alphabet-gemini-code-stolen-cloud-breach/)*
