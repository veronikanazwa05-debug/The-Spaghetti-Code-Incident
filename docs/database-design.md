# Desain Database Garuda-Hub (Laravel)

## ERD

```mermaid
erDiagram
    USERS ||--o{ PROJECTS : "memasang (client_id)"
    USERS ||--o{ BIDS : "mengajukan (developer_id)"
    PROJECTS ||--o{ BIDS : "menerima"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "client, developer, admin"
        timestamp created_at
        timestamp updated_at
    }
    PROJECTS {
        bigint id PK
        bigint client_id FK
        string title
        text description
        string category
        bigint budget_min
        bigint budget_max
        date bid_deadline
        enum status "open, closed"
        timestamp created_at
        timestamp updated_at
    }
    BIDS {
        bigint id PK
        bigint project_id FK
        bigint developer_id FK
        bigint price
        int duration_days
        text proposal
        enum status "pending, accepted, rejected"
        timestamp created_at
        timestamp updated_at
    }
```

## Relasi

- Satu **user** (role `client`) memiliki banyak **projects**. Hapus user maka proyeknya ikut terhapus (cascade).
- Satu **user** (role `developer`) memiliki banyak **bids**.
- Satu **project** memiliki banyak **bids**.
- Pasangan (`project_id`, `developer_id`) bersifat unik: satu developer hanya boleh menawar sekali per proyek.

## Perbaikan dari skema legacy

| Masalah di legacy | Perbaikan |
|---|---|
| `is_winner` boleh 1 di banyak penawaran pada satu proyek | Diganti `bids.status`; pemilihan pemenang dilakukan dalam satu transaksi |
| Proyek `ditutup` tidak mencatat pemenang | Pemenang = bid dengan status `accepted` (tanpa FK melingkar) |
| Nama kolom campur Indonesia, tanpa `updated_at` | Nama kolom Inggris + `timestamps()` |
| Primary/foreign key `INT` | `unsignedBigInteger` standar Laravel |
| Peran `klien` | `client` |

## Aturan yang dijaga di level aplikasi

- Developer tidak boleh menawar proyek miliknya sendiri (Policy).
- Penawaran hanya boleh diajukan saat proyek `open` dan sebelum `bid_deadline`.
- Hanya pemilik proyek yang dapat memilih pemenang; saat dipilih, bid lain menjadi `rejected` dan proyek menjadi `closed`.
