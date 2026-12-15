---
title: "Làn sóng tấn công bằng AI đánh vào hàng chục website chính phủ Mỹ — lỗ hổng NemesIIS bị khai thác chỉ vài giờ sau khi lộ"
slug: lo-hong-nemesiis-ai-tan-cong-website-chinh-phu-my
category: cong-nghe
date: 2026-12-15
author: Cenix
excerpt: "Ít nhất 80 hệ thống chính phủ bị tấn công bằng công cụ hack tự động Artex, trong khi khoảng 1.800 máy chủ .gov vẫn chưa vá. Bài học về tốc độ vá lỗi chưa bao giờ rõ hơn."
cover: cover.svg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/14/a-fresh-wave-of-ai-led-hacks-hit-dozens-of-u-s-government-websites/"
featured: false
---

Cuối tuần qua, hàng loạt website chính phủ Mỹ hứng một làn sóng tấn công mới, ngay sau khi giới nghiên cứu công bố lỗ hổng trong phần mềm máy chủ web của **Microsoft** đang chạy rất nhiều trang trong số đó. Lỗ hổng được đặt tên **NemesIIS** (CVE-2026-142748), cho phép kẻ tấn công chiếm quyền máy chủ mà không cần tài khoản hay mật khẩu. Đây là tin về an ninh, ảnh hưởng tới dịch vụ công của người dân, không phải chuyện để đùa.

## Vá không kịp tốc độ của máy

Microsoft phát hành bản vá khẩn cấp từ ngày **8/12**, nhưng việc khai thác hàng loạt bắt đầu chỉ vài giờ sau khi lỗ hổng được công bố, nhiều đơn vị chưa kịp cài.

Hai công ty bảo mật **SOCRadar** và **InfraWatch** phát hiện ít nhất **80** hệ thống chính phủ bị tấn công bằng **Artex**, công cụ hack dùng AI có thể tự vận hành cuộc tấn công. Họ thấy được hoạt động này vì chính nhóm vận hành để lộ hệ thống Artex ra internet. Hai công ty cho biết ghi chú của nhóm này viết bằng tiếng Trung, nhưng hiện vẫn chưa rõ ai đứng sau.

Theo Reuters, các tên miền bị xâm nhập có **NASA**, Cục Công viên Quốc gia và Bộ Năng lượng Mỹ. Cơ quan Sáng chế Mỹ xác nhận một vụ xâm nhập "rất hạn chế". Nhà nghiên cứu **Anurag Sen** nói với TechCrunch còn ít nhất **1.800** máy chủ thuộc tên miền .gov liên bang chưa vá, trong đó có hệ thống cảnh sát và 911, bảng điều khiển cảnh báo khẩn cấp, cổng thông tin y tế và hàng trăm máy chủ email.

## Từ "lén lút" sang "nhanh như chớp"

Các công cụ mã nguồn mở như Artex tự động hoá việc khai thác những lỗi đơn giản và dội request vào website, chấp nhận bị phát hiện để đổi lấy tốc độ. Tuần trước, các vụ tấn công vào hệ thống trợ cấp thất nghiệp đã buộc ít nhất **7** bang phải tạm tắt cổng thông tin, Maryland ban bố tình trạng khẩn cấp.

Cenix thấy bài học cho anh em làm hệ thống ở đâu cũng giống nhau: khoảng thời gian từ lúc lỗ hổng lộ ra tới lúc bị khai thác giờ tính bằng giờ, không còn tính bằng tuần. Quy trình vá lỗi chậm chạp là thứ AI tấn công đang nhắm vào đầu tiên.

Đơn vị của anh em mất bao lâu để vá một lỗ hổng nghiêm trọng? Comment cho Cenix nha.

*Nguồn tham khảo: [TechCrunch](https://techcrunch.com/2026/12/14/a-fresh-wave-of-ai-led-hacks-hit-dozens-of-u-s-government-websites/)*
