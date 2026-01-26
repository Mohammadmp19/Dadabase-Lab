## 2024-05-23 - Comment Rendering Performance
**Learning:** The legacy comment rendering logic used nested loops (O(N^2)) to attach replies to comments. This causes severe performance degradation as the number of comments grows.
**Action:** Replaced with O(N) two-pass hash map approach.
**Observation:** The `reply_of` column in the `comments` table lacks a database index, which is a secondary bottleneck for the initial query.
