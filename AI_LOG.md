# AI interaction log
This is a starter record of actual interactions and build review, not a claim of student testing. Add your own observations and exact prompts from subsequent tests.

1. User supplied assignment requirements. AI proposed a full-stack JavaScript architecture. User clarified PHP was mandatory; stack changed to Core PHP/MySQL.
2. User explained lab lacks XAMPP but provides phpMyAdmin and Ubuntu document root. AI revised setup to portable PHP with configurable database credentials. Exact lab server remains unverified.
3. User requested professional, model-independent prompts, unique UI and strong backend. AI proposed editorial Revisit and a separate rewards visual identity.
4. User requested both complete projects for same-day submission on Windows/XAMPP. AI generated source, schema, docs and incremental commits.
5. Build review: AI error handler called db() again while handling database errors, potentially masking the original exception if connection failed. Detected by source inspection; fixed by guarding rollback with try/catch. Runtime database test pending.
6. Build review: initial queue logic inserted new images twice because replay selected all photos. Detected by inspecting INSERT statements; changed replay to select only older IDs. A further review identified out-of-order commits could cause a polling cursor to skip rows; added singleton row lock to serialize upload writers. Integration tests pending.

## Next prompt to use during testing
Act as a PHP security and QA reviewer. Review this repository against the assignment. Identify reproducible failures, give exact reproduction steps, propose minimal patches, and distinguish verified results from hypotheses. Do not claim tests passed without evidence.
