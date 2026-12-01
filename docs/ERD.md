# Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ cars : "sells (seller_id)"
    users ||--o{ reports : "files (reported_by)"
    cars  ||--o{ enquiries : "receives (car_id)"
    cars  ||--o{ reports : "is reported in (car_id)"

    users {
        int user_id PK
        varchar username UK
        varchar email UK
        varchar password_hash
        enum role
        timestamp created_at
    }
    cars {
        int car_id PK
        int seller_id FK
        varchar make
        varchar model
        smallint year
        decimal price
        int mileage
        enum status
        text description
        varchar image
    }
    enquiries {
        int enquiry_id PK
        int car_id FK
        varchar buyer_name
        varchar buyer_phone
        text message
        enum status
        timestamp created_at
    }
    reports {
        int report_id PK
        int car_id FK
        int reported_by FK
        varchar reason
        enum status
        timestamp created_at
    }
```

## Normalisation (3NF)

- **1NF**: every column holds one atomic value; every table has a primary key.
- **2NF**: all primary keys are single-column surrogate keys, so no partial dependencies exist.
- **3NF**: non-key attributes depend only on their table's key.
  - Seller details live only in `users` and `cars` points to them through `seller_id`.
  - Car details are never copied into `enquiries` or `reports`; they are reached through `car_id`.
  - Buyer contact details in `enquiries` describe that enquiry (buyers do not need an account), so they depend on `enquiry_id`.
  - `UNIQUE (car_id, reported_by)` on `reports` stops duplicate reports by the same user.
- **Referential integrity**: all foreign keys use `ON DELETE CASCADE`, so deleting a seller or a car removes dependent rows cleanly.

## Extra columns beyond the assignment sheet

`users.role` already existed. I added `cars.description`, `cars.image`, `cars.created_at` and `enquiries.status` so the marketplace is usable (photos, handled/new enquiries). They do not break 3NF.
