# kampus-etkinlik
Üniversite Etkinlik Yönetim Sistemi – YBS 471 dönem projesi. Scrum metodolojisi ile proje yönetimi ve dokümantasyon çalışması.
# Kampüs Etkinlik – Üniversite Etkinlik Yönetim Sistemi

## Proje Hakkında

Kampüs Etkinlik, üniversite bünyesinde gerçekleştirilen etkinliklerin tek bir platform üzerinden duyurulmasını, yönetilmesini, onaylanmasını ve katılımcı kayıtlarının takip edilmesini amaçlayan bir üniversite etkinlik yönetim sistemi projesidir.

Proje kapsamında öğrencilerin etkinlikleri keşfetmesi, etkinliklere kayıt olması, QR kod ile katılımının doğrulanması ve katılım belgelerine erişmesi hedeflenmektedir.

## Proje Bilgileri

- **Proje:** Üniversite Etkinlik Yönetim Sistemi
- **Proje adı:** Kampüs Etkinlik
- **Ders:** YBS 471
- **Yöntem:** Scrum
- **Proje Yönetim Aracı:** Jira
- **Kod Deposu:** GitHub
- **Sprint Sayısı:** 4
- **Takım:** 404 NOT FOUND ERROR

## Proje Hedefleri

- Etkinlik oluşturma ve onay süreçlerini yönetmek.
- Öğrencilerin etkinlikleri listelemesini ve keşfetmesini sağlamak.
- Etkinlik kayıt ve iptal işlemlerini takip etmek.
- Kontenjan yönetimini sağlamak.
- QR kod ile katılım doğrulaması yapmak.
- Katılım raporları ve sertifikaları oluşturmak.

## Ekip Üyeleri ve Görevleri

| Ekip Üyesi | Sprint 1–2 | Sprint 3–4 | Ek Sorumluluk |
|---|---|---|---|
| Adem | Geliştirici | Product Owner | GitHub ve proje koordinasyonu |
| Dilşah | Product Owner | Geliştirici | Backlog ve kabul kriterleri |
| Hasan Nail | Scrum Master | Geliştirici | Jira ve toplantı kayıtları |
| Büşra | Geliştirici | Scrum Master | Test, QA ve risk kayıtları |

## Sprint Planı

| Sprint | Tarih | Sprint Hedefi |
|---|---|---|
| Sprint 1 | 18.11.2026 – 24.11.2026 | Kullanıcı girişi, roller ve etkinlik oluşturma |
| Sprint 2 | 25.11.2026 – 01.12.2026 | Onay akışı, etkinlik listeleme ve kayıt |
| Sprint 3 | 02.12.2026 – 08.12.2026 | QR bilet, yoklama ve etkinlik düzenleme |
| Sprint 4 | 09.12.2026 – 15.12.2026 | Raporlama, sertifika ve filtreleme |

## Kullanılan Araçlar

- Jira – Proje ve Sprint yönetimi
- GitHub – Sürüm ve görev takibi
- Markdown – Proje dokümantasyonu

## Depo Yapısı

```text
kampus-etkinlik/
│
├── README.md
├── docs/
│   ├── sprint-1/
│   ├── sprint-2/
│   ├── sprint-3/
│   ├── sprint-4/
│   ├── risk-register.md
│   └── final-rapor/
│
├── design/
└── src/
```

## Çalışma Süreci

Proje, Scrum metodolojisine uygun olarak dört Sprint üzerinden planlanmıştır. Her Sprint için hedefler belirlenmiş, görevler Jira üzerinden takip edilmiş ve ekip sorumlulukları tanımlanmıştır.

## Jira Proje Bağlantısı

Jira: 

## Akademik Not

Bu çalışma YBS 471 dersi kapsamında yürütülen dönem projesidir. Proje planı ve dokümantasyonu ekip tarafından değerlendirilmiş ve güncellenmiştir.
- Kayıt kontenjanı 0 olunca buton kapanır (US-11 / BUG-01).
- Geçmiş tarihli etkinlik oluşturulamaz ve red durumunda bildirim gönderilir (US-04, US-06, BUG-02, BUG-04)
