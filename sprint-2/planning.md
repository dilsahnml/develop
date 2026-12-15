
# Sprint 2 - Planning

## 1. Sprint Bilgileri

- Proje: Kampüs Etkinlik Yönetim Sistemi
- Takım: 404 NOT FOUND ERROR
- Sprint: 2
- Tarih: 25.11.2026 - 01.12.2026
- Süre: 5 iş günü
- Product Owner: Dilşah
- Scrum Master: Hasan Nail
- Planlanan İş Yükü: 18 Story Point

## 2. Sprint Hedefi

Etkinliklerin onay ve reddedilme süreçlerinin yönetilmesi, onaylanan etkinliklerin öğrenciler tarafından listelenebilmesi ve öğrencilerin etkinliklere kayıt/iptal işlemlerini gerçekleştirebilmesi hedeflenmektedir.

Bu Sprint ile birlikte kalite güvence (QA) ve hata takip süreci de resmî olarak başlatılacaktır.

## 3. Sprint Backlog

| Story | Açıklama | SP | Sorumlu |
|---|---|---:|---|
| US-08 | Salon ve kategori tanımlama | 3 | Hasan Nail |
| US-06 | Etkinlik başvurularını onaylama/reddetme | 5 | Büşra |
| US-09 | Etkinlikleri liste ve takvimde görüntüleme | 5 | Adem |
| US-11 | Etkinliğe kayıt olma | 3 | Hasan Nail |
| US-12 | Etkinlik kaydını iptal etme | 2 | Büşra |
| **Toplam** | | **18 SP** | |

## 4. Ekip Kapasitesi

- Ekip üyesi: 4 kişi
- Kişi başı haftalık süre: 5 saat
- Toplam kapasite: 20 saat
- Odak faktörü: %70
- Net kullanılabilir süre: 14 saat

Sprint 2 için planlanan iş yükü 18 SP'dir. Story Point değerleri başlangıç tahminleridir ve Sprint sonunda yalnızca Definition of Done koşullarını karşılayan işler gerçekleşen velocity hesabına dahil edilecektir.

## 5. Görev ve Sorumluluklar

- Dilşah: Product Owner, backlog önceliklendirme ve kabul kriterlerinin kontrolü.
- Hasan Nail: Scrum Master, Jira takibi ve günlük toplantı kayıtları.
- Adem: US-09 sorumluluğu, GitHub depo ve PR takibi.
- Büşra: US-06 ve US-12 sorumluluğu, test ve kalite güvence takibi.

## 6. Kabul Kriterleri

- US-08: Salon kapasitesi girilebilmeli; kullanımda olan salon kaydı silinmek yerine pasife alınmalıdır.
- US-06: Bekleyen başvurular listelenmeli; ret gerekçesi zorunlu olmalı ve sonuç organizatöre bildirilmelidir.
- US-09: Yalnızca onaylı etkinlikler gösterilmeli; liste ve aylık takvim arasında geçiş yapılabilmeli; kalan kontenjan görüntülenmelidir.
- US-11: Aynı etkinliğe ikinci kayıt engellenmeli; kontenjan bir azalmalı ve onay e-postası gönderilmelidir.
- US-12: Etkinliğe iki saat kalana kadar iptal yapılabilmeli; iptal sonrası kontenjan bir artmalıdır.

## 7. Riskler ve Bağımlılıklar

- Onay sürecindeki gecikmeler etkinliklerin listelenmesini etkileyebilir.
- Kayıt ve iptal işlemleri kontenjan bilgisinin doğru güncellenmesine bağlıdır.
- Aynı etkinliğe tekrar kayıt yapılması ve kontenjanın sıfır olması gibi durumlar test edilmelidir.
- Mobil takvim görünümü de kalite kontrol kapsamında incelenecektir.

## 8. Kalite Güvence Planı

Sprint 2 itibarıyla her kabul kriteri için test senaryosu hazırlanacaktır.

- Test sonuçları Jira üzerinden takip edilecektir.
- Tespit edilen hatalar Bug kaydı olarak açılacaktır.
- Her Pull Request en az bir ekip üyesi tarafından incelenecektir.
- Kritik hatalar önceliklerine göre ele alınacaktır.
- Definition of Done koşullarını karşılamayan işler tamamlanmış sayılmayacaktır.

## 9. Sprint Başarı Ölçütleri

- Beş Story'nin kabul kriterlerinin değerlendirilmesi.
- Planlanan 18 SP'nin gerçekleşen velocity ile karşılaştırılması.
- QA sürecinin başlatılması ve hata kayıtlarının tutulması.
- GitHub PR incelemelerinin tamamlanması.
- Sprint Review ve Retrospective dokümanlarının hazırlanması.
