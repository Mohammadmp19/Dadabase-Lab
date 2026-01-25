
## 2026-01-25 - Nested Loops in Comment Rendering
**Learning:** The legacy comment rendering logic uses O(N^2) nested loops to find replies, which scales poorly (approx 0.8s for 5000 items vs 0.08s for O(N)).
**Action:** Always look for nested `foreach` loops iterating the same array for hierarchical relationships. Replace with 2-pass O(N) hash map approach.
