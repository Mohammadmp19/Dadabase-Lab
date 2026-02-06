## 2024-05-23 - [Legacy PHP Nested Loops]
**Learning:** Found an O(N^2) nested loop pattern used to build a hierarchical comment structure (parent-child). In PHP, iterating over an array while unsetting elements from it works on a copy, leading to inefficient full scans.
**Action:** Replace nested loops with a two-pass O(N) approach using associative arrays (hash maps) to group children by parent ID. This yielded a ~29x speedup (0.84s -> 0.02s) for N=5000.
