## 2024-05-23 - [Legacy PHP Nested Loops]
**Learning:** Legacy PHP code often handles hierarchical data with O(N^2) nested loops, which are severe bottlenecks. Replacing them with O(N) hash map lookups provides massive gains (8.5x in this case).
**Action:** Always look for `foreach` inside `foreach` when processing flat lists into trees.
