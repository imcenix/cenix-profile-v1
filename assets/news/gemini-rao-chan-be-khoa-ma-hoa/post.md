---
title: "Google rào Gemini để không ai dùng nó bẻ khoá mã hoá — chấp nhận cả chuyện thỉnh thoảng từ chối oan người dùng"
slug: gemini-rao-chan-be-khoa-ma-hoa
category: ai
date: 2026-12-28
author: Cenix
excerpt: "Google cập nhật chính sách và gắn thêm lớp chặn cho hai model Gemini mới nhất là Carbon và Neon, để chúng không thể bị dùng làm yếu đi các chuẩn mã hoá đang giữ an toàn cho internet."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/27/google-says-its-adding-guardrails-to-prevent-gemini-from-weakening-cryptography/"
featured: true
---

**Google** vừa công bố loạt biện pháp mới để các model **Gemini** đời mới nhất không thể bị dùng vào việc bẻ khoá các chuẩn mã hoá phổ biến. Thông báo dẫn tới một bài blog của **Google DeepMind**, và đây là phản ứng trước nỗi lo đang lớn dần về an toàn của mã hoá trên mạng.

## Chuyện bắt đầu từ đâu

Đầu tháng 12, **NSA** cùng một số cơ quan chính phủ Mỹ ra một tuyên bố khá mơ hồ, gợi ý các công ty công nghệ hợp tác với chính phủ để nâng cấp hạ tầng số và an ninh mạng. Ngay sau đó, **Amazon, Anthropic, Apple, Cloudflare, Google, Meta, Microsoft, OpenAI và Oracle** ra tuyên bố chung rằng họ đang "accelerate the transition", tức đẩy nhanh việc chuyển sang **mã hoá hậu lượng tử** (post-quantum cryptography, loại mã hoá được thiết kế để chịu được cả máy tính lượng tử).

Gốc rễ của sự lo lắng là nghiên cứu của **Anthropic** và **OpenAI**, khi hai bên cho biết đã tìm ra điểm yếu trong một số cơ chế mã hoá đang dùng trên internet. Cả hai đều nói đây chưa phải mối đe doạ trước mắt với công chúng. Dù vậy, sự mơ hồ về mức độ nghiêm trọng được cho là đã góp phần vào một đợt bán tháo **bitcoin** và các đồng crypto khác.

## Google chặn những gì

Google làm hai việc:

- Cập nhật **chính sách cấm sử dụng AI tạo sinh** (Generative AI Prohibited Use Policy), ghi rõ việc dùng model để làm giảm độ an toàn của các chuẩn mã hoá phổ biến là bị cấm.
- Gắn lớp chặn vào các model Gemini mới nhất, bắt đầu từ **Carbon** và **Neon**, để chúng không thể bị dùng nhằm bẻ các cơ chế mã hoá phổ biến, làm yếu các giả định toán học nền tảng của mật mã, hay thu hẹp khoảng cách giữa các lớp độ phức tạp tính toán theo hướng ảnh hưởng tới mật mã.

Google nói quyết định này đến sau "những cuộc thảo luận sâu rộng với giới phòng thủ và làm việc với chính phủ Mỹ". Theo hãng, lớp chặn chỉ ảnh hưởng tới **một số ít yêu cầu rất cụ thể**. Anh em dev vẫn dùng Gemini để chuyển code sang mã hoá hậu lượng tử, bảo mật phần mềm bằng các thư viện mật mã, review bảo mật và làm phòng thủ. Mảng học thuật vẫn được hỗ trợ học về mật mã, và Gemini vẫn giúp tạo và kiểm tra chứng minh toán học, như việc kiểm chứng hình thức giao thức **Signal** bằng AlphaProof Code.

Google cũng thừa nhận lớp chặn có thể gây ra những lần từ chối không cần thiết, và nói đang "continuously refining", tức liên tục tinh chỉnh để giảm báo nhầm.

Cách làm này không phải không gây tranh cãi. **Anthropic** từng bị chỉ trích khi công bố giới hạn việc dùng **Claude** cho nghiên cứu AI, và nhiều người trên mạng xã hội cho rằng Google đang đi theo đúng lối đó.

Cenix thấy đây là kiểu đánh đổi sẽ còn lặp lại nhiều trong năm tới: model càng giỏi toán thì càng phải tự trói tay ở vài vùng cực kỳ hẹp, và cái giá là đôi khi người dùng chân chính bị từ chối oan. Anh em làm bảo mật thấy rào kiểu này hợp lý hay sẽ cản đường người làm phòng thủ? Comment cho Cenix nha.

*Nguồn tham khảo: [TechCrunch](https://techcrunch.com/2026/12/27/google-says-its-adding-guardrails-to-prevent-gemini-from-weakening-cryptography/)*
