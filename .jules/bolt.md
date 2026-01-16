## 2024-05-23 - Nested Loop Optimization
**Learning:** Replaced O(N^2) nested loop with O(N) hash map lookup for comment nesting.
**Action:** When handling hierarchical data (comments, categories), always use a two-pass approach: 1) Group by parent ID, 2) Assign children to parents. This scales linearly unlike nested loops.
