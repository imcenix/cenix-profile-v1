---
title: "Amazon ra Ergo, model open-weight đầu tiên tự làm — 1,1 nghìn tỷ tham số, chạy tới 2.200 token mỗi giây"
slug: amazon-ergo-model-open-weight-dau-tien
category: ai
date: 2026-12-03
author: Cenix
excerpt: "Không chỉ bán Claude và GPT trên cloud, Amazon giờ có model riêng cho doanh nghiệp tải về tự chạy. Điểm bán hàng: nhanh, rẻ theo từng tác vụ, và dữ liệu nằm yên trong nhà."
cover: cover.png
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/01/amazon-releases-its-first-open-weight-model-ergo-to-protect-enterprise-exhaust/"
featured: false
---

Mấy fen để ý nha, Amazon vừa ra **Ergo** — model AI open-weight đầu tiên do chính hãng tự phát triển. Ergo có **1,1 nghìn tỷ tham số**, được thiết kế cho các tác vụ dài hơi (long-horizon), tức đúng sân chơi của AI agent.

## Nhanh là điểm bán hàng chính

Doanh nghiệp có thể tải Ergo về chạy trên hạ tầng riêng, hoặc phục vụ qua **SGLang** và **vLLM** — dù TechCrunch nhận xét giai đoạn đầu chưa rõ việc này dễ tới đâu. Ergo được tối ưu cho chip và hệ thống của Amazon: chạy qua Bedrock trên chip **Trainium3**, model đạt **hơn 400 token output mỗi giây**. Bật "turbo mode" thì lên tới **2.200 token mỗi giây**, gấp khoảng năm lần, theo lời Ron Diamant, phó chủ tịch mảng chip của AWS.

Amazon định vị Ergo là lựa chọn nhanh hơn hoặc rẻ hơn tính theo từng tác vụ, so với các model suy luận độc quyền đang bán trên cloud của chính họ như Claude và GPT. Diamant kể kỹ sư Amazon vẫn dùng Claude trong một số trường hợp, còn Ergo dành cho chỗ nào thời gian và chi phí mỗi tác vụ quan trọng nhất. Hiện Ergo mạnh về code, doanh nghiệp có thể train thêm cho các việc khác.

## Bảo vệ "khí thải" dữ liệu

Amazon nói Ergo đáp ứng nhu cầu một model **sản xuất tại Mỹ** giúp doanh nghiệp giữ prompt và dữ liệu khỏi bị nhà làm model khai thác. Ergo mới phát triển khoảng **nửa năm**, sau khi Peter DeSantis được giao dẫn nhóm gộp AGI, chip và điện toán lượng tử. Đội chip và đội model còn phải sang văn phòng nhau **một ngày mỗi tuần**. Diamant thừa nhận họ phát hiện "hình dạng model chưa hợp với phần cứng".

Chưa có giá hay ngày phát hành chi tiết. Anh em nghĩ sao: ông chủ cloud tự ra model có làm khó cho chính các đối tác như Anthropic, OpenAI không? Để lại ý kiến bên dưới nha.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/12/01/amazon-releases-its-first-open-weight-model-ergo-to-protect-enterprise-exhaust/)*
