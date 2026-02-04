## 2026-02-04 - PHP Nested Loop Optimization
**Learning:** Legacy PHP code often handles hierarchical data (like comments) using O(N^2) nested loops. This causes severe performance degradation as the dataset grows.
**Action:** Replace nested loops with a two-pass O(N) approach using associative arrays (hash maps) to group children by parent ID.
