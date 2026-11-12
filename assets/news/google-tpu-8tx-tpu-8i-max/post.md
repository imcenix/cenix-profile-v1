---
title: "Google ra thêm hai chip TPU 8tx và TPU 8i Max — một cái làm cùng AMD, một cái nhân đôi bộ nhớ"
slug: google-tpu-8tx-tpu-8i-max
category: cong-nghe
date: 2026-11-12
author: Cenix
excerpt: "Huấn luyện model trên dữ liệu mật mà không phải di chuyển dữ liệu, và gộp hai chip inference vào một. Google tiếp tục nới khoảng cách với Nvidia."
cover: cover.jpg
source_name: "TechCrunch"
source_url: "https://techcrunch.com/2026/11/10/google-broadens-its-ai-hardware-portfolio-with-two-new-specialized-chips/"
featured: false
---

Big tech tự làm chip AI đã thành chuyện thường, nhưng Google vẫn đang chạy nhanh hơn nhiều người. Hãng vừa công bố hai biến thể mới của dòng TPU tự phát triển: **TPU 8tx** và **TPU 8i Max**, đều thuộc thế hệ thứ tám ra mắt hồi tháng 4.

## TPU 8tx: bảo mật nằm ngay trong phần cứng

TPU 8tx được thiết kế cùng **AMD**, dựa trên chip TPU 8t, nhắm vào việc huấn luyện và chạy model AI một cách bảo mật (confidential). Google mô tả chip này "đưa bảo mật trực tiếp vào tầng phần cứng". Nó có mạng inference riêng, cho phép chạy suy luận song song với huấn luyện — tức có thể distill và train model nhỏ ngay khi đang chạy. Ứng dụng thực tế: doanh nghiệp train model trên dữ liệu độc quyền mà không cần chuyển dữ liệu qua lại giữa các thiết bị.

## TPU 8i Max: hai trong một

TPU 8i Max gộp hai chip TPU 8i chuyên inference vào một package, **nhân đôi** dung lượng bộ nhớ, sức xử lý và băng thông. Model nhờ đó xử lý được lượng thông tin lớn hơn trong mỗi truy vấn.

Bối cảnh: các hyperscaler như Microsoft, Amazon và các AI lab như OpenAI, Anthropic đều đang tự làm chip để bớt phụ thuộc Nvidia. Tin này lại đến đúng lúc Nvidia đang chao đảo vì scandal của CEO Jensen Huang.

Anh em nghĩ trong 2–3 năm tới, chip tự làm của các ông lớn có đủ sức làm lung lay vị thế của Nvidia không? Comment cho Cenix biết nhé.

*Nguồn: [TechCrunch](https://techcrunch.com/2026/11/10/google-broadens-its-ai-hardware-portfolio-with-two-new-specialized-chips/)*
