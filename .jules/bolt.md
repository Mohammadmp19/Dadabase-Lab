## 2024-05-22 - Nested Loops in Comment System
**Learning:** The comment system uses an O(N^2) nested loop to pair comments with their replies, which is inefficient for large datasets.
**Action:** Replace nested loops with an O(N) associative array (hash map) approach to group replies by their parent ID in a single pass.

## 2024-05-22 - Missing Database Indexes
**Learning:** The `room` table's `status` column and `comments` table's `reply_of` column are frequently used in WHERE clauses but likely lack indexes, causing full table scans.
**Action:** Always check for missing indexes on columns used for filtering. (Note: Can't implement easily in this environment without CLI/Migrations).
