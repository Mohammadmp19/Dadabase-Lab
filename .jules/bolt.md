## 2024-05-23 - O(N²) Nested Loops in Hierarchical Data
**Learning:** Nested loops for building hierarchical structures (parent-child relationships) are a classic scalability killer. In 'تمرین 8/index.php', building a comment tree with 2000 items took ~0.22s with nested loops, but only ~0.0013s with a hash map (171x speedup).
**Action:** Always prefer a two-pass O(N) approach using an associative array (hash map) keyed by the parent ID to group children, rather than iterating the entire list for every parent.
