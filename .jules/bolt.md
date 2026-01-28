## 2025-01-28 - Optimizing Nested Loops in PHP
**Learning:** Legacy PHP code often builds hierarchies using O(N^2) nested loops with `unset()`. This can be optimized to O(N) using two-pass grouping with associative arrays.
**Action:** Always look for `foreach` loops inside `foreach` loops when building trees or grouping data.
