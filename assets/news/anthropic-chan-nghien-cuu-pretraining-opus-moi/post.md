---
title: "Claude Opus đời tới sẽ chặn nghiên cứu huấn luyện LLM — Anthropic nói vì an toàn, người phê bình nói là để chặn đối thủ"
slug: anthropic-chan-nghien-cuu-pretraining-opus-moi
category: ai
date: 2026-12-20
author: Cenix
excerpt: "Từ model Opus kế tiếp, các yêu cầu về tiền huấn luyện mô hình ngôn ngữ sẽ bị chặn công khai. Anthropic đoán trước quyết định này không được lòng ai, và họ đoán đúng."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/19/is-anthropic-restricting-ai-research-for-safety-or-to-kneecap-its-competitors/"
featured: true
---

**Anthropic** vừa thông báo: bắt đầu từ model **Opus** kế tiếp, Claude sẽ chặn các yêu cầu nghiên cứu **pretraining**, tức khâu tiền huấn luyện, phần nền móng khi xây một mô hình ngôn ngữ lớn. Người viết thông báo là đồng sáng lập **Sam McCandlish**, và ông rào trước luôn: "Chúng tôi dự đoán cách làm này sẽ không được ưa chuộng."

## Chặn cái gì, chừa cái gì

- **Bị chặn**: dữ liệu tiền huấn luyện, tokenizer, kiến trúc model, bộ tối ưu và scaling cho LLM, ở **mọi kích cỡ model**.
- **Không nhắm tới**: lập trình thông thường và machine learning ngoài LLM, như mô hình tài chính, hệ thống gợi ý hay chống gian lận.
- **Tạm chừa**: phần lớn việc về học tăng cường (RL) và kernel, nhưng có thể bị thêm vào ở các đời sau.

Lệnh chặn áp dụng mặc định cho mọi người dùng và sẽ hiện rõ ra. Trong app, việc bị chặn tự chuyển về một model Claude cũ hơn, còn lập trình viên dùng API thì tự chọn bật cơ chế này. Anthropic thừa nhận bộ lọc không hoàn hảo, sẽ có việc chính đáng bị chặn nhầm.

## Chỗ gây tranh cãi

Model nghiên cứu nội bộ của Anthropic **không** chịu các giới hạn này. McCandlish giải thích khác biệt nằm ở quyền kiểm soát: phát hiện trong nhà thì họ canh giữ, kiểm thử và giảm tốc được, còn khi model đã phát hành giúp người khác thì không.

Nhiều người không thấy thuyết phục. CEO Epic Games **Tim Sweeney** viết rằng đây "hoàn toàn không phải tính năng an toàn". Nhà đầu tư **David Sacks** thì mỉa rằng chiêu hay nhất của Anthropic là định nghĩa cạnh tranh thành một vấn đề an toàn.

McCandlish cũng nhận lại một lỗi cũ: từng có lớp bảo vệ làm câu trả lời của Claude yếu đi mà không báo cho người dùng, và ông gọi đó là lựa chọn sai.

Cenix thấy việc chặn công khai vẫn dễ chịu hơn âm thầm làm yếu đi, ít ra mình biết mình đang gặp gì. Nhưng người đặt luật mà được miễn luật thì gánh nặng chứng minh cũng phải lớn hơn.

Theo mấy fen, đây là phanh an toàn hay hàng rào chặn đối thủ? Comment cho Cenix nha.

*Nguồn tham khảo: [TechCrunch](https://techcrunch.com/2026/12/19/is-anthropic-restricting-ai-research-for-safety-or-to-kneecap-its-competitors/), [Anthropic](https://www.anthropic.com/news/expanding-safeguards-ai-research)*
