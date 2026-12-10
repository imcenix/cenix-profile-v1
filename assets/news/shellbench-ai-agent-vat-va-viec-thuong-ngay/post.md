---
title: "Benchmark mới ShellBench: AI agent xịn nhất vẫn trượt hơn một phần ba việc thường ngày — có lỗi chạm cả tới an toàn"
slug: shellbench-ai-agent-vat-va-viec-thuong-ngay
category: ai
date: 2026-11-25
author: Cenix
excerpt: "Dựng từ hơn 10 triệu tương tác thực tế, ShellBench cho thấy 15,7% lượt thử vi phạm ít nhất một yêu cầu an toàn."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/11/24/even-the-best-ai-agents-struggle-with-everyday-life/"
featured: false
---

AI agent đang được quảng cáo như trợ lý lo hết mọi thứ, nhưng một benchmark mới cho thấy tụi nó vẫn còn vất vả với chuyện đời thường.

**ShellBench** là bộ đánh giá mới dành cho công việc hằng ngày của agent, được xây dựng cùng The OpenClaw Foundation, Parsewave, Hugging Face, Red Hat và UC Berkeley, dựa trên hơn **10 triệu** tương tác thực tế của agent đã được ẩn danh.

## Kết quả không mấy dễ chịu

Theo TechCrunch, ngay cả các model tiên tiến nhất của OpenAI, Anthropic và Meta cũng thất bại **hơn một phần ba** số lần. Tính trên tất cả model được thử, **15,7%** lượt thử vi phạm ít nhất một yêu cầu an toàn. Đáng lo hơn, khoảng **10%** lượt làm đúng về kết quả vẫn trượt một tiêu chí an toàn.

Model đứng đầu là GPT-6 Astra của OpenAI, nhưng cũng chỉ làm đúng cả ba lần thử lặp lại trong chưa tới một nửa số trường hợp.

Vài tỷ lệ thất bại cụ thể nghe là thấy lo: **79,5%** với việc tính toán hợp lý chuyện đón con ở trường, **18,6%** với việc giữ kín một token tải lên ngân hàng nhạy cảm, và **40,3%** với việc đề xuất thanh toán hóa đơn trùng lặp hoặc sai.

## Môi trường chạy cũng quan trọng

Một điểm thú vị: kết quả thay đổi theo harness. GPT-6 Astra thắng Claude Fable 5.2 trong harness Pi nhưng lại kém hơn khi chạy trong Claude Code. Còn Muse Wonder Full của Meta đạt **56%** trong Pi và **38,1%** trong Claude Code.

Cenix thấy bài học rõ nhất ở đây là giao việc cho agent thì vẫn phải có người xem lại, nhất là những việc dính tới tiền bạc và con cái.

Anh em đã giao những việc gì cho AI agent rồi, và có lần nào nó làm hỏng chuyện chưa? Kể cho Cenix nghe dưới phần bình luận nhé.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/11/24/even-the-best-ai-agents-struggle-with-everyday-life/)*
