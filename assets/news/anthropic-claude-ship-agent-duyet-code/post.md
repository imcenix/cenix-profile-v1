---
title: "Anthropic ra mắt Claude Ship — AI không chỉ review code mà còn được quyền bấm duyệt"
slug: anthropic-claude-ship-agent-duyet-code
category: ai
date: 2026-11-24
author: Cenix
excerpt: "Bộ agent mới của Anthropic tự sửa CI lỗi, gỡ merge conflict và duyệt các thay đổi thường lệ theo một file chính sách viết bằng ngôn ngữ tự nhiên."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/11/23/anthropic-launches-claude-ship-letting-ai-agents-review-fix-and-approve-code-changes/"
featured: false
---

Mấy fen làm dev chú ý nè. Anthropic vừa công bố **Claude Ship**, một bộ AI agent tự động hóa ba khâu quen thuộc của quy trình code: review, sửa lỗi và **duyệt** các thay đổi thường lệ. Review code bằng AI thì nhiều công cụ đã làm rồi, phần đáng bàn ở đây là AI được trao quyền approve.

## Ba mảnh ghép của Claude Ship

**Code Review** đã chính thức phát hành. Hai phần còn lại đang ở bản beta:

- **PR Steward** xử lý các check CI bị lỗi, merge conflict và góp ý từ Code Review. Sau mỗi lần push, nó để lại bình luận ghi rõ đã đổi gì và cách rollback.
- **Claude Approvals** duyệt thay đổi dựa trên một chính sách do team tự viết thành file nằm ngay trong repository, bằng ngôn ngữ tự nhiên. Chính sách có thể dựa vào kết quả của Code Review hoặc các bộ phân loại riêng của công ty.

Vì đang beta, Anthropic khuyên chạy Approvals ở chế độ **chỉ quan sát** trước. Team có thể bắt đầu với một repo, đặt giới hạn chi tiêu theo tháng, chọn độ sâu review (**Quick, Standard hoặc Deep**) và quyết định thay đổi nào phải chuyển cho người thật xem.

> "Ở team Claude Code, Claude viết phần lớn code của chúng tôi." — blog Anthropic

Claude Ship đang mở cho gói **Claude Team và Enterprise**, áp dụng với repository trên GitHub.

Theo Cenix, đây là bước đi rất logic: khi AI viết code nhanh hơn người, nút thắt chuyển sang khâu review. Nhưng giao quyền duyệt cho máy là chuyện về niềm tin, và việc Anthropic thiết kế sẵn chế độ quan sát, nút rollback và luật leo thang cho thấy họ hiểu điều đó.

Anh em có dám để AI tự approve PR trong repo của team mình không, dù chỉ với mấy thay đổi nhỏ? Comment chia sẻ nha.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/11/23/anthropic-launches-claude-ship-letting-ai-agents-review-fix-and-approve-code-changes/)*
