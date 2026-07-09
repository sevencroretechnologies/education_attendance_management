# 8. Module Dependency Diagram

Modules must be built in dependency order — a module depends on those above it in the tree.

## 8.1 Dependency Graph

```mermaid
graph TD
    AUTH[Auth / Users] --> IT[Institution Types]
    IT --> INST[Institutions]
    INST --> CAMP[Campuses]
    CAMP --> AY[Academic Years]
    CAMP --> DEPT[Departments]
    AY --> SEM[Semesters]
    DEPT --> SEM
    SEM --> SEC[Sections]
    SEM --> SUBJ[Subjects]
    DEPT --> SUBJ
    CAMP --> FAC[Faculty]
    SEC --> STU[Students]
    FAC --> ALLOC[Faculty Allocations]
    SUBJ --> ALLOC
    SEC --> ALLOC
    ALLOC --> ASESS[Attendance Sessions]
    ASESS --> ATT[Attendance]
    STU --> ATT
    ATT --> RPT[Reports / Analytics]
    ATT --> DASH[Dashboards]
```

## 8.2 Dependency Table

| Module | Depends On |
|--------|------------|
| Auth / Users | — (foundation) |
| Institution Types | Auth |
| Institutions | Institution Types |
| Campuses | Institutions |
| Academic Years | Campuses |
| Departments | Campuses |
| Semesters | Departments, Academic Years |
| Sections | Semesters |
| Subjects | Departments, Semesters |
| Faculty | Campuses, Users, Departments |
| Students | Sections, Users |
| Faculty Allocations | Faculty, Subjects, Sections, Academic Years |
| Attendance Sessions | Faculty Allocations |
| Attendance | Attendance Sessions, Students |
| Reports / Analytics | Attendance (+ all above) |
| Dashboards | All (aggregate reads) |

## 8.3 Shared / Cross-Cutting Modules (built first, used everywhere)
- **Core**: response envelope, exception handler, `QueryPipeline` (search/sort/filter/paginate),
  base Service/Controller/Resource, tenant scopes & traits.
- **Auth**: Sanctum setup, login/profile/password, role & tenant middleware.
- These have no domain dependencies and are prerequisites for every domain module.

## 8.4 Build Implication
The critical path is: **Core → Auth → Institution Types → Institutions → Campuses →
Academic (Years/Departments/Semesters/Sections/Subjects) → People (Faculty/Students) →
Allocations → Sessions → Attendance → Reports/Dashboards**. This drives the roadmap in [10](./10-development-roadmap.md).
