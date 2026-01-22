## 2024-05-23 - Nested Loop Anti-Pattern in Comment Threading
**Learning:** The legacy comment system in `تمرین 8` used an O(N²) nested loop strategy to attach replies to comments, iterating the entire dataset for every single comment. This scales poorly with the number of comments.
**Action:** Replace such patterns with O(N) hash map lookups. First pass to index by ID and Parent ID, second pass to attach children.
