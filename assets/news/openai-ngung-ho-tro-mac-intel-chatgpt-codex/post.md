---
title: "OpenAI ngừng hỗ trợ Mac chip Intel cho ChatGPT và Codex từ 15/1/2027 — app vẫn mở được, nhưng hết cam kết sửa lỗi"
slug: openai-ngung-ho-tro-mac-intel-chatgpt-codex
category: cong-nghe
date: 2026-12-24
author: Cenix
excerpt: "App ChatGPT trên desktop, Codex CLI và extension Codex cho IDE sẽ thôi được hỗ trợ chính thức trên Mac Intel. Ai đang chạy bản Intel trên máy Apple silicon thì nên đổi ngay."
cover: cover.webp
source_name: "9to5Mac"
source_url: "https://9to5mac.com/2026/12/23/openai-is-dropping-intel-mac-support-for-chatgpt-and-codex-next-month/"
featured: false
---

**OpenAI** sẽ ngừng hỗ trợ chính thức máy **Mac chạy chip Intel** cho app **ChatGPT** và bộ công cụ **Codex** từ tháng sau. Ghi chú phát hành ngày 18/12, được trang MacMagazine phát hiện, viết ngắn gọn: hỗ trợ cho Mac Intel kết thúc vào **ngày 15/1/2027**.

## Cái gì bị ảnh hưởng

Từ mốc đó, OpenAI ngừng hỗ trợ chính thức trên Mac Intel cho ba thứ: **app ChatGPT desktop**, **Codex CLI** (kể cả lệnh `codex exec`) và **extension Codex cho IDE**.

Tin vui là **các bản đã cài sẽ không bị vô hiệu hoá**. OpenAI nói vẫn có thể phát hành bản cập nhật sau mốc này, nhưng sẽ không còn "đảm bảo tương thích hay sửa lỗi".

## Việc nên làm ngay

Nếu anh em dùng Mac Apple silicon mà lỡ cài bản Intel, cứ cài bản native lên cùng máy. Cách kiểm tra: trong Finder chọn app ChatGPT, vào **File > Get Info**, xem dòng **Kind**. Ghi "Application (Intel)" thì nên cài bản Apple silicon, còn ghi "Application (Apple silicon)" là đã chuẩn rồi.

Với dev, OpenAI khuyên kiểm tra kỹ nếu `codex exec` đang chạy trong script hoặc CI (hệ thống tích hợp liên tục), vì máy chạy job có thể không phải chiếc Mac anh em đang ngồi code. Job nào đang chạy trên Mac Intel nên chuyển sang Mac Apple silicon hoặc runner Linux tương thích, và chạy thử từng job trước khi đổi hẳn.

Cenix thấy đây là cái kết dễ đoán cho dòng Mac Intel trong thế giới công cụ AI. Điều đáng để ý nhất lại nằm ở phần CI: nhiều team quên mất mình còn một con Mac mini Intel nằm trong góc chạy pipeline, và tới lúc lỗi mới nhớ ra.

Anh em còn đang dùng Mac Intel để làm việc hằng ngày không, hay đã lên Apple silicon hết rồi? Comment cho Cenix nha.

*Nguồn tham khảo: [9to5Mac](https://9to5mac.com/2026/12/23/openai-is-dropping-intel-mac-support-for-chatgpt-and-codex-next-month/)*
