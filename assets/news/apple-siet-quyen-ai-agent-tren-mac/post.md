---
title: "Apple chốt loạt quyền mới cho AI agent trên Mac — hứa từ tháng 10, giờ mới thấy chi tiết"
slug: apple-siet-quyen-ai-agent-tren-mac
category: cong-nghe
date: 2026-11-17
author: Cenix
excerpt: "AI agent ngày càng đòi quyền đọc toàn bộ ổ đĩa và điều khiển cả máy. Với macOS 27.3, Apple tách nhỏ các quyền đó ra và bắt mọi thứ phải minh bạch hơn."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/11/16/apple-reveals-new-mac-security-controls-as-ai-agents-raise-privacy-risks/"
featured: false
---

Anh em nào xài AI agent trên Mac chắc quen cảnh app vừa cài đã xin "full disk access" và quyền điều khiển máy. Hồi đầu tháng 10, Apple mới chỉ hứa sẽ siết lại. Giờ hãng đã công bố chi tiết loạt thay đổi bảo mật, áp dụng từ **macOS 27.3**.

## Điểm khác biệt của agent

Apple giải thích: khác với chatbot chỉ trả lời câu hỏi, AI agent chạy ngay trên máy và có thể thao tác xuyên suốt hệ điều hành, file và ứng dụng. Mối lo này không phải lý thuyết, khi gần đây có phản ánh rằng app Muse của Meta đọc tin nhắn riêng khi chưa được đồng ý, và Wired từng báo về lỗ hổng trong app ChatGPT cho Mac có thể để lộ dữ liệu nhạy cảm.

## Những gì thay đổi

Quyền điều khiển thiết bị và quyền truy cập dữ liệu giờ được tách thành hai mục riêng: "System & App Protection Override" và "Accessibility". Việc cấp quyền gom về một cách duy nhất là chọn app từ danh sách. Khi bật override hoặc Full Disk Access, macOS sẽ nhắc chỉ cấp cho app thật sự cần, đồng thời cho xem rõ app đó với tới được những dữ liệu nào.

Người dùng còn có thể bắt app xin phép **mỗi lần** cần truy cập, và sẽ có biểu tượng báo hiệu khi một app đang điều khiển app khác. Với lập trình viên, Apple cảnh báo cấp full disk access là đặt toàn bộ dữ liệu trên Mac vào rủi ro, và khuyên thiết kế app chạy được với một nhóm thư mục giới hạn. App sao lưu hay công nghệ hỗ trợ thì xin ngoại lệ qua cơ chế "entitlements". Apple không cấm cài hay chạy agent.

Một chi tiết vui: Apple cũng đang hưởng lợi từ làn sóng người mua Mac mini, Mac Studio về chạy model AI cục bộ, nên siết chứ không chặn là nước đi khá khéo. Anh em có hay cấp quyền thoải mái cho app AI không, hay đã bắt đầu dè chừng? Chia sẻ với Cenix ở phần bình luận nhé.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/11/16/apple-reveals-new-mac-security-controls-as-ai-agents-raise-privacy-risks/)*
