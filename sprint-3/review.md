
# Sprint 3 - Sprint Review

## 1. Sprint Bilgileri

- Proje: Kampüs Etkinlik Yönetim Sistemi
- Takım: 404 NOT FOUND ERROR
- Sprint: 3
- Tarih: 02.12.2026 - 08.12.2026
- Product Owner: Adem
- Scrum Master: Büşra
- Planlanan İş Yükü: 18 SP

## 2. Sprint Hedefi

Sprint 3'ün hedefi; etkinlik düzenleme ve iptal işlemlerinin yönetilmesi, öğrencilere kişiye özel QR bilet sağlanması ve organizatörlerin QR kod üzerinden yoklama alabilmesidir.

Ayrıca PO/SM rol rotasyonu ve konfigürasyon yönetimi süreçleri yürütülmüştür.

**Sprint hedefinin gerçekleşme durumu:** Jira Sprint Report ve ekip değerlendirmesiyle belirlenecektir.

## 3. Story Değerlendirmesi

| Story | Açıklama | Planlanan SP | Durum |
|---|---|---:|---|
| US-05 | Etkinlik düzenleme ve iptal | 5 | Jira'dan kontrol edilecek |
| US-16 | Kişiye özel QR bilet | 5 | Jira'dan kontrol edilecek |
| US-17 | QR ile yoklama | 8 | Jira'dan kontrol edilecek |
| **Toplam** | | **18 SP** | |

Gerçekleşen velocity yalnızca Definition of Done koşullarını karşılayan Story'lerin toplam SP değeri üzerinden hesaplanacaktır.

## 4. Tamamlanmayan İşler

Tamamlanmayan story'ler Jira üzerinden belirlenecek ve nedenleriyle birlikte Product Backlog'a aktarılacaktır.

Olası nedenler:
- Kabul kriterlerinin karşılanmaması.
- QR doğrulama testlerinin başarısız olması.
- Çift okutma kontrolünde hata bulunması.
- PR incelemesinin tamamlanmaması.
- Etkinlik iptal bildirimlerinin doğrulanamaması.

## 5. Demo ve Gösterim Notları

Sprint Review sırasında aşağıdaki süreçler değerlendirilecektir:

- Etkinlik tarih ve yer bilgilerinin düzenlenmesi.
- Etkinlik iptal işlemi ve iptal etiketinin gösterilmesi.
- Kayıt sonrası kişiye özel QR bilet oluşturulması.
- Geçerli QR okutulduğunda yeşil onay gösterilmesi.
- Aynı QR ikinci kez okutulduğunda uyarı verilmesi.
- Yoklama saatinin kaydedilmesi.

## 6. Kalite Güvence ve Test Değerlendirmesi

| Test | Beklenen Sonuç |
|---|---|
| Etkinlik tarihi değişikliği | Kayıtlı katılımcılara bildirim gönderilmesi |
| Etkinlik iptali | Etkinliğin "İptal" etiketiyle gösterilmesi |
| Benzersiz QR oluşturma | Her kayıt için farklı QR üretilmesi |
| İptal edilen kayıt | QR kodun geçersiz olması |
| İlk QR okutma | Geçerli katılım onayı gösterilmesi |
| Aynı QR'ın tekrar okutulması | İkinci yoklamanın engellenmesi ve uyarı gösterilmesi |
| Yoklama saati | Katılım zamanının kaydedilmesi |

Testlerin gerçek sonuçları QA kayıtları üzerinden eklenecektir.

## 7. Bug Takibi

Sprint 3 kapsamında özellikle aşağıdaki hata senaryosu kontrol edilmelidir:

- BUG-03 / US-17: Aynı QR iki kez okutulunca çift yoklama oluşması.
- Öncelik: Highest.

Bug'ın güncel durumu, çözüm PR'ı ve test sonucu Jira/GitHub kayıtlarından doğrulanacaktır.

## 8. Rol Rotasyonu ve Konfigürasyon Yönetimi

Sprint 3 başında rol değişimi gerçekleştirilmiştir:

- Product Owner: Dilşah → Adem
- Scrum Master: Hasan Nail → Büşra

Konfigürasyon yönetimi kapsamında GitHub branch yapısı, PR incelemeleri ve doküman sürüm takibi değerlendirilmiştir.

## 9. Sprint Metrikleri

- Planlanan Story Point: 18 SP
- Tamamlanan Story Point: Jira Sprint Report üzerinden girilecek.
- Gerçekleşen Velocity: Tamamlanan SP toplamı.
- Açılan Bug sayısı: Jira üzerinden kontrol edilecek.
- Kapatılan Bug sayısı: Jira üzerinden kontrol edilecek.
- Açık kritik Bug sayısı: Jira üzerinden kontrol edilecek.
- PR sayısı: GitHub üzerinden kontrol edilecek.

## 10. Paydaş Geri Bildirimleri

Product Owner ve ekip değerlendirmesinde QR doğrulama, tekrar okutma güvenliği, etkinlik iptali ve katılımcı bildirimleri ele alınacaktır.

Gerçek toplantıda alınan geri bildirimler ve backlog üzerindeki etkileri buraya eklenecektir.

## 11. Ekler

- Jira Sprint Board ekran görüntüsü
- Jira Sprint Report ekran görüntüsü
- Jira Burndown Chart ekran görüntüsü
- GitHub Pull Request bağlantıları
- QR test senaryoları ve sonuçları

## 12. Genel Değerlendirme

Sprint 3, sistemin katılım doğrulama süreçlerine odaklanmıştır. Kişiye özel QR bilet ve QR ile yoklama süreçleri, etkinlik düzenleme ve iptal işlemleriyle birlikte değerlendirilmiştir.

Sprint başarısı, tamamlanan Story Point değerleri, kabul kriterleri ve test sonuçları doğrultusunda belirlenecektir.

