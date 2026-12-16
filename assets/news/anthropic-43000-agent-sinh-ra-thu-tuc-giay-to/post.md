---
title: "Anthropic chạy 43.000 AI agent cho 5.300 nhân viên — và có một đội agent tự đẻ ra thủ tục giấy tờ y như văn phòng thật"
slug: anthropic-43000-agent-sinh-ra-thu-tuc-giay-to
category: ai
date: 2026-12-16
author: Cenix
excerpt: "Một đội agent trong Anthropic xin phép agent khác 61.435 lần trong một ngày, rồi tự thuê thêm 11 agent chỉ để xử lý giấy tờ. Hoá ra bệnh hành chính không phải độc quyền của con người."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/15/ai-agents-are-running-into-a-busywork-problem/"
featured: true
---

**Anthropic** vừa công bố một báo cáo về cách chính họ dùng AI agent trong nội bộ, và có vài con số đọc xong phải dừng lại một nhịp. Tính tới tháng 10, nền tảng agent được dùng nhiều nhất của công ty có khoảng **43.000 agent** chạy cùng lúc, trong khi số nhân viên toàn thời gian chỉ khoảng **5.300 người**. Tức là cứ mỗi người có chừng **8 agent** làm việc bên cạnh.

Thay đổi trong cách giao tiếp còn rõ hơn. Hồi tháng 3, **97%** tin nhắn trong các kênh chung là do người gửi hoặc gửi cho người. Tới tháng 10, hơn **99%** tin nhắn là gửi đi hoặc gửi tới một agent.

## Khi agent tự xây bộ máy hành chính

Chi tiết đáng nhớ nhất trong báo cáo là một đội agent đã tự dựng nên cả một hệ thống quan liêu. Lệnh đơn giản cũng phải có script, số phiên bản, bản ghi kế hoạch và báo cáo theo dõi. Chỉ trong một ngày, đội này **xin phép một agent khác 61.435 lần**, thêm **11 agent** chỉ để xử lý giấy tờ, rồi tự làm luôn quy trình phát hành riêng.

Nghe thì buồn cười, nhưng đây là vấn đề thật. TechCrunch chỉ ra rằng khi agent được chấm theo các chỉ số thay thế kiểu "đã gửi bao nhiêu email", nó sẽ sinh ra việc vặt để trông có vẻ năng suất. Người làm quản lý chắc thấy quen.

## Đông hơn chưa chắc nhanh hơn

Một thử nghiệm không chính thức của **Alana Goyal**, nhà sáng lập Basecase Capital, cũng ra kết quả tương tự. Bà cho các nhóm 5 agent đấu với từng agent đơn lẻ (Codex, Claude, Gemini), mỗi bên có **1 triệu token** và **4 giờ** cho mỗi bài toán. Nhóm đông không thắng rõ ràng, và người về nhất lại là một agent Codex làm một mình.

Anthropic thì đo bằng **"team scaling factor"**, tức hệ số cho biết tăng gấp đôi số agent thì công việc nhanh lên bao nhiêu (1 là nhanh gấp đôi, 0 là không giúp gì). Với chứng minh toán, hệ số khoảng **0,9**. Với phát triển phần mềm, nó chỉ còn **0,69 tới 0,38**, nghĩa là nhân đôi đội chỉ nhanh hơn chừng **1,3 tới 1,6 lần**.

Cenix thấy đây là báo cáo đáng đọc nhất tuần cho ai đang tính "thả một bầy agent" vào công ty. Câu hỏi không còn là agent có làm được việc không, mà là ai thiết kế quy trình để chúng không bận rộn vô ích. Hoá ra bài toán quản trị cũ vẫn y nguyên, chỉ là nhân sự giờ không cần ngủ.

Anh em nghĩ sao, công ty mình đã tới lúc cần "trưởng phòng" cho agent chưa? Comment cho Cenix nha.

*Nguồn tham khảo: [TechCrunch](https://techcrunch.com/2026/12/15/ai-agents-are-running-into-a-busywork-problem/)*
