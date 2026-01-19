# Bolt's Journal

## 2026-01-19 - [O(N^2) Nested Loop Optimization]
**Learning:** Found a legacy pattern in  using nested loops to build a comment tree. The legacy logic surprisingly flattened grandchildren to roots because the inner loop only checked immediate children of roots.
**Action:** When replacing O(N^2) loops with O(N) maps, verify the EXACT nesting behavior. Simply building a full tree might break the view layer if it doesn't support deep nesting. Always mirror the legacy "flattening" or specific depth constraints unless explicitly asked to fix them.

## 2026-01-19 - [O(N^2) Nested Loop Optimization]
**Learning:** Found a legacy pattern in 'تمرین 8/index.php' using nested loops to build a comment tree. The legacy logic surprisingly flattened grandchildren to roots because the inner loop only checked immediate children of roots.
**Action:** When replacing O(N^2) loops with O(N) maps, verify the EXACT nesting behavior. Simply building a full tree might break the view layer if it doesn't support deep nesting. Always mirror the legacy "flattening" or specific depth constraints unless explicitly asked to fix them.
