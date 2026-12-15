
# Sprint 3 - Planning

## 1. Sprint Bilgileri

- Proje: Kampüs Etkinlik Yönetim Sistemi
- Takım: 404 NOT FOUND ERROR
- Sprint: 3
- Tarih: 02.12.2026 - 08.12.2026
- Süre: 5 iş günü
- Product Owner: Adem
- Scrum Master: Büşra
- Planlanan İş Yükü: 18 SP

## 2. Sprint Hedefi

Öğrencilerin kayıt oldukları etkinlikler için kişiye özel QR bilet alabilmesi, organizatörlerin QR kod okutarak yoklama yapabilmesi ve etkinlik bilgilerinin düzenlenip iptal edilebilmesi hedeflenmektedir.

Bu Sprint'te ayrıca Product Owner ve Scrum Master rol rotasyonu tamamlanacak, konfigürasyon yönetimi süreçleri takip edilecektir.

## 3. Sprint Backlog

| Story | Açıklama | SP | Sorumlu |
|---|---|---:|---|
| US-05 | Etkinliği düzenleme veya iptal etme | 5 | Dilşah |
| US-16 | Kişiye özel QR bilet alma | 5 | Hasan Nail |
| US-17 | QR ile yoklama alma | 8 | Büşra |
| **Toplam** | | **18 SP** | |

## 4. Ekip Kapasitesi

- Ekip üyesi: 4 kişi
- Kişi başı haftalık süre: 5 saat
- Toplam kapasite: 20 saat
- Odak faktörü: %70
- Net kullanılabilir süre: 14 saat

Planlanan iş yükü 18 SP'dir. Gerçekleşen velocity, Sprint sonunda Definition of Done koşullarını karşılayan Story Point toplamına göre hesaplanacaktır.

## 5. Görev ve Sorumluluklar

- Adem: Product Owner, backlog önceliklendirme, kabul kriterleri ve GitHub depo takibi.
- Büşra: Scrum Master, günlük toplantılar, engel takibi, test/QA ve risk kaydı.
- Dilşah: US-05 etkinlik düzenleme ve iptal süreci.
- Hasan Nail: US-16 kişiye özel QR bilet süreci ve Jira kayıt takibi.

## 6. Kabul Kriterleri

### US-05 - Etkinlik Düzenleme ve İptal
- Tarih veya yer değişikliğinde kayıtlı katılımcılara bildirim gönderilmelidir.
- İptal edilen etkinlik listede "İptal" etiketiyle görünmelidir.

### US-16 - Kişiye Özel QR Bilet
- Her kayıt için benzersiz QR oluşturulmalıdır.
- İptal edilen kaydın QR kodu geçersiz olmalıdır.

### US-17 - QR ile Yoklama
- Geçerli QR okutulduğunda yeşil onay gösterilmelidir.
- Aynı QR ikinci kez okutulursa uyarı verilmelidir.
- Yoklama saati kaydedilmelidir.

## 7. Riskler ve Bağımlılıklar

- QR kodun benzersiz oluşturulması ve kayıtla eşleştirilmesi gereklidir.
- İptal edilen kayıtların QR kodları geçersiz hâle getirilmelidir.
- Aynı QR kodun tekrar okutulması durumunda çift yoklama oluşmamalıdır.
- Etkinlik iptal ve düzenleme işlemlerinde katılımcı bildirimleri kontrol edilmelidir.
- Test senaryoları kabul kriterlerine göre hazırlanmalıdır.

## 8. Konfigürasyon Yönetimi

- GitHub üzerinde main ve develop dalları korunacaktır.
- Her görev için ilgili feature dalı kullanılacaktır.
- Değişiklikler Pull Request üzerinden incelenecektir.
- PR onayı olmadan ana dallara birleştirme yapılmayacaktır.
- Doküman ve proje çıktılarının sürüm takibi GitHub üzerinden yürütülecektir.

## 9. Sprint Başarı Ölçütleri

- Üç Story'nin kabul kriterlerinin değerlendirilmesi.
- Planlanan 18 SP ile gerçekleşen velocity'nin karşılaştırılması.
- QR bilet ve yoklama senaryolarının test edilmesi.
- Etkinlik düzenleme ve iptal akışının kontrol edilmesi.
- GitHub PR incelemelerinin tamamlanması.
- Sprint Review ve Retrospective dokümanlarının hazırlanması.

