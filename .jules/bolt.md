## 2024-05-23 - Nested Loop Anti-Pattern in Hierarchical Data
**Learning:** Legacy PHP code often implements hierarchical data processing (like comments/replies) using nested loops (O(N^2)). This causes exponential slowdowns with dataset growth.
**Action:** Replace nested loops with a two-pass Hash Map approach (O(N)). First pass to index by ID, second pass to link children to parents.
**Surprise:** The legacy code in 'تمرین 8' treated grandchildren (depth > 1) as root comments because the nested loop only checked one level deep. The optimization had to explicitly replicate this quirky behavior to avoid breaking the frontend which only renders one level of nesting.
