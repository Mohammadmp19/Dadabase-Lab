## 2025-05-18 - Nested Loops in Hierarchical Data
**Learning:** The codebase contained an O(N^2) nested loop to process hierarchical comments (replies). For 5000 comments, this took ~1.5s in Python.
**Action:** Replaced with a 2-pass O(N) approach using a hash map to group replies by parent ID. Reduced processing time to ~0.002s (700x faster). When dealing with parent-child relationships in flat arrays, always prefer hash map grouping over nested loops.
