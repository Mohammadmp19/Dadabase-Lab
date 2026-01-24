## 2024-05-23 - Nested Loops vs Hash Maps in PHP
**Learning:** Legacy PHP code often uses nested `foreach` loops for hierarchical data (like comments), resulting in O(N^2) complexity. This becomes a bottleneck as data grows.
**Action:** Replace nested loops with a two-pass approach using associative arrays (hash maps) to group items by parent ID, reducing complexity to O(N).
