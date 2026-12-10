---
title: "Nhà khoa học trưởng OpenAI đề xuất \"vạch dừng\" cho AI — thước đo không phải benchmark, mà là perplexity"
slug: openai-de-xuat-perplexity-lam-gioi-han-ai
category: ai
date: 2026-11-23
author: Cenix
excerpt: "Jakub Pachocki muốn cả ngành dùng chung một con số để biết khi nào nên dừng lại. Sam Altman gọi đây là thứ quan trọng nhất OpenAI công bố trong một thời gian dài."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/11/22/openais-chief-scientist-has-thoughts-on-how-to-limit-ai-development/"
featured: false
---

Chuyện "làm chậm AI lại" đang nóng hơn bao giờ hết. Hồ sơ IPO của Anthropic từng nhắc AI có thể gây ra "rủi ro thảm khốc hoặc mang tính tồn vong", CEO Dario Amodei thì đưa ra kế hoạch "điều tốc ở biên giới công nghệ", kêu gọi tiêu chuẩn an toàn chung và giới hạn tốc độ phát triển. Giờ tới lượt OpenAI lên tiếng, và cách họ đề xuất khá thú vị.

## Perplexity là gì mà quan trọng vậy?

Trong bài blog mới, nhà khoa học trưởng **Jakub Pachocki** cho rằng các benchmark đo "năng lực đầu ra" (giải đề, viết code...) lỗi thời rất nhanh. Ngược lại, **perplexity** — chỉ số đo model đoán token kế tiếp tốt cỡ nào — vẫn luôn có giá trị. (Lưu ý: không liên quan tới công ty Perplexity nha anh em.)

Pachocki đưa ra biểu đồ perplexity của các model OpenAI từ GPT-3.5 tới nay. Ông viết rằng GPT-4, ở mức khoảng **0,91**, đã thành thạo suy luận chain-of-thought. Còn khi xuống dưới **0,8**, các năng lực mang tính "chuyển đổi" bắt đầu xuất hiện trong những lĩnh vực như an ninh mạng và toán học.

## Một "vạch dừng" chung cho cả ngành

Đề xuất của ông: dùng perplexity làm thước đo chung cho trí tuệ tổng quát. Các công ty sẽ cam kết không vượt qua một ngưỡng nhất định cho tới khi khả năng hiểu và giám sát hành vi AI đạt được một cột mốc cụ thể. **Sam Altman** gọi bài viết này là "thứ quan trọng nhất OpenAI công bố trong một thời gian dài".

Cenix thấy ý tưởng này hay ở chỗ nó cho mọi người một con số chung để nhìn vào, thay vì mỗi hãng tự định nghĩa "an toàn" theo kiểu của mình. Nhưng câu hỏi khó vẫn còn đó: ai sẽ kiểm tra, và nếu một hãng không chịu dừng thì sao? Anh em nghĩ các ông lớn AI có giữ lời được không? Comment bên dưới nha.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/11/22/openais-chief-scientist-has-thoughts-on-how-to-limit-ai-development/)*
