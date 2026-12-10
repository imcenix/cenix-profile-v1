---
title: "Cohere ra Transcribe 2 và bản Nano chạy ngay trên máy cá nhân — model chép lời mã nguồn mở đứng đầu bảng xếp hạng"
slug: cohere-transcribe-2-ban-nano
category: ai
date: 2026-12-08
author: Cenix
excerpt: "Bản nâng cấp Transcribe 2 giảm tỷ lệ lỗi, thêm timestamp từng chữ và tự nhận diện ngôn ngữ. Còn bản Nano 450 triệu tham số thì gọn tới mức chạy được trên thiết bị người dùng."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/07/cohere-updates-its-open-source-transcription-model-launches-a-nano-version/"
featured: false
---

Anh em nào hay dùng app đọc chính tả hay chép lời cuộc họp sẽ thích tin này. Công ty AI Canada Cohere vừa ra **Transcribe 2**, bản nâng cấp model chép lời mã nguồn mở của họ, kèm một phiên bản **Nano** cho thiết bị cá nhân.

## Nhỏ mà có võ

Transcribe 2 vẫn giữ kích thước **2 tỷ tham số**, nhưng tỷ lệ lỗi từ (word error rate) thấp hơn bản trước. Model có thêm timestamp cho từng chữ, tự nhận diện ngôn ngữ, cùng hai chế độ: chép nguyên văn (verbatim) và bản "sạch" (clean). Chế độ clean rất hợp với các app đọc chính tả cho phép tự chọn model như Superwhisper, Handy hay TypeWhisper.

Bản Nano chỉ có **450 triệu tham số**, đủ gọn để chạy trên thiết bị của người dùng. Nghĩa là chép lời không cần gửi giọng nói lên cloud, vừa nhanh vừa riêng tư hơn.

Cohere cho biết Transcribe 2 là model mở xếp hạng cao nhất trên bảng OpenASR của Hugging Face, vượt cả các model đóng như ElevenLabs Scribe v3. Model cũng được huấn luyện để xử lý tiếng ồn nền, giọng nói từ xa và tiếng vang.

## Cuộc đua chép lời đang nóng

Model chép lời đầu tiên của Cohere ra mắt hồi **tháng 3** với **14 ngôn ngữ**, sau đó có thêm bản tiếng Ả Rập vào **tháng 7**. Đối thủ cũng không đứng yên: Nvidia có Nemotron Transcribe 3.5 hỗ trợ **40 ngôn ngữ** từ tháng 10, còn Google đưa các model Gemma chạy trên thiết bị vào app AI Edge Gallery hồi tháng 11.

Cenix thấy model chép lời chạy offline là mảnh ghép rất đáng giá cho app ghi chú và trợ lý cá nhân. Anh em đang dùng công cụ chép lời nào, và có muốn chuyển sang model chạy hoàn toàn trên máy không? Comment chia sẻ nhé.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/12/07/cohere-updates-its-open-source-transcription-model-launches-a-nano-version/)*
