# Database Entity-Relationship (ER) Diagram
## College Internship Management System

```mermaid
erDiagram
    USERS ||--o| STUDENTS : "has profile (1:1)"
    USERS ||--o| FACULTY : "has profile (1:1)"
    COMPANIES ||--o{ INTERNSHIPS : "posts (1:N)"
    FACULTY ||--o{ INTERNSHIPS : "manages (1:N)"
    STUDENTS ||--o{ APPLICATIONS : "submits (1:N)"
    INTERNSHIPS ||--o{ APPLICATIONS : "receives (1:N)"
    APPLICATIONS ||--o{ INTERVIEWS : "scheduled for (1:N)"
    APPLICATIONS ||--o{ EVALUATIONS : "assessed by (1:N)"
    APPLICATIONS ||--o{ FEEDBACK : "generates (1:N)"
    STUDENTS ||--o{ FEEDBACK : "provides (1:N)"
    COMPANIES ||--o{ FEEDBACK : "receives (1:N)"

    USERS {
        int user_id PK
        string email UK
        string password
        enum role
        enum status
        timestamp created_at
    }

    STUDENTS {
        int student_id PK
        int user_id FK
        string name
        string email UK
        string phone
        string department
        decimal gpa
        string resume
        enum status
        timestamp created_at
    }

    FACULTY {
        int faculty_id PK
        int user_id FK
        string name
        string department
        string phone
        string email UK
        enum status
        timestamp created_at
    }

    COMPANIES {
        int company_id PK
        string name
        string registration_number UK
        string location
        string contact_person
        string contact_email
        string contact_phone
        enum status
        timestamp created_at
    }

    INTERNSHIPS {
        int internship_id PK
        int company_id FK
        int faculty_id FK
        string title
        text description
        string domain
        int duration_weeks
        decimal stipend
        string location
        date start_date
        date end_date
        date application_deadline
        enum status
        timestamp created_at
    }

    APPLICATIONS {
        int application_id PK
        int student_id FK
        int internship_id FK
        string resume
        text cover_letter
        text qualifications
        enum status
        timestamp applied_at
        timestamp updated_at
    }

    INTERVIEWS {
        int interview_id PK
        int application_id FK
        date interview_date
        time interview_time
        string interviewer
        string result
        text comments
        enum status
        timestamp created_at
    }

    EVALUATIONS {
        int evaluation_id PK
        int application_id FK
        int technical_skills
        int soft_skills
        int punctuality
        int teamwork
        int learning_ability
        int overall_rating
        text comments
        timestamp created_at
    }

    FEEDBACK {
        int feedback_id PK
        int application_id FK
        int student_id FK
        int company_id FK
        enum feedback_type
        int rating
        text comments
        timestamp created_at
    }
```
