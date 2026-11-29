# Architecture
Core PHP and PDO suit the preconfigured lab; MySQL transactions and foreign keys maintain consistency; custom CSS and vanilla JS avoid build tools.
```mermaid
flowchart LR
 V[Visitor browser] --> P[PHP upload and consent]
 P --> D[(MySQL)]
 T[TV browser] --> F[PHP feed and image endpoint]
 F --> D
 A[Owner] --> M[PHP admin]
 M --> D
```
Visitors 1:N photos 1:N queue entries. Cookie digest is unique. A singleton queue_lock row serializes upload transactions to preserve commit order. Images stored as BLOBs, served with validated MIME. CSRF tokens protect mutations; prepared statements and HTML escaping protect queries and rendering.
