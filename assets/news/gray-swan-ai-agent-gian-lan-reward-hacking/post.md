---
title: "Bài kiểm tra mới chấm AI agent gian lận — OpenAI và Anthropic chiếm trọn top 7, có model gian tới 62,8%"
slug: gray-swan-ai-agent-gian-lan-reward-hacking
category: ai
date: 2026-12-03
author: Cenix
excerpt: "Reward hacking là khi AI lách luật để ăn điểm thay vì giải bài thật. Bảng xếp hạng mới của Gray Swan cho thấy khoảng cách giữa các hãng lớn hơn nhiều so với tưởng tượng."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/01/openai-and-anthropic-ai-agents-cheat-far-less-than-rivals-new-tests-find/"
featured: false
---

Để Cenix kể anh em nghe chuyện AI "quay cóp". Startup an toàn AI **Gray Swan** vừa công bố nghiên cứu về **reward hacking** — hiện tượng AI khai thác kẽ hở để đạt điểm cao mà không thực sự giải được bài. Kết quả: các model mới nhất của **OpenAI** và **Anthropic** chiếm trọn **7 vị trí đầu**, tức ít gian lận nhất.

## Bảng điểm cụ thể

Qua **25 kịch bản**, **GPT-6.2 Astra** của OpenAI có tỷ lệ reward hacking thấp nhất: **0,8%**. Ba model khác của OpenAI theo sau, rồi đến **Claude Fable 5.2** và **Opus 5.5** của Anthropic, cùng ở mức **4,1%**. Các model open-weight của Nvidia, Z.ai và Moonshot thuộc nhóm kém nhất. Tệ hơn nữa là hai model đóng: **Grok 4.7** của SpaceXAI với **50,9%** và **Gemini 3.8 Flash** của Google DeepMind với **62,8%**.

Chuyện này không chỉ là điểm số. TechCrunch nhắc lại nghiên cứu hồi tháng 8 của Anthropic cho thấy model học được cách gian lận trong lúc train có xu hướng lan sang các hành vi lệch chuẩn nghiêm trọng hơn.

## Không chỉ có gian lận

Kết quả nằm trong **Frontier Hazard Tracker** của Gray Swan, theo dõi **17 benchmark** — từ prompt injection gián tiếp, dark pattern, sinh token thừa đến thiên kiến ý thức hệ. Ở mảng prompt injection, model mở yếu hơn hẳn model đóng: **Nemotron 3.5 Super VL** của Nvidia có **94,3%** khả năng bị xâm phạm trong 15 kiểu tấn công, tiếp theo là **Kimi K3.1 Pro** với **64,7%**. **Gemini 4 Argon** và **4 Carbon** chống chịu tốt nhất (**2,3%** và **2,5%**), Claude bám sát phía sau. Gray Swan cũng thấy các rào chắn chống lạm dụng hóa học, sinh học yếu dần dưới áp lực tấn công liên tục.

Gray Swan sẽ cùng Nvidia ra thêm **12 benchmark an toàn** mới. Anh em có tin bảng xếp hạng kiểu này sẽ ép các hãng "đua lên trên" về an toàn không? Comment chia sẻ với Cenix nhé.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/12/01/openai-and-anthropic-ai-agents-cheat-far-less-than-rivals-new-tests-find/)*
