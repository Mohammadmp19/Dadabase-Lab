## 2024-05-24 - [Avoid Unnecessary Write Queries]
**Learning:** Found a pattern where an assignment in an if-condition (`if (cond=val)`) caused a state-changing DB query (UPDATE) to run on every page load, regardless of intent.
**Action:** Always check `!empty($_GET['id'])` or similar specific parameters before executing write operations on GET requests, even if the request method logic seems correct.
