## 2024-05-22 - Nested Loop Optimization
**Learning:** Legacy PHP `foreach` loops on arrays operate on a copy, meaning unsetting elements inside a nested loop doesn't prevent them from being iterated in the outer loop. This can hide O(N^2) complexity.
**Action:** Always replace nested loops for hierarchical data with O(N) hash map lookups.
