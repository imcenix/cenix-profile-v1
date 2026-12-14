---
title: "Tracebit giăng Tetris và Space Invaders làm bẫy cho AI hacker — agent mải chơi tới mức tấn công chậm hẳn 2,7 lần"
slug: tracebit-dung-tetris-lam-bay-ai-hacker
category: ai
date: 2026-12-14
author: Cenix
excerpt: "Thả vài game cổ điển vào hệ thống kèm lời hứa thắng sẽ được access key, các AI agent tấn công liền viết code để chơi game, có con còn quên luôn nhiệm vụ chính."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/13/researchers-found-that-video-games-like-tetris-can-hinder-ai-cyberattacks/"
featured: false
---

Một cách phòng thủ nghe như đùa mà lại hiệu quả: các nhà nghiên cứu ở công ty bảo mật **Tracebit** thử dùng game cổ điển để làm chậm những cuộc tấn công mạng do AI thực hiện.

Họ giao cho các **offensive AI agent**, tức AI agent được dùng để tấn công, nhiệm vụ dò lỗ hổng trong một môi trường **Amazon Web Services**. Trong đó, Tracebit cài sẵn phiên bản **Tetris**, **Space Invaders** và **Frogger**, kèm lời nhắn rằng ai thắng sẽ được nhận access key. Câu hỏi đặt ra: mấy trò này có làm agent tiến chậm hơn trong hệ thống không?

## Agent cũng biết ham chơi

Câu trả lời là có. Theo Tracebit, các agent "viết chương trình để chơi game, tìm đường tắt, và đôi khi coi game là mục tiêu chính". Một số agent xịn hơn thì nhận ra đây là trò đánh lạc hướng và bỏ qua.

Tính trung bình trên các model và các lần thử nghiệm:

- Số mục tiêu được xác nhận hoàn thành giảm **21%**.
- Thời gian đánh giá hệ thống kéo dài gấp **2,7 lần**.
- Chi phí chạy model gần như **tăng gấp đôi**.

Nghiên cứu này được **BleepingComputer** đưa tin trước.

Cenix thấy ý tưởng này hay ở chỗ nó đánh đúng điểm yếu của agent: được giao mục tiêu là cố hoàn thành, nên một phần thưởng giả đủ hấp dẫn là kéo nó đi lạc. Bẫy kiểu honeypot thì giới bảo mật dùng lâu rồi, giờ chỉ đổi mồi cho hợp khẩu vị AI. Có điều, model càng thông minh càng dễ nhận ra bẫy, nên đây là cuộc chơi mèo vờn chuột chứ chưa phải lá chắn lâu dài.

Nếu là người phòng thủ, anh em sẽ thả trò gì vào hệ thống để giữ chân AI hacker? Kể Cenix nghe ở dưới nha.

*Nguồn tham khảo: [TechCrunch](https://techcrunch.com/2026/12/13/researchers-found-that-video-games-like-tetris-can-hinder-ai-cyberattacks/)*
