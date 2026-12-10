---
title: "Thỏa thuận kín của Nvidia với Bắc Kinh lộ diện — và có thể đã giúp DeepSeek đuổi kịp"
slug: nvidia-thoa-thuan-mellanox-trung-quoc-deepseek
category: cong-nghe
date: 2026-12-09
author: Cenix
excerpt: "Để mua Mellanox năm 2019, Nvidia chấp nhận điều khoản không công khai với cơ quan Trung Quốc. Giờ công nghệ mạng ấy xuất hiện trong báo cáo huấn luyện của DeepSeek."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/12/07/nvidias-secret-deal-with-beijing-regulators-helped-chinese-ai-labs-catch-up/"
featured: false
---

Chuỗi ngày khó khăn của Nvidia chưa dừng lại. Bị các nhà lập pháp chất vấn tuần trước, CEO Jensen Huang nói thỏa thuận với chính phủ Trung Quốc là "một thỏa thuận không công khai", chứ không phải bí mật. Giờ chính thỏa thuận này đang bị soi vì khả năng vi phạm kiểm soát xuất khẩu.

## Chuyện bắt đầu từ Mellanox

Năm 2019, Nvidia muốn mua Mellanox, hãng Israel làm thiết bị mạng InfiniBand, với giá **6,9 tỷ USD**. Cơ quan chống độc quyền Trung Quốc chỉ duyệt khi có các điều khoản không công khai, đảm bảo doanh nghiệp Trung Quốc vẫn tiếp cận được công nghệ này. Một điều khoản còn ghi công nghệ cốt lõi của Mellanox sẽ không bị chuyển sang Mỹ.

Người phát ngôn Nvidia Chris Martin nói thương vụ giúp công ty đẩy nhanh công nghệ mới cho khách hàng Mỹ, và việc duy trì lộ trình Mellanox cùng văn phòng ở Israel "là kế hoạch từ đầu và có lợi cho nước Mỹ".

## Dấu vết trong DeepSeek V3

DeepSeek cho biết đã dùng công nghệ này để huấn luyện **V3** năm 2024, model mà Andrej Karpathy gọi là "LLM tầm tuyến đầu được huấn luyện với ngân sách như đùa", chi phí chỉ dưới **6 triệu USD**. DeepSeek dùng chip H800, phiên bản H100 được phép xuất khẩu nhưng có đường truyền giữa các GPU chậm hơn (H800 sau đó cũng bị cấm xuất sang Trung Quốc năm 2023). Báo cáo của DeepSeek ghi mỗi node có **8 card mạng InfiniBand CX7 400G** để bù phần băng thông bị thiếu. TechCrunch cho rằng điều này gợi ý công nghệ Mellanox không bị hạn chế đã giúp các phòng lab Trung Quốc đi vòng qua lệnh cấm bán chip. CBS News là nơi đầu tiên đưa tin về mối liên hệ này.

Đó chưa phải lỗ hổng duy nhất: tới tháng trước, các phòng lab Trung Quốc vẫn thuê được chip Mỹ từ xa qua trung tâm dữ liệu ở Đông Nam Á, đặc biệt là Malaysia.

Cenix thấy câu chuyện này cho thấy kiểm soát xuất khẩu chip khó hơn nhiều so với việc chặn một con chip. Anh em nghĩ sao: lệnh cấm còn tác dụng không, hay chỉ làm chậm được một nhịp? Bình luận bên dưới nhé.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/12/07/nvidias-secret-deal-with-beijing-regulators-helped-chinese-ai-labs-catch-up/)*
