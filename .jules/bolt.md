## 2024-05-23 - [O(N) Comment Grouping]
**Learning:** Legacy PHP code often handles hierarchical data with nested loops and `unset` on the main array. This is O(N^2) and hard to reason about. Replacing it with a two-pass O(N) approach (grouping then filtering) is cleaner and drastically faster (480x faster for 10k items).
**Action:** When seeing nested loops for parent-child relationships, immediately refactor to hash map grouping.
