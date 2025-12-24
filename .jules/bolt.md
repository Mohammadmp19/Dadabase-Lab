## 2024-05-23 - Optimized Comment Nesting
**Learning:** Nested loops for hierarchical data processing (O(N^2)) can be severe performance bottlenecks, especially in PHP which is synchronous.
**Action:** Always use hash maps (associative arrays) to group child elements by parent ID (O(N)) when processing trees or adjacency lists.
