# Database ERD - SekolahKita

```mermaid
erDiagram
    users ||--o{ students : "has one profile (if student/parent)"
    users ||--o{ favorites : "has many"
    users {
        bigint id PK
        string name
        string email
        string password
        enum role "admin, parent, student"
        string phone
    }

    students ||--o{ recommendations : "requests"
    students }|--|| locations : "prefers location"
    students {
        bigint id PK
        bigint user_id FK
        string full_name
        string gender
        date birth_date
        string current_level
        decimal average_score
        string interest
        string preferred_level
        bigint preferred_location_id FK
        decimal budget_min
        decimal budget_max
    }

    schools }|--|| school_levels : "has level"
    schools }|--|| accreditations : "has accreditation"
    schools }|--|| locations : "located in"
    schools ||--o{ school_facilities : "offers"
    schools ||--o{ school_majors : "offers"
    schools ||--o{ recommendation_results : "appears in"
    schools ||--o{ favorites : "is favored"
    schools {
        bigint id PK
        string name
        bigint level_id FK
        bigint accreditation_id FK
        bigint location_id FK
        text address
        text description
        decimal tuition_fee_min
        decimal tuition_fee_max
        decimal rating
        decimal latitude
        decimal longitude
        string website
        boolean is_active
    }

    recommendations ||--o{ recommendation_results : "generates"
    recommendations }|--o| locations : "prefers location"
    recommendations {
        bigint id PK
        bigint student_id FK
        string preferred_level
        bigint preferred_location_id FK
        decimal min_budget
        decimal max_budget
        string interest
    }

    recommendation_results {
        bigint id PK
        bigint recommendation_id FK
        bigint school_id FK
        decimal score
        integer rank_order
    }

    favorites {
        bigint id PK
        bigint user_id FK
        bigint school_id FK
    }

    school_facilities }|--|| facilities : "maps to"
    school_facilities {
        bigint id PK
        bigint school_id FK
        bigint facility_id FK
    }

    school_majors }|--|| majors : "maps to"
    school_majors {
        bigint id PK
        bigint school_id FK
        bigint major_id FK
    }

    locations {
        bigint id PK
        string province
        string city
        string district
        string postal_code
    }

    accreditations {
        bigint id PK
        string grade
        text description
    }

    school_levels {
        bigint id PK
        string name
    }

    facilities {
        bigint id PK
        string name
    }

    majors {
        bigint id PK
        string name
        string level_applicable
    }
```
